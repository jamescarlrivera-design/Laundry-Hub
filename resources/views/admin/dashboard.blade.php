
@extends('layouts.admin')

@section('content')

<div class="p-6 space-y-6 bg-gray-50 min-h-screen">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Dashboard Overview
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Welcome back, Administrator! Here's your laundry business overview.
            </p>
        </div>

        <div class="text-sm text-gray-500">
            {{ now()->format('F d, Y') }}
        </div>
    </div>


    {{-- Statistics Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

        {{-- Total Requests --}}
        <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Requests</p>
                    <h2 class="text-3xl font-bold text-gray-800 mt-2">
                        {{ number_format($totalRequests) }}
                    </h2>
                </div>

                <div class="bg-blue-100 text-blue-600 p-3 rounded-lg">
                    <i class="fa-solid fa-clipboard-list text-xl"></i>
                </div>
            </div>
        </div>

        {{-- Pending --}}
        <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Pending Requests</p>
                    <h2 class="text-3xl font-bold text-yellow-600 mt-2">
                        {{ number_format($pendingRequests) }}
                    </h2>
                </div>

                <div class="bg-yellow-100 text-yellow-600 p-3 rounded-lg">
                    <i class="fa-solid fa-clock text-xl"></i>
                </div>
            </div>
        </div>

        {{-- Processing --}}
        <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Processing</p>
                    <h2 class="text-3xl font-bold text-blue-600 mt-2">
                        {{ number_format($processingRequests) }}
                    </h2>
                </div>

                <div class="bg-blue-100 text-blue-600 p-3 rounded-lg">
                    <i class="fa-solid fa-soap text-xl"></i>
                </div>
            </div>
        </div>

        {{-- Completed --}}
        <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Completed</p>
                    <h2 class="text-3xl font-bold text-green-600 mt-2">
                        {{ number_format($completedRequests) }}
                    </h2>
                </div>

                <div class="bg-green-100 text-green-600 p-3 rounded-lg">
                    <i class="fa-solid fa-circle-check text-xl"></i>
                </div>
            </div>
        </div>

    </div>


    {{-- Second Statistics Row --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">

        <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
            <p class="text-sm text-gray-500">Total Branches</p>
            <h2 class="text-2xl font-bold text-gray-800 mt-2">
                {{ number_format($totalBranches) }}
            </h2>
            <p class="text-xs text-gray-400 mt-2">Registered branches</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
            <p class="text-sm text-gray-500">Total Staff</p>
            <h2 class="text-2xl font-bold text-gray-800 mt-2">
                {{ number_format($totalStaff) }}
            </h2>
            <p class="text-xs text-gray-400 mt-2">Registered staff accounts</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
            <p class="text-sm text-gray-500">Total Customers</p>
            <h2 class="text-2xl font-bold text-gray-800 mt-2">
                {{ number_format($totalCustomers) }}
            </h2>
            <p class="text-xs text-gray-400 mt-2">Registered customers</p>
        </div>

    </div>


    {{-- Branch Performance --
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">

        <h2 class="text-lg font-bold text-gray-800 mb-5">
            Branch Performance
        </h2>

        @php
            $maxRequests = max(1, $branchStats->max('total_requests') ?? 0);
        @endphp

        @forelse ($branchStats as $branch)

            <div class="mb-5">

                <div class="flex justify-between items-center mb-2">
                    <span class="text-sm font-medium text-gray-700">
                        {{ $branch->name }}
                    </span>

                    <span class="text-sm text-gray-500">
                        {{ $branch->total_requests }} requests
                    </span>
                </div>

                <div class="w-full bg-gray-100 rounded-full h-3">
                    <div
                        class="bg-blue-600 h-3 rounded-full"
                        style="width: {{ ($branch->total_requests / $maxRequests) * 100 }}%">
                    </div>
                </div>

            </div>

        @empty

            <p class="text-gray-500 text-sm">
                No branch requests available yet.
            </p>

        @endforelse

    </div>


    {{-- Latest Requests --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100">

        <div class="flex items-center justify-between p-6 border-b">
            <div>
                <h2 class="text-lg font-bold text-gray-800">
                    Recent Laundry Requests
                </h2>
                <p class="text-sm text-gray-500">
                    Latest customer laundry orders
                </p>
            </div>

            <a href="{{ route('admin.requests.index') }}"
               class="text-sm font-medium text-blue-600 hover:text-blue-800">
                View All
            </a>
        </div>


        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-4">Request ID</th>
                        <th class="px-6 py-4">Customer</th>
                        <th class="px-6 py-4">Branch</th>
                        <th class="px-6 py-4">Date</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse ($latestRequests as $request)

                        <tr class="hover:bg-gray-50">

                            <td class="px-6 py-4 font-medium text-gray-800">
                                #{{ $request->id }}
                            </td>

                            <td class="px-6 py-4 text-gray-700">
                                {{ $request->customer?->name ?? 'N/A' }}
                            </td>

                            <td class="px-6 py-4 text-gray-700">
                                {{ $request->branch?->name ?? 'N/A' }}
                            </td>

                            <td class="px-6 py-4 text-gray-500">
                                {{ $request->created_at?->format('M d, Y') }}
                            </td>

                            <td class="px-6 py-4">

                                @php
                                    $statusClasses = [
                                        'pending' => 'bg-yellow-100 text-yellow-700',
                                        'approved' => 'bg-blue-100 text-blue-700',
                                        'processing' => 'bg-indigo-100 text-indigo-700',
                                        'completed' => 'bg-green-100 text-green-700',
                                        'cancelled' => 'bg-red-100 text-red-700',
                                    ];
                                @endphp

                                <span class="px-3 py-1 rounded-full text-xs font-medium
                                    {{ $statusClasses[$request->status] ?? 'bg-gray-100 text-gray-700' }}">
                                    {{ ucfirst($request->status) }}
                                </span>

                            </td>

                            <td class="px-6 py-4">

                                <a href="{{ route('admin.requests.show', $request) }}"
                                   class="text-blue-600 hover:text-blue-800 font-medium">
                                    View
                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6"
                                class="px-6 py-8 text-center text-gray-500">
                                No laundry requests found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
