
@extends('layouts.admin')

@section('title', 'Branch Details')
@section('page-heading', 'Branch Details')

@section('content')

<div class="space-y-6">

    {{-- Back Button & Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                {{ $branch->name }}
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Branch Code: {{ $branch->branch_code }}
            </p>
        </div>

        <div class="flex gap-2">

            <a href="{{ route('admin.branches.index') }}"
               class="px-4 py-2 border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50">
                Back
            </a>

            <a href="{{ route('admin.branches.edit', $branch->id) }}"
               class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Edit Branch
            </a>

        </div>
    </div>


    {{-- Branch Information --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">

        <h3 class="text-lg font-semibold text-gray-800 mb-5">
            Branch Information
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
                <p class="text-sm text-gray-500">Branch Name</p>
                <p class="font-medium text-gray-800 mt-1">
                    {{ $branch->name }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Branch Code</p>
                <p class="font-medium text-gray-800 mt-1">
                    {{ $branch->branch_code }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Address</p>
                <p class="font-medium text-gray-800 mt-1">
                    {{ $branch->address }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Phone Number</p>
                <p class="font-medium text-gray-800 mt-1">
                    {{ $branch->phone ?? 'Not provided' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Email Address</p>
                <p class="font-medium text-gray-800 mt-1">
                    {{ $branch->email ?? 'Not provided' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Status</p>

                <span class="inline-block mt-1 px-3 py-1 rounded-full text-xs font-medium
                    {{ $branch->status === 'active'
                        ? 'bg-green-100 text-green-700'
                        : 'bg-red-100 text-red-700' }}">

                    {{ ucfirst($branch->status) }}

                </span>
            </div>

        </div>
    </div>


    {{-- Request Statistics --}}
    <div>
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            Request Overview
        </h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

            {{-- Total Requests --}}
            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                <p class="text-sm text-gray-500">Total Requests</p>

                <h2 class="text-3xl font-bold text-gray-800 mt-2">
                    {{ number_format($branch->laundry_requests_count) }}
                </h2>
            </div>

            {{-- Pending --}}
            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                <p class="text-sm text-gray-500">Pending Requests</p>

                <h2 class="text-3xl font-bold text-yellow-600 mt-2">
                    {{ number_format($branch->pending_requests_count) }}
                </h2>
            </div>
            {{-- Processing --}}
            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                <p class="text-sm text-gray-500">Processing Requests</p>

                <h2 class="text-3xl font-bold text-yellow-600 mt-2">
                    {{ number_format($branch->processing_requests_count) }}
                </h2>
            </div>

            {{-- Completed --}}
            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                <p class="text-sm text-gray-500">Completed Requests</p>

                <h2 class="text-3xl font-bold text-green-600 mt-2">
                    {{ number_format($branch->completed_requests_count) }}
                </h2>
            </div>

            {{-- Cancelled --}}
            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                <p class="text-sm text-gray-500">Cancelled Requests</p>

                <h2 class="text-3xl font-bold text-red-600 mt-2">
                    {{ number_format($branch->cancelled_requests_count) }}
                </h2>
            </div>

        </div>
    </div>


    {{-- Branch Services --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">

        <div class="flex justify-between items-center mb-5">

            <div>
                <h3 class="text-lg font-semibold text-gray-800">
                    Branch Services
                </h3>

                <p class="text-sm text-gray-500">
                    Services assigned to this branch.
                </p>
            </div>

            <span class="text-sm font-medium text-blue-600">
                {{ $branch->services->count() }} Services
            </span>

        </div>

        @if ($branch->services->isNotEmpty())

            <div class="overflow-x-auto">

                <table class="w-full text-sm text-left">

                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Service Name</th>
                            <th class="px-4 py-3">Pricing Type</th>
                            <th class="px-4 py-3">Unit</th>
                            <th class="px-4 py-3">Price</th>
                            <th class="px-4 py-3">Branch Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @foreach ($branch->services as $service)

                            <tr class="hover:bg-gray-50">

                                <td class="px-4 py-4 font-medium text-gray-800">
                                    {{ $service->service_name }}
                                </td>

                                <td class="px-4 py-4 text-gray-600">
                                    {{ ucfirst($service->pricing_type) }}
                                </td>

                                <td class="px-4 py-4 text-gray-600">
                                    {{ $service->unit }}
                                </td>

                                <td class="px-4 py-4 text-gray-800">
                                    ₱{{ number_format($service->price, 2) }}
                                </td>

                                <td class="px-4 py-4">

                                    <span class="px-2 py-1 rounded-full text-xs font-medium
                                        {{ $service->pivot->is_active
                                            ? 'bg-green-100 text-green-700'
                                            : 'bg-gray-100 text-gray-600' }}">

                                        {{ $service->pivot->is_active ? 'Active' : 'Inactive' }}

                                    </span>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @else

            <div class="text-center py-10 text-gray-500">
                No services assigned to this branch yet.
            </div>

        @endif

    </div>

</div>

@endsection
