@extends('layouts.admin')

@section('content')

    <div class="max-w-6xl mx-auto px-6 py-8">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">

            <div>
                <h1 class="text-3xl font-bold text-gray-800">
                    Request Details
                </h1>

                <p class="text-gray-500 mt-2">
                    Request #{{ $laundryRequest->id }}
                </p>
            </div>

            <a href="{{ route('admin.requests.index') }}"
                class="px-5 py-2.5 border border-gray-300 rounded-lg text-gray-600 font-semibold hover:bg-gray-100 transition">
                ← Back to Requests
            </a>

        </div>

        {{-- Customer and Request Information --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

            {{-- Customer Information --}}
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6">

                <h2 class="text-lg font-bold text-gray-800 mb-5">
                    Customer Information
                </h2>

                <div class="space-y-4">

                    <div>
                        <p class="text-sm text-gray-500">Customer Name</p>
                        <p class="font-semibold text-gray-800">
                            {{ $laundryRequest->customer->name ?? 'Unknown Customer' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Email Address</p>
                        <p class="font-medium text-gray-800">
                            {{ $laundryRequest->customer->email ?? 'Not provided' }}
                        </p>
                    </div>

                    @if($laundryRequest->fulfillment_type === 'pickup')

                        <div>
                            <p class="text-sm text-gray-500">Contact Number</p>
                            <p class="font-medium text-gray-800">
                                {{ $laundryRequest->pickupInformation->contact_number ?? 'Not provided' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Pickup Address</p>
                            <p class="font-medium text-gray-800">
                                {{ $laundryRequest->pickupInformation->address ?? 'Not provided' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Landmark</p>
                            <p class="font-medium text-gray-800">
                                {{ $laundryRequest->pickupInformation->landmark ?? 'Not provided' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Additional Instructions</p>
                            <p class="font-medium text-gray-800">
                                {{ $laundryRequest->pickupInformation->additional_instructions ?? 'None' }}
                            </p>
                        </div>

                    @endif

                </div>
            </div>

            {{-- Request Information --}}
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6">

                <h2 class="text-lg font-bold text-gray-800 mb-5">
                    Request Information
                </h2>

                <div class="space-y-4">

                    <div>
                        <p class="text-sm text-gray-500">Request Number</p>
                        <p class="font-semibold text-gray-800">
                            #{{ $laundryRequest->id }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Branch</p>
                        <p class="font-semibold text-gray-800">
                            {{ $request->branch->name ?? 'No Branch' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Date Submitted</p>
                        <p class="font-medium text-gray-800">
                            {{ $laundryRequest->created_at->format('F d, Y h:i A') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Fulfillment Type</p>
                        <p class="font-semibold text-gray-800">
                            {{ $laundryRequest->fulfillment_type === 'pickup' ? '🚚 Pickup' : '🏪 Walk-in' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Status</p>

                        <span class="inline-flex px-3 py-1 mt-1 rounded-full text-xs font-semibold
                                    @if($laundryRequest->status === 'pending')
                                        bg-yellow-100 text-yellow-700
                                    @elseif($laundryRequest->status === 'approved')
                                        bg-blue-100 text-blue-700
                                    @elseif($laundryRequest->status === 'processing')
                                        bg-indigo-100 text-indigo-700
                                    @elseif($laundryRequest->status === 'completed')
                                        bg-green-100 text-green-700
                                    @elseif($laundryRequest->status === 'cancelled')
                                        bg-red-100 text-red-700
                                    @else
                                        bg-gray-100 text-gray-700
                                    @endif">

                            {{ ucfirst($laundryRequest->status) }}

                        </span>
                    </div>

                </div>
            </div>

        </div>

        {{-- Requested Services --}}
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">

            <div class="p-6 border-b border-gray-200">

                <h2 class="text-lg font-bold text-gray-800">
                    Requested Services
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Breakdown of the customer's selected services.
                </p>

            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-left">

                    <thead class="bg-gray-50 text-gray-500 text-sm">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Service</th>
                            <th class="px-6 py-4 font-semibold text-center">Quantity</th>
                            <th class="px-6 py-4 font-semibold text-right">Unit Price</th>
                            <th class="px-6 py-4 font-semibold text-right">Subtotal</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse($laundryRequest->items as $item)

                            <tr>
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-gray-800">
                                        {{ $item->service->service_name ?? 'Deleted Service' }}
                                    </p>
                                </td>

                                <td class="px-6 py-4 text-center text-gray-700">
                                    {{ $item->quantity }}
                                </td>

                                <td class="px-6 py-4 text-right text-gray-700">
                                    ₱{{ number_format($item->unit_price, 2) }}
                                </td>

                                <td class="px-6 py-4 text-right font-semibold text-gray-800">
                                    ₱{{ number_format($item->subtotal, 2) }}
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                    No services found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Order Summary --}}
            {{-- Order Summary --}}
            <div class="p-6 border-t bg-gray-50">

                @php
                    $serviceTotal = $laundryRequest->items->sum('subtotal');
                    $pickupFee = $laundryRequest->fulfillment_fee ?? 0;
                @endphp

                <h3 class="text-lg font-bold text-gray-800 mb-5">
                    Order Summary
                </h3>

                {{-- Service Subtotal --}}
                <div class="flex justify-between items-center mb-3">
                    <span class="text-gray-600">
                        Services Subtotal
                    </span>

                    <span class="font-medium text-gray-800">
                        ₱{{ number_format($serviceTotal, 2) }}
                    </span>
                </div>



                 <div class="flex justify-between items-center mb-3">
                    <span class="text-gray-500">
                        Pickup Fee
                    </span>

                    <span class="font-medium text-gray-800">
                        ₱{{ number_format($laundryRequest->items
                     ->filter(fn($item) => $item->service->service_name === 'Pickup')
                     ->sum('subtotal'), 2) }}
                    </span>
                </div>


                {{-- Grand Total --}}
                <div class="border-t border-gray-300 pt-4 flex justify-between items-center">

                    <span class="font-bold text-gray-800 text-lg">
                        Grand Total
                    </span>

                    <span class="text-3xl font-bold text-blue-700">
                        ₱{{ number_format($laundryRequest->total_amount, 2) }}
                    </span>

                </div>

            </div>

        </div>

        {{-- Customer Notes --}}
        @if($laundryRequest->notes)

            <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 mt-6">

                <h2 class="text-lg font-bold text-gray-800 mb-3">
                    Customer Notes
                </h2>

                <p class="text-gray-600">
                    {{ $laundryRequest->notes }}
                </p>

            </div>

        @endif

    </div>

@endsection