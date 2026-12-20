<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\LaundryRequest;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

class DashboardController extends Controller
{
    public function adminDashboard()
    {
        Gate::authorize('viewAdminDashboard');

        $totalRequests = LaundryRequest::count();

        $pendingRequests = LaundryRequest::where('status', 'pending')->count();

        $approvedRequests = LaundryRequest::where('status', 'approved')->count();

        $processingRequests = LaundryRequest::where('status', 'processing')->count();

        $completedRequests = LaundryRequest::where('status', 'completed')->count();

        $cancelledRequests = LaundryRequest::where('status', 'cancelled')->count();

        $totalBranches = Branch::count();

        $totalStaff = User::where('role', 'staff')->count();

        $totalCustomers = User::where('role', 'customer')->count();

        $latestRequests = LaundryRequest::with([
            'customer',
            'branch',
            'items.service'
        ])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalRequests',
            'pendingRequests',
            'approvedRequests',
            'processingRequests',
            'completedRequests',
            'cancelledRequests',
            'totalBranches',
            'totalStaff',
            'totalCustomers',
            'latestRequests'
        ));
    }


    public function staffDashboard()
    {
        $branchIds = auth()->user()->branches()->pluck('branches.id');

        $query = LaundryRequest::whereIn('branch_id', $branchIds);

        $totalRequests = (clone $query)->count();

        $pendingRequests = (clone $query)
            ->where('status', 'pending')->count();

        $approvedRequests = (clone $query)
            ->where('status', 'approved')->count();

        $processingRequests = (clone $query)
            ->where('status', 'processing')->count();

        $completedRequests = (clone $query)
            ->where('status', 'completed')->count();

        $cancelledRequests = (clone $query)
            ->where('status', 'cancelled')->count();

        $latestRequests = (clone $query)
            ->with(['customer', 'branch', 'items.service'])
            ->latest()
            ->take(5)
            ->get();

        return view('staff.dashboard', compact(
            'totalRequests',
            'pendingRequests',
            'approvedRequests',
            'processingRequests',
            'completedRequests',
            'cancelledRequests',
            'latestRequests'
        ));
    }




    public function customerDashboard()
    {
        $userId = auth()->id();

        $query = LaundryRequest::where('customer_id', $userId);

        $totalRequests = (clone $query)->count();

        $pendingRequests = (clone $query)
            ->where('status', 'pending')->count();

        $processingRequests = (clone $query)
            ->where('status', 'processing')->count();

        $completedRequests = (clone $query)
            ->where('status', 'completed')->count();

        $latestRequests = (clone $query)
            ->with(['branch', 'items.service'])
            ->latest()
            ->take(5)
            ->get();

        return view('customer.dashboard', compact(
            'totalRequests',
            'pendingRequests',
            'processingRequests',
            'completedRequests',
            'latestRequests'
        ));
    }
}