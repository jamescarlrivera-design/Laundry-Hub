
@extends('layouts.admin')
@section('content')



    <div class="max-w-4xl mx-auto py-8 px-6">

        {{-- Header --}}
        <div class="mb-6">
            <a href="{{ route('admin.employees.index') }}"
               class="text-sm text-blue-600 hover:text-blue-800 font-semibold">
                &larr; Back to Employees
            </a>

            <h1 class="text-2xl font-bold text-gray-800 mt-3">
                Edit Employee
            </h1>

            <p class="text-gray-500 text-sm mt-1">
                Update employee account information and branch assignments.
            </p>
        </div>

        {{-- Form Card --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">

            <form action="{{ route('admin.employees.update', $employee->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                {{-- Employee Information --}}
                <div class="mb-8">

                    <h2 class="text-lg font-bold text-gray-800 mb-4">
                        Employee Information
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        {{-- Name --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Full Name
                            </label>

                            <input type="text"
                                   name="name"
                                   value="{{ old('name', $employee->name) }}"
                                   placeholder="Enter employee name"
                                   class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">

                            @error('name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Email Address
                            </label>

                            <input type="email"
                                   name="email"
                                   value="{{ old('email', $employee->email) }}"
                                   placeholder="Enter email address"
                                   class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">

                            @error('email')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>

                <hr class="border-gray-200 mb-8">

                {{-- Password Section --}}
                <div class="mb-8">

                    <h2 class="text-lg font-bold text-gray-800 mb-1">
                        Change Password
                    </h2>

                    <p class="text-sm text-gray-500 mb-4">
                        Leave these fields blank if you don't want to change the password.
                    </p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        {{-- Password --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                New Password
                            </label>

                            <input type="password"
                                   name="password"
                                   placeholder="Enter new password"
                                   class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">

                            @error('password')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Confirm Password --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Confirm Password
                            </label>

                            <input type="password"
                                   name="password_confirmation"
                                   placeholder="Confirm new password"
                                   class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                        </div>

                    </div>
                </div>

                <hr class="border-gray-200 mb-8">

                {{-- Branch Assignment --}}
                <div class="mb-8">

                    <div class="mb-4">
                        <h2 class="text-lg font-bold text-gray-800">
                            Branch Assignment
                        </h2>

                        <p class="text-sm text-gray-500 mt-1">
                            Select the branches where this employee is assigned.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

                        @forelse($branches as $branch)

                            <label class="flex items-center gap-3 p-4 border border-gray-200 rounded-lg cursor-pointer hover:bg-blue-50 hover:border-blue-300 transition">

                                <input type="checkbox"
                                       name="branch_ids[]"
                                       value="{{ $branch->id }}"
                                       {{ in_array($branch->id, old('branch_ids', $assignedBranches)) ? 'checked' : '' }}
                                       class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">

                                <div>
                                    <p class="font-semibold text-gray-800 text-sm">
                                        {{ $branch->name }}
                                    </p>

                                    <p class="text-xs text-gray-500 mt-1">
                                        {{ $branch->branch_code }}
                                    </p>
                                </div>

                            </label>

                        @empty

                            <p class="text-sm text-gray-500">
                                No branches available.
                            </p>

                        @endforelse

                    </div>

                    @error('branch_ids')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror

                    @error('branch_ids.*')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror

                </div>

                {{-- Buttons --}}
                <div class="flex justify-end gap-3 border-t border-gray-200 pt-5">

                    <a href="{{ route('admin.employees.index') }}"
                       class="px-5 py-2.5 rounded-lg border border-gray-300 text-gray-700 font-semibold hover:bg-gray-100 transition">
                        Cancel
                    </a>

                    <button type="submit"
                            class="px-5 py-2.5 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 transition">
                        Update Employee
                    </button>

                </div>

            </form>

        </div>

    </div>
@endsection
