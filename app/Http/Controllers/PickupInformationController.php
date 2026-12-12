<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\PickupInformation;
use Illuminate\Http\Request;

class PickupInformationController extends Controller
{
    // Display customer's saved pickup information
    public function index()
    {
        $pickupInformations = auth()->user()
            ->pickupInformation()
            ->latest()
            ->get();

        return view('customer.pickup-informations.index', compact('pickupInformations'));
    }

    // Show form for adding pickup information
    public function create()
    {
        $count = auth()->user()->pickupInformation()->count();

        if ($count >= 3) {
            return redirect()
                ->route('customer.pickup-informations.index')
                ->with('error', 'You can only save up to 3 pickup addresses.');
        }

        return view('customer.pickup-informations.create');
    }

    // Store new pickup information
    public function store(Request $request)
    {
        $user = auth()->user();

        // Maximum of 3 pickup information records
        if ($user->pickupInformation()->count() >= 3) {
            return redirect()
                ->route('customer.pickup-informations.index')
                ->with('error', 'You can only save up to 3 pickup addresses.');
        }

        $validated = $request->validate([
            'contact_number' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'landmark' => 'nullable|string|max:255',
            'additional_instructions' => 'nullable|string|max:1000',
        ]);

        // Automatically assign the authenticated customer
        $user->pickupInformation()->create($validated);

        return redirect()
            ->route('customer.pickup-informations.index')
            ->with('success', 'Pickup information added successfully.');
    }

    // Show edit form
    public function edit($id)
    {
        $pickupInformation = auth()->user()
            ->pickupInformation()
            ->findOrFail($id);

        return view(
            'customer.pickup-informations.edit',
            compact('pickupInformation')
        );
    }

    // Update existing pickup information
    public function update(Request $request, $id)
    {
        $pickupInformation = auth()->user()
            ->pickupInformation()
            ->findOrFail($id);

        $validated = $request->validate([
            'contact_number' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'landmark' => 'nullable|string|max:255',
            'additional_instructions' => 'nullable|string|max:1000',
        ]);

        $pickupInformation->update($validated);

        return redirect()
            ->route('customer.pickup-informations.index')
            ->with('success', 'Pickup information updated successfully.');
    }

    // Delete pickup information
    public function destroy($id)
    {
        $pickupInformation = auth()->user()
            ->pickupInformation()
            ->findOrFail($id);

        $pickupInformation->delete();

        return redirect()
            ->route('customer.pickup-informations.index')
            ->with('success', 'Pickup information deleted successfully.');
    }
}
