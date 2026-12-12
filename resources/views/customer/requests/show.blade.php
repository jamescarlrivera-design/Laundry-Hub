@extends('layouts.customer')

@section('content')

    <div class="max-w-7xl mx-auto px-6 py-8">

        {{-- Page Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">

            <div>
                <h1 class="text-3xl font-bold text-gray-800">
                    Laundry Request Details
                </h1>

                <p class="text-gray-500 mt-2">
                    View the details and status of your laundry order.
                </p>
            </div>

            <a href="{{ route('customer.requests.index') }}"
                class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 rounded-lg font-semibold transition">

                <span>←</span>
                Back to Requests

            </a>

        </div>


        {{-- Order Status --}}
        @php
            $statusColors = [
                'pending' => 'bg-yellow-100 text-yellow-700',
                'approved' => 'bg-blue-100 text-blue-700',
                'processing' => 'bg-indigo-100 text-indigo-700',
                'completed' => 'bg-green-100 text-green-700',
                'cancelled' => 'bg-red-100 text-red-700',
                'declined' => 'bg-red-100 text-red-700',
            ];

            $status = strtolower($laundryRequest->status);
        @endphp

        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 mb-6">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                <div>
                    <p class="text-sm text-gray-500 font-medium">
                        Order Reference
                    </p>

                    <h2 class="text-2xl font-bold text-gray-800 mt-1">
                        #{{ $laundryRequest->id }}
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        Submitted {{ $laundryRequest->created_at->format('M d, Y h:i A') }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500 mb-2">
                        Current Order Status
                    </p>

                    <span
                        class="inline-block px-5 py-2 rounded-full text-sm font-semibold {{ $statusColors[$status] ?? 'bg-gray-100 text-gray-700' }}">
                        {{ ucfirst($laundryRequest->status) }}
                    </span>
                </div>

            </div>

        </div>


        {{-- Request Information --}}
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 mb-6">

            <div class="mb-6">
                <h2 class="text-xl font-bold text-gray-800">
                    Request Information
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Basic information about your laundry order.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                {{-- Customer --}}
                <div>
                    <p class="text-sm text-gray-500 mb-1">
                        Customer Name
                    </p>

                    <p class="font-semibold text-gray-800">
                        {{ $laundryRequest->customer->name ?? 'Unknown Customer' }}
                    </p>
                </div>


                {{-- Branch --}}
                <div>
                    <p class="text-sm text-gray-500 mb-1">
                        Branch
                    </p>

                    <p class="font-semibold text-gray-800">
                        {{ $laundryRequest->branch->name ?? 'Unknown Branch' }}
                    </p>
                </div>


                {{-- Fulfillment Type --}}
                <div>
                    <p class="text-sm text-gray-500 mb-1">
                        Fulfillment Type
                    </p>

                    <p class="font-semibold text-gray-800">
                        {{ ucfirst(str_replace('_', ' ', $laundryRequest->fulfillment_type)) }}
                    </p>
                </div>


                


                


                {{-- Contact Number --}}
                <div>
                    <p class="text-sm text-gray-500 mb-1">
                        Contact Number
                    </p>

                    <p class="font-semibold text-gray-800">
                        {{ $laundryRequest->pickupInformation->contact_number ?? $laundryRequest->customer->mobile_number ?? 'Not provided' }}
                    </p>
                </div>

            </div>

        </div>


        {{-- Pickup Information --}}
        @if($laundryRequest->fulfillment_type === 'pickup')

            <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 mb-6">

                <div class="mb-6">
                    <h2 class="text-xl font-bold text-gray-800">
                        Pickup Information
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        Your selected laundry pickup location.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>
                        <p class="text-sm text-gray-500 mb-1">
                            Pickup Address
                        </p>

                        <p class="font-semibold text-gray-800">
                            {{ $laundryRequest->pickupInformation->address ?? 'Not provided' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500 mb-1">
                            Landmark
                        </p>

                        <p class="font-semibold text-gray-800">
                            {{ $laundryRequest->pickupInformation->landmark ?? 'No landmark provided' }}
                        </p>
                    </div>

                    <div class="md:col-span-2">
                        <p class="text-sm text-gray-500 mb-1">
                            Additional Instructions
                        </p>

                        <p class="font-semibold text-gray-800">
                            {{ $laundryRequest->pickupInformation->additional_instructions ?? 'No additional instructions' }}
                        </p>
                    </div>

                </div>

            </div>

        @endif


        {{-- Selected Services --}}
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden mb-6">

            <div class="p-6 border-b border-gray-200">

                <h2 class="text-xl font-bold text-gray-800">
                    Selected Laundry Services
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Services included in your laundry request.
                </p>

            </div>


            <div class="overflow-x-auto">

                <table class="w-full min-w-[650px]">

                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">

                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">
                                Service
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">
                                Quantity
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">
                                Unit Price
                            </th>

                            <th class="px-6 py-4 text-right text-xs font-semibold text-gray-500 uppercase">
                                Subtotal
                            </th>

                        </tr>
                    </thead>


                    <tbody class="divide-y divide-gray-100">

                        @forelse($laundryRequest->items->filter(function ($item) {
                                return $item->service->service_name !== 'Pickup';
                            }) as $item)

                            <tr class="hover:bg-gray-50 transition">

                                <td class="px-6 py-5 font-semibold text-gray-800">
                                    {{ $item->service->service_name ?? $item->service->name ?? 'Unknown Service' }}
                                </td>

                                <td class="px-6 py-5 text-gray-600">
                                    {{ $item->quantity }}
                                </td>

                                <td class="px-6 py-5 text-gray-600">
                                    ₱{{ number_format($item->unit_price, 2) }}
                                </td>

                                <td class="px-6 py-5 text-right font-semibold text-gray-800">
                                    ₱{{ number_format($item->subtotal, 2) }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                    No services found for this request.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- Order Summary --}}
            <div class="bg-gray-50 border-t border-gray-200 p-6">

                <div class="max-w-sm ml-auto space-y-3">

                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">
                            Services Subtotal
                        </span>

                        <span class="font-medium text-gray-800">
                            ₱{{ number_format($laundryRequest->items->sum('subtotal'), 2) }}
                        </span>
                    </div>


                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">
                            Pickup Fee
                        </span>

                        <span class="font-medium text-gray-800">
                            ₱{{ number_format($laundryRequest->items
                            ->filter(fn($item) => $item->service->service_name === 'Pickup')
                            ->sum('subtotal'),2 ) }}
                        </span>
                    </div>


                    <div class="border-t border-gray-300 pt-4 flex justify-between items-center">

                        <span class="font-bold text-gray-800 text-lg">
                            Total Amount
                        </span>

                        <span class="text-2xl font-bold text-blue-600">
                            ₱{{ number_format($laundryRequest->total_amount, 2) }}
                        </span>

                    </div>

                </div>

            </div>

        </div>


        {{-- Back Button --}}
        <div class="flex justify-end">

            <a href="{{ route('customer.requests.index') }}"
                class="px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg font-semibold transition">

                ← Back to My Requests

            </a>

        </div>

    </div>

@endsection