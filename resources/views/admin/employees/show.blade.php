
@extends('layouts.admin')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- Header --}}
    <div class="mb-8">
        <a href="{{ route('admin.employees.index') }}"
            class="text-sm text-gray-500 hover:text-blue-600 font-medium">
            &larr; Back to Employees
        </a>

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mt-3">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">
                    Employee Details
                </h1>
                <p class="text-sm text-gray-500 mt-1">
                    View employee account and branch information.
                </p>
            </div>

            <span class="px-4 py-2 bg-green-100 text-green-700 rounded-full text-sm font-semibold w-fit">
                Staff Account
            </span>
        </div>
    </div>

    {{-- Employee Profile --}}
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">

        <div class="p-6 sm:p-8">
    <div class="flex flex-col sm:flex-row items-center sm:items-start justify-between gap-5">

        <div class="flex flex-col sm:flex-row items-center sm:items-start gap-5">

            {{-- Avatar --}}
            <div class="w-20 h-20 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center text-3xl font-bold uppercase">
                {{ strtoupper(substr($employee->name, 0, 1)) }}
            </div>

            <div class="text-center sm:text-left">
                <h2 class="text-xl font-bold text-gray-800">
                    {{ $employee->name }}
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Employee ID: #{{ $employee->id }}
                </p>

                <span class="inline-block mt-3 px-3 py-1 bg-blue-50 text-blue-700 text-xs font-semibold rounded-full">
                    Staff
                </span>
            </div>

        </div>

        {{-- Edit Button --}}
        <a href="{{ route('admin.employees.edit', $employee->id) }}"
            class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded-lg hover:bg-blue-700 transition shadow-sm">

            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z" />
            </svg>

            Edit Employee
        </a>

    </div>
</div>
        

        <div class="border-t border-gray-100"></div>

        {{-- Personal Information --}}
        <div class="p-6 sm:p-8">
            <h3 class="text-lg font-bold text-gray-800 mb-6">
                Personal Information
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">
                        Full Name
                    </p>
                    <p class="text-sm font-semibold text-gray-800 mt-2">
                        {{ $employee->name }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">
                        Email Address
                    </p>
                    <p class="text-sm font-semibold text-gray-800 mt-2 break-all">
                        {{ $employee->email }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">
                        Mobile Number
                    </p>
                    <p class="text-sm font-semibold text-gray-800 mt-2">
                        {{ $employee->mobile_number ?? 'Not provided' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">
                        Account Created
                    </p>
                    <p class="text-sm font-semibold text-gray-800 mt-2">
                        {{ $employee->created_at->format('F d, Y') }}
                    </p>
                </div>

            </div>
        </div>

        <div class="border-t border-gray-100"></div>

        {{-- Branch Assignments --}}
        <div class="p-6 sm:p-8">
            <h3 class="text-lg font-bold text-gray-800 mb-2">
                Assigned Branches
            </h3>

            <p class="text-sm text-gray-500 mb-5">
                Branches where this employee is assigned.
            </p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                @forelse($employee->branches as $branch)
                    <div class="p-4 border border-gray-200 rounded-lg flex items-center gap-3">

                        <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4M9 9v.01M9 12v.01M9 15v.01M9 18v.01M13 9v.01M13 12v.01M13 15v.01" />
                            </svg>
                        </div>

                        <div>
                            <p class="text-sm font-bold text-gray-800">
                                {{ $branch->name }}
                            </p>
                            <p class="text-xs text-gray-500 mt-1">
                                {{ $branch->branch_code }}
                            </p>
                        </div>

                    </div>
                @empty
                    <p class="text-sm text-gray-500 italic">
                        No branches assigned to this employee.
                    </p>
                @endforelse

            </div>
        </div>

        {{-- Footer --}}
        <div class="px-6 sm:px-8 py-5 bg-gray-50 border-t border-gray-200 flex justify-end">
            <a href="{{ route('admin.employees.index') }}"
                class="px-5 py-2.5 text-sm font-semibold text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-100 transition">
                Back to Employees
            </a>
        </div>
        

    </div>
</div>
@endsection
