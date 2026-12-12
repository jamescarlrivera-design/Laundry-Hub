@extends('layouts.admin')
@section('content')


    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        {{-- Page Header --}}
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-800">
                Laundry Requests
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Manage and monitor all customer laundry requests.
            </p>
        </div>

        {{-- Filters --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 mb-6">

            <form action="{{ route('admin.requests.index') }}" method="GET"
                class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

                {{-- Status Filter --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Request Status
                    </label>

                    <select name="status"
                        class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">

                        <option value="">All Statuses</option>

                        @foreach(['pending', 'approved', 'processing', 'completed', 'cancelled'] as $status)
                            <option value="{{ $status }}"
                                {{ request('status') == $status ? 'selected' : '' }}>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach

                    </select>
                </div>

                {{-- Branch Filter --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Branch
                    </label>

                    <select name="branch_id"
                        class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">

                        <option value="">All Branches</option>

                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}"
                                {{ request('branch_id') == $branch->id ? 'selected' : '' }}>
                                {{ $branch->name }}
                            </option>
                        @endforeach

                    </select>
                </div>

                {{-- Filter Button --}}
                <div class="flex items-end">
                    <button type="submit"
                        class="w-full px-5 py-2.5 bg-blue-600 text-white text-sm font-semibold rounded-lg hover:bg-blue-700 transition">
                        Apply Filters
                    </button>
                </div>

                {{-- Reset Button --}}
                <div class="flex items-end">
    <a href="{{ route('admin.requests.index') }}"
        class="w-full flex items-center justify-center px-5 py-2.5 bg-gray-100 text-gray-700 text-sm font-semibold rounded-lg hover:bg-gray-200 transition">
        Reset Filters
    </a>
</div>

            </form>
        </div>

        {{-- Requests Table --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

            <div class="p-5 border-b border-gray-200 flex flex-col sm:flex-row justify-between sm:items-center gap-2">
                <div>
                    <h2 class="text-lg font-bold text-gray-800">
                        All Requests
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Total: {{ $requests->total() }} requests
                    </p>
                </div>
            </div>

            <div class="overflow-x-auto">

                <table class="min-w-full divide-y divide-gray-200">

                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">
                                Request ID
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">
                                Customer
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">
                                Branch
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">
                                Services
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">
                                Fulfillment
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">
                                Total Amount
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">
                                Status
                            </th>

                            <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase">
                                Action
                            </th>
                        </tr>
                    </thead>

                    <tbody class="bg-white divide-y divide-gray-100">

                        @forelse($requests as $laundryRequest)

                            <tr class="hover:bg-gray-50 transition">

                                {{-- Request ID --}}
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm font-bold text-gray-800">
                                        #{{ $laundryRequest->id }}
                                    </span>
                                    <p class="text-xs text-gray-400 mt-1">
                                        {{ $laundryRequest->created_at->format('M d, Y') }}
                                    </p>
                                </td>

                                {{-- Customer --}}
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <p class="text-sm font-semibold text-gray-800">
                                        {{ $laundryRequest->customer->name ?? 'Unknown Customer' }}
                                    </p>
                                    <p class="text-xs text-gray-500">
                                        {{ $laundryRequest->customer->email ?? '' }}
                                    </p>
                                </td>

                                {{-- Branch --}}
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm font-medium text-gray-700">
                                        {{ $laundryRequest->branch->name ?? 'N/A' }}
                                    </span>
                                </td>

                                {{-- Services --}}
                                <td class="px-6 py-4">
                                    <div class="space-y-1">
                                        @foreach($laundryRequest->items as $item)
                                            <p class="text-sm text-gray-700">
                                                {{ $item->service->service_name ?? 'Unknown Service' }}
                                                <span class="text-gray-400">
                                                    ({{ $item->quantity }} {{ $item->service->unit ?? '' }})
                                                </span>
                                            </p>
                                        @endforeach
                                    </div>
                                </td>

                                {{-- Fulfillment --}}
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($laundryRequest->fulfillment_type === 'pickup')
                                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700">
                                            Pickup
                                        </span>
                                    @else
                                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700">
                                            Walk-in
                                        </span>
                                    @endif
                                </td>

                                {{-- Total --}}
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm font-bold text-gray-800">
                                        ₱{{ number_format($laundryRequest->total_amount, 2) }}
                                    </span>
                                </td>

                                {{-- Status --}}
                                <td class="px-6 py-4 whitespace-nowrap">

                                    @php
                                        $statusStyles = [
                                            'pending' => 'bg-yellow-100 text-yellow-700',
                                            'approved' => 'bg-blue-100 text-blue-700',
                                            'processing' => 'bg-purple-100 text-purple-700',
                                            'completed' => 'bg-green-100 text-green-700',
                                            'cancelled' => 'bg-red-100 text-red-700',
                                        ];
                                    @endphp

                                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold {{ $statusStyles[$laundryRequest->status] ?? 'bg-gray-100 text-gray-700' }}">
                                        {{ ucfirst($laundryRequest->status) }}
                                    </span>

                                </td>

                                {{-- Action --}}
                                <td class="px-6 py-4 text-center whitespace-nowrap">

                                    <a href="{{ route('admin.requests.show', $laundryRequest->id) }}"
                                        class="inline-flex items-center gap-1 px-3 py-2 bg-blue-50 text-blue-700 text-xs font-semibold rounded-lg hover:bg-blue-100 transition">

                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            class="w-4 h-4" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round"
                                                stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round"
                                                stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>

                                        View
                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            class="w-12 h-12 text-gray-300 mb-3"
                                            fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round"
                                                stroke-linejoin="round" stroke-width="1.5"
                                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                        </svg>

                                        <p class="text-gray-500 font-semibold">
                                            No laundry requests found.
                                        </p>
                                        <p class="text-sm text-gray-400 mt-1">
                                            Requests will appear here when customers submit them.
                                        </p>
                                    </div>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

            {{-- Pagination --}}
            @if($requests->hasPages())
                <div class="p-5 border-t border-gray-200">
                    {{ $requests->withQueryString()->links() }}
                </div>
            @endif

        </div>

    </div>

@endsection
