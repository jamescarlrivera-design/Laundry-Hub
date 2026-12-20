<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Http\Requests\StoreLaundryRequest;
use App\Models\LaundryRequest;
use App\Models\Service;
use Illuminate\Support\Facades\DB;
use App\Models\Branch;
use App\Models\PickupInformation;
use App\Http\Requests\UpdateLaundryRequestStatus;
use Mailtrap\MailtrapClient;
use Mailtrap\Mime\MailtrapEmail;
use Symfony\Component\Mime\Address;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
class LaundryRequestController extends Controller
{

    public function adminIndex(Request $request)
    {
        // Check if admin is allowed to view all requests
        Gate::authorize('viewAny', LaundryRequest::class);

        // Get all branches for the filter dropdown
        $branches = Branch::orderBy('name')->get();

        // Retrieve requests from all branches
        $query = LaundryRequest::with([
            'customer',
            'branch',
            'items.service'
        ]);

        // Filter by branch if selected
        if ($request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }

        $requests = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.requests.index', compact('requests', 'branches'));
    }


    public function adminShow(LaundryRequest $laundryRequest)
    {
        Gate::authorize('view', $laundryRequest);

        $laundryRequest->load([
            'customer',
            'branch',
            'items.service',
            'pickupInformation'
        ]);




        return view('admin.requests.show', compact('laundryRequest'));
    }


    public function adminUpdate(Request $request, LaundryRequest $laundryRequest)
    {
        Gate::authorize('update', $laundryRequest);

        $validated = $request->validate([
            'branch_id' => ['required', 'exists:branches,id'],
            'fulfillment_type' => ['required', 'in:pickup,walk_in'],
            'status' => ['required', 'in:pending,approved,processing,completed,cancelled'],

        ]);

        $laundryRequest->update($validated);

        return redirect()
            ->route('admin.requests.show', $laundryRequest)
            ->with('success', 'Laundry request updated successfully.');
    }


    public function adminDestroy(LaundryRequest $laundryRequest)
    {
        Gate::authorize('delete', $laundryRequest);

        $laundryRequest->delete();

        return redirect()
            ->route('admin.requests.index')
            ->with('success', 'Laundry request deleted successfully.');
    }



    public function staffIndex(Request $request)
    {
        $user = auth()->user();

        // Only branches assigned to this staff member
        $branchIds = $user->branches()->pluck('branches.id');

        $query = LaundryRequest::with(['customer', 'branch'])
            ->whereIn('branch_id', $branchIds);

        // Filter by selected branch
        if ($request->filled('branch_id')) {
            abort_unless(
                $branchIds->contains((int) $request->branch_id),
                403
            );

            $query->where('branch_id', $request->branch_id);
        }

        // Filter by status
        if ($request->filled('status')) {
            $request->validate([
                'status' => 'in:pending,approved,processing,completed,cancelled',
            ]);

            $query->where('status', $request->status);
        }

        $requests = $query->latest()->paginate(10);

        return view('staff.requests.index', compact('requests'));
    }



    public function staffShow(LaundryRequest $request)
    {

        Gate::authorize('view', $request);

        $branchIds = auth()->user()
            ->branch()
            ->pluck('branches.id');





        $request->load([
            'customer',
            'branch',
            'items.service',
            'pickupInformation',


        ]);

        return view('staff.requests.show', compact('request'));
    }



    public function staffupdate(Request $request, LaundryRequest $laundryRequest)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,approved,processing,completed,cancelled',
        ]);

        // Get the previous status
        $oldStatus = $laundryRequest->status;

        // Check if the status actually changed
        $newStatus = $validated['status'];

        if ($oldStatus === $newStatus) {
            return redirect()
                ->route('staff.requests.index')
                ->with('success', 'No status changes were made.');
        }

        // Update the request status
        $laundryRequest->update([
            'status' => $newStatus,
        ]);

        // Get customer information
        $customer = $laundryRequest->customer;

        // Send email notification
        try {

            if ($customer && $customer->email) {

                $email = (new MailtrapEmail())
                    ->from(new Address(
                        config('services.mailtrap.from_address'),
                        config('services.mailtrap.from_name')
                    ))
                    ->to(new Address(config('services.mailtrap.test_to')))
                    ->subject('Laundry Hub - Order Status Update')
                    ->category('Order Status Update')
                    ->text(
                        "Hello {$customer->name},\n\n" .

                        "Your laundry request status has been updated.\n\n" .

                        "Order Details:\n" .
                        "Order Number: #{$laundryRequest->id}\n" .
                        "Previous Status: " . ucfirst($oldStatus) . "\n" .
                        "New Status: " . ucfirst($newStatus) . "\n\n" .

                        "Thank you for choosing Laundry Hub!\n\n" .
                        "Laundry Hub Team"
                    );

                $mailtrap = MailtrapClient::initSendingEmails(
                    apiKey: config('services.mailtrap.api_token')
                );

                $mailtrap->send($email);
            }

        } catch (\Throwable $e) {

            // Log email errors without undoing the status update
            Log::error('Laundry status notification email failed.', [
                'order_id' => $laundryRequest->id,
                'customer_email' => $customer->email ?? null,
                'error' => $e->getMessage(),
            ]);
        }

        return redirect()
            ->route('staff.requests.index')
            ->with('success', 'Request status updated successfully. Customer email notification has been processed.');
    }


    public function staffdashboard()
    {


        $branchIds = auth()->user()
            ->branch()
            ->pluck('branches.id');

        //Get requests assigned branches
        $requests = LaundryRequest::whereIn('branch_id', $branchIds);

        $pendingRequests = (clone $requests)
            ->where('status', 'pending')
            ->count();

        $processingRequests = (clone $requests)
            ->where('status', 'processing')
            ->count();

        $completedRequests = (clone $requests)
            ->where('status', 'completed')
            ->count();

        $totalRequests = (clone $requests)
            ->where('status', '!=', 'completed')
            ->count();

        $statuses = $requests->with([
            'customer',
            'branch',
            'items.service',
            'pickupInformation'
        ])->latest()->get();

        return view('staff.dashboard', compact(
            'statuses',
            'pendingRequests',
            'totalRequests',
            'processingRequests',
            'completedRequests'
        ));


    }











    // Display logged-in customer's requests
    public function customerindex(Request $request)
    {
        $requests = LaundryRequest::with('customer', 'items.service')
            ->where('customer_id', auth()->id())
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('customer.requests.index', compact('requests'));
    }



    // Display one request
    public function customershow(LaundryRequest $laundryRequest)
    {
        // Make sure customer can only view their own request
        abort_unless(
            $laundryRequest->customer_id === auth()->id(),
            403
        );

        $laundryRequest->load('customer', 'items.service');

        return view('customer.requests.show', compact('laundryRequest'));
    }





    public function customerstore(StoreLaundryRequest $request)
    {
        $validated = $request->validated();

        // Get authenticated customer
        $customer = auth()->user();

        // Save laundry order inside a database transaction
        $order = DB::transaction(function () use ($validated, $customer) {

            // Get the selected branch
            $branch = Branch::findOrFail($validated['branch_id']);

            // Determine fulfillment type
            $fulfillmentType = $validated['fulfillment_type'];

            // Create parent laundry request
            $order = LaundryRequest::create([
                'customer_id' => $customer->id,
                'branch_id' => $branch->id,
                'fulfillment_type' => $fulfillmentType,
                'fulfillment_fee' => 0,
                'pickup_information_id' => $validated['pickup_information_id'] ?? null,
                'status' => 'pending',
                'notes' => $validated['notes'] ?? null,
            ]);

            $total = 0;

            // Create regular laundry request items
            foreach ($validated['items'] as $item) {

                $service = $branch->services()
                    ->wherePivot('is_active', true)
                    ->where('services.id', $item['service_id'])
                    ->where('services.status', 'active')
                    ->where('services.service_name', '!=', 'Pickup')
                    ->first();

                if (!$service) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'items' => 'One or more selected services are unavailable at this branch.',
                    ]);
                }

                $unitPrice = (float) $service->price;
                $quantity = (int) $item['quantity'];
                $subtotal = $unitPrice * $quantity;

                $order->items()->create([
                    'service_id' => $service->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'subtotal' => $subtotal,
                ]);

                $total += $subtotal;
            }

            // Add Pickup service as a request item
            if ($fulfillmentType === 'pickup') {

                $pickupService = $branch->services()
                    ->wherePivot('is_active', true)
                    ->where('services.service_name', 'Pickup')
                    ->where('services.status', 'active')
                    ->firstOrFail();

                $pickupPrice = (float) $pickupService->price;

                $order->items()->create([
                    'service_id' => $pickupService->id,
                    'quantity' => 1,
                    'unit_price' => $pickupPrice,
                    'subtotal' => $pickupPrice,
                ]);

                $total += $pickupPrice;
            }

            // Update grand total
            $order->update([
                'total_amount' => $total,
            ]);

            return $order;
        });

        // Send order confirmation email AFTER successful transaction
        $emailSent = false;

        try {

            $email = (new MailtrapEmail())
                ->from(new Address(
                    config('services.mailtrap.from_address'),
                    config('services.mailtrap.from_name')
                ))
                ->to(new Address(config('services.mailtrap.test_to')))
                ->subject('Laundry Hub - Order Confirmation')
                ->category('Order Confirmation')
                ->text(
                    "Hello {$customer->name},\n\n" .
                    "Thank you for placing your laundry request with Laundry Hub!\n\n" .
                    "Your laundry request has been successfully submitted.\n\n" .
                    "Order Details:\n" .
                    "Order Number: #{$order->id}\n" .
                    "Branch: {$order->branch->name}\n" .
                    "Fulfillment Type: " . ucfirst($order->fulfillment_type) . "\n" .
                    "Total Amount: PHP " . number_format($order->total_amount, 2) . "\n" .
                    "Order Status: " . ucfirst($order->status) . "\n\n" .
                    "We will notify you when your order status changes.\n\n" .
                    "Thank you for choosing Laundry Hub!"
                );

            $mailtrap = MailtrapClient::initSendingEmails(
                apiKey: config('services.mailtrap.api_token')
            );

            $mailtrap->send($email);

            $emailSent = true;

        } catch (\Throwable $e) {

            // Keep the order even if email sending fails
            Log::error('Laundry order confirmation email failed.', [
                'order_id' => $order->id,
                'customer_email' => $customer->email,
                'error' => $e->getMessage(),
            ]);
        }

        if ($emailSent) {
            return redirect()
                ->route('customer.requests.index')
                ->with('success', 'Laundry request submitted successfully! A confirmation email has been sent to your email address.');
        }

        return redirect()
            ->route('customer.requests.index')
            ->with('success', 'Laundry request submitted successfully!')
            ->with('warning', 'Your order was saved, but the confirmation email could not be sent.');
    }





    public function customercreate(Request $request)
    {
        $branch = Branch::findOrFail($request->query('branch_id'));
        $pickupService = Service::where('service_name', 'Pickup')
            ->where('status', 'active')
            ->first();

        $services = $branch->services()
            ->wherePivot('is_active', true)
            ->where('service_name', '!=', 'Pickup')
            ->get();

        $selectedService = $request->query('service_id');

        $pickupInformations = auth()->user()
            ->pickupInformation()
            ->get();






        return view('customer.requests.create', compact(
            'branch',
            'services',
            'selectedService',
            'pickupInformations',
            'pickupService'
        ));
    }




    // This is for customer viewing services per branch if active
    public function branchServices(Branch $branch)
    {
        // Get active services assigned to this branch
        $services = $branch->services()
            ->where('service_name', '!=', 'Pickup')
            ->where('status', 'active')
            ->get();

        return view('customer.branches.services', compact(
            'branch',
            'services'
        ));
    }

}
