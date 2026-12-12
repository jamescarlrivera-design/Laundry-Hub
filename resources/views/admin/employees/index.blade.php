 
@extends('layouts.admin')

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Employee Management</h1>
                <p class="text-sm text-gray-500 mt-1">
                    Manage your laundry staff and their branch assignments.
                </p>
            </div>

            <a href="{{ route('admin.employees.create') }}"
                class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 4v16m8-8H4" />
                </svg>
                Add Employee
            </a>
        </div>

        {{-- Success Message --}}
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        {{-- Employee Count --}}
        <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm mb-8">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-blue-50 rounded-lg">
                    <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 20h5v-2a4 4 0 00-5.5-3.72M9 20H3v-2a4 4 0 015.5-3.72M16 20v-2a4 4 0 00-8 0v2m4-10a4 4 0 100-8 4 4 0 000 8zm6 1a3 3 0 100-6" />
                    </svg>
                </div>

                <div>
                    <p class="text-sm text-gray-500 font-medium">Total Employees</p>
                    <h2 class="text-2xl font-bold text-gray-800">
                        {{ $employees->total() }}
                    </h2>
                </div>
            </div>
        </div>

        {{-- Employee Grid --}}
        @forelse($employees as $employee)
            @if($loop->first)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @endif

            <div class="bg-white border border-gray-200 rounded-xl shadow-sm hover:shadow-md transition overflow-hidden">

                {{-- Card Header --}}
                <div class="p-5">
                    <div class="flex items-start justify-between">

                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center font-bold text-lg uppercase">
                                {{ strtoupper(substr($employee->name, 0, 1)) }}
                            </div>

                            <div>
                                <h3 class="font-bold text-gray-800">
                                    {{ $employee->name }}
                                </h3>
                                <p class="text-xs text-gray-500 mt-0.5">
                                    Employee #{{ $employee->id }}
                                </p>
                            </div>
                        </div>

                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">
                            Staff
                        </span>
                    </div>

                    {{-- Employee Details --}}
                    <div class="mt-6 space-y-3">

                        <div class="flex items-center gap-3 text-sm text-gray-600">
                            <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <span class="truncate">{{ $employee->email }}</span>
                        </div>

                        <div class="flex items-center gap-3 text-sm text-gray-600">
                            <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 5a2 2 0 012-2h3l2 5-2 1a11 11 0 005 5l1-2 5 2v3a2 2 0 01-2 2A16 16 0 013 5z" />
                            </svg>
                            <span>{{ $employee->mobile_number ?? 'No mobile number' }}</span>
                        </div>
                    </div>

                    {{-- Assigned Branches --}}
                    <div class="mt-5 pt-4 border-t border-gray-100">
                        <p class="text-xs font-bold uppercase tracking-wide text-gray-500 mb-3">
                            Assigned Branches
                        </p>

                        <div class="flex flex-wrap gap-2">
                            @forelse($employee->branches as $branch)
                                <span class="px-3 py-1 bg-blue-50 text-blue-700 text-xs font-semibold rounded-full">
                                    {{ $branch->name }}
                                </span>
                            @empty
                                <span class="text-xs text-gray-400 italic">
                                    No branch assigned
                                </span>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- Card Footer --}}
                <div class="px-5 py-3 bg-gray-50 border-t border-gray-100 flex justify-between items-center">
                    <span class="text-xs text-gray-500">
                        Added {{ $employee->created_at->format('M d, Y') }}
                    </span>

                    <a href="{{ route('admin.employees.show', $employee->id) }}"
                        class="text-sm font-semibold text-blue-600 hover:text-blue-800 transition">
                        View Details &rarr;
                    </a>
                </div>
            </div>

            @if($loop->last)
                </div>
            @endif

        @empty
            <div class="bg-white border border-gray-200 rounded-xl p-12 text-center">
                <div class="w-16 h-16 mx-auto bg-gray-100 rounded-full flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 20h5v-2a4 4 0 00-5.5-3.72M9 20H3v-2a4 4 0 015.5-3.72M16 20v-2a4 4 0 00-8 0v2m4-10a4 4 0 100-8 4 4 0 000 8z" />
                    </svg>
                </div>

                <h3 class="text-lg font-bold text-gray-800">No Employees Found</h3>
                <p class="text-sm text-gray-500 mt-2">
                    You haven't created any employee accounts yet.
                </p>

                <a href="{{ route('admin.employees.create') }}"
                    class="inline-block mt-5 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition">
                    Create First Employee
                </a>
            </div>
        @endforelse

        {{-- Pagination --}}
        @if($employees->hasPages())
            <div class="mt-8">
                {{ $employees->links() }}
            </div>
        @endif

    </div>
</div>
@endsection