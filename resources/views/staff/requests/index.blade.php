
@extends('layouts.staff')

@section('content')
<div class="max-w-7xl mx-auto p-6">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-6 gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Laundry Requests
            </h1>
            <p class="text-gray-500 text-sm mt-1">
                Manage laundry requests for your assigned branches.
            </p>
        </div>

        <span class="text-sm font-semibold text-blue-700 bg-blue-50 px-4 py-2 rounded-lg">
            {{ auth()->user()->branches()->count() }}
            {{ auth()->user()->branches()->count() === 1 ? 'Branch Assigned' : 'Branches Assigned' }}
        </span>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-200 text-green-700 p-3 rounded-lg mb-4">
            {{ session('success') }}
        </div>
    @endif

    {{-- Error Message --}}
    @if(session('error'))
        <div class="bg-red-100 border border-red-200 text-red-700 p-3 rounded-lg mb-4">
            {{ session('error') }}
        </div>
    @endif

    {{-- Filters --}}
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5 mb-6">

        <div class="mb-4">
            <h2 class="text-lg font-bold text-gray-800">
                Filter Laundry Requests
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Select a branch and request status to narrow down results.
            </p>
        </div>

        <form action="{{ route('staff.requests.index') }}" method="GET">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                {{-- Branch Filter --}}
                <div>
                    <label for="branch_id"
                        class="block text-sm font-semibold text-gray-700 mb-2">
                        Select Branch
                    </label>

                    <select name="branch_id" id="branch_id"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm text-gray-700 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                        <option value="">All Assigned Branches</option>

                        @foreach(auth()->user()->branches as $branch)
                            <option value="{{ $branch->id }}"
                                {{ request('branch_id') == $branch->id ? 'selected' : '' }}>
                                {{ $branch->name }} ({{ $branch->branch_code }})
                            </option>
                        @endforeach

                    </select>
                </div>

                {{-- Status Filter --}}
                <div>
                    <label for="status"
                        class="block text-sm font-semibold text-gray-700 mb-2">
                        Request Status
                    </label>

                    <select name="status" id="status"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm text-gray-700 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                        <option value="">All Statuses</option>

                        @foreach(['pending', 'approved', 'processing', 'completed', 'cancelled'] as $status)
                            <option value="{{ $status }}"
                                {{ request('status') == $status ? 'selected' : '' }}>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach

                    </select>
                </div>

            </div>

            {{-- Filter Buttons --}}
            <div class="flex flex-col sm:flex-row justify-end gap-3 mt-5">

                <a href="{{ route('staff.requests.index') }}"
                    class="px-5 py-2.5 text-center text-sm font-semibold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-lg transition">
                    Reset Filters
                </a>

                <button type="submit"
                    class="px-5 py-2.5 text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-lg transition">
                    Apply Filters
                </button>

            </div>

        </form>
    </div>

    {{-- Request Table --}}
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">

        {{-- Table Header --}}
        <div class="p-5 border-b border-gray-200">
            <h2 class="text-lg font-bold text-gray-800">
                Laundry Request List
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                View and manage customer laundry requests.
            </p>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-gray-100 text-gray-600 uppercase">
                    <tr>
                        <th class="p-4">Request ID</th>
                        <th class="p-4">Customer</th>
                        <th class="p-4">Branch</th>
                        <th class="p-4">Total Amount</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Date Requested</th>
                        <th class="p-4 text-center">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($requests as $request)

                        <tr class="hover:bg-gray-50">

                            {{-- Request ID --}}
                            <td class="p-4 font-semibold text-gray-800">
                                #{{ $request->id }}
                            </td>

                            {{-- Customer --}}
                            <td class="p-4 text-gray-700">
                                {{ $request->customer->name ?? 'Unknown Customer' }}
                            </td>

                            {{-- Branch --}}
                            <td class="p-4 text-gray-700">
                                {{ $request->branch->name ?? 'Unknown Branch' }}
                            </td>

                            {{-- Total Amount --}}
                            <td class="p-4 font-semibold text-gray-800">
                                ₱{{ number_format($request->total_amount, 2) }}
                            </td>

                            {{-- Status --}}
                            <td class="p-4">
                                @php
                                    $statusColors = [
                                        'pending' => 'bg-yellow-100 text-yellow-700',
                                        'approved' => 'bg-blue-100 text-blue-700',
                                        'processing' => 'bg-indigo-100 text-indigo-700',
                                        'completed' => 'bg-green-100 text-green-700',
                                        'cancelled' => 'bg-red-100 text-red-700',
                                    ];
                                @endphp

                                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusColors[$request->status] ?? 'bg-gray-100 text-gray-700' }}">
                                    {{ ucfirst($request->status) }}
                                </span>
                            </td>

                            {{-- Date --}}
                            <td class="p-4 text-gray-500 whitespace-nowrap">
                                {{ $request->created_at->format('M d, Y h:i A') }}
                            </td>

                            {{-- Action --}}
                            <td class="p-4 text-center">
                                <a href="{{ route('staff.requests.show', $request->id) }}"
                                    class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-xs font-semibold transition">
                                    View Details
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="p-10 text-center">

                                <p class="text-gray-500 font-medium">
                                    No laundry requests found.
                                </p>

                                <p class="text-gray-400 text-xs mt-1">
                                    Try changing your branch or status filters.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        <div class="p-4 border-t border-gray-200">
            {{ $requests->withQueryString()->links() }}
        </div>

    </div>

</div>
@endsection
