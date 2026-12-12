@extends('layouts.customer')

@section('content')

    <div class="max-w-7xl mx-auto px-6 py-8">

        {{-- Page Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">

            <div>
                <h1 class="text-3xl font-bold text-gray-800">
                    My Laundry Requests
                </h1>

                <p class="text-gray-500 mt-2">
                    View and track the status of your laundry orders.
                </p>
            </div>


        </div>


        {{-- Success Message --}}
        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-5 py-4 rounded-lg mb-6 flex items-center gap-3">

                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>

                <p class="font-medium">
                    {{ session('success') }}
                </p>

            </div>
        @endif


        {{-- Requests Table --}}
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">

            {{-- Table Header --}}
            <div class="p-6 border-b border-gray-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                <div>
                    <h2 class="text-xl font-bold text-gray-800">
                        Laundry Order History
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        Your submitted laundry requests.
                    </p>
                </div>

                <span class="text-sm font-semibold text-blue-700 bg-blue-50 px-4 py-2 rounded-full">
                    {{ $requests->total() }} Total Requests
                </span>

            </div>

            <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">

                
                
<div class="p-4 sm:p-6 border-b border-gray-200">
    <div class="flex flex-wrap items-center gap-2">

        @php
            $statuses = [
                'all' => 'All',
                'pending' => 'Pending',
                'processing' => 'Processing',
                'completed' => 'Completed',
                'cancelled' => 'Cancelled',
            ];
        @endphp

        @foreach ($statuses as $value => $label)

            <a href="{{ $value === 'all'
                ? route('customer.requests.index')
                : route('customer.requests.index', ['status' => $value]) }}"
                class="px-5 py-2 text-sm font-semibold rounded-lg transition
                {{ ($value === 'all' && !request('status')) || request('status') === $value
                    ? 'bg-blue-600 text-white'
                    : 'bg-gray-100 text-gray-700 hover:bg-blue-100 hover:text-blue-700' }}">

                {{ $label }}

            </a>

        @endforeach

    </div>
</div>




                <div class="overflow-x-auto">

                    <table class="w-full min-w-[800px]">

                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200">

                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                    Request ID
                                </th>

                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                    Branch
                                </th>

                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                    Total Amount
                                </th>

                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                    Status
                                </th>

                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                    Date Submitted
                                </th>

                                <th
                                    class="px-6 py-4 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                    Action
                                </th>

                            </tr>
                        </thead>


                        <tbody class="divide-y divide-gray-100">

                            @forelse($requests as $request)

                                @php
                                    $statusColors = [
                                        'pending' => 'bg-yellow-100 text-yellow-700',
                                        'approved' => 'bg-blue-100 text-blue-700',
                                        'processing' => 'bg-indigo-100 text-indigo-700',
                                        'completed' => 'bg-green-100 text-green-700',
                                        'cancelled' => 'bg-red-100 text-red-700',
                                    ];
                                @endphp

                                <tr class="hover:bg-gray-50 transition">

                                    {{-- Request ID --}}
                                    <td class="px-6 py-5 font-semibold text-gray-800">
                                        #{{ $request->id }}
                                    </td>


                                    {{-- Branch --}}
                                    <td class="px-6 py-5 text-gray-600">
                                        {{ $request->branch->name ?? 'Unknown Branch' }}
                                    </td>


                                    {{-- Total Amount --}}
                                    <td class="px-6 py-5 font-semibold text-gray-800">
                                        ₱{{ number_format($request->total_amount, 2) }}
                                    </td>


                                    {{-- Status --}}
                                    <td class="px-6 py-5">

                                        <span
                                            class="inline-block px-3 py-1.5 rounded-full text-xs font-semibold {{ $statusColors[$request->status] ?? 'bg-gray-100 text-gray-700' }}">
                                            {{ ucfirst($request->status) }}
                                        </span>

                                    </td>


                                    {{-- Date --}}
                                    <td class="px-6 py-5 text-gray-500 text-sm">
                                        {{ $request->created_at->format('M d, Y h:i A') }}
                                    </td>


                                    {{-- Action --}}
                                    <td class="px-6 py-5 text-center">

                                        <a href="{{ route('customer.requests.show', $request) }}"
                                            class="inline-block bg-blue-50 hover:bg-blue-100 text-blue-700 px-4 py-2 rounded-lg text-sm font-semibold transition">
                                            View Details
                                        </a>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="px-6 py-16 text-center">

                                        <div class="flex flex-col items-center">

                                            <div class="bg-gray-100 rounded-full p-5 mb-4">
                                                <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                        d="M3 7l1.5 9h15L21 7H3zm0 0l2-4h14l2 4M9 11v2m6-2v2" />
                                                </svg>
                                            </div>

                                            <h3 class="text-lg font-semibold text-gray-800">
                                                No Laundry Requests Yet
                                            </h3>

                                            <p class="text-sm text-gray-500 mt-2">
                                                You haven't submitted any laundry requests.
                                            </p>

                                            <a href="{{ route('customer.requests.create') }}"
                                                class="mt-5 bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-lg text-sm font-semibold transition">
                                                Create Your First Request
                                            </a>

                                        </div>

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>


                {{-- Pagination --}}
                @if($requests->hasPages())
                    <div class="px-6 py-5 border-t border-gray-200">
                        {{ $requests->links() }}
                    </div>
                @endif

            </div>

        </div>

@endsection