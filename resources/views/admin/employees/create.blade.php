
@extends('layouts.admin')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- Header --}}
    <div class="mb-8">
        <a href="{{ route('admin.employees.index') }}"
            class="text-sm text-gray-500 hover:text-blue-600 font-medium">
            &larr; Back to Employees
        </a>

        <h1 class="text-2xl font-bold text-gray-800 mt-3">
            Create Employee Account
        </h1>
        <p class="text-sm text-gray-500 mt-1">
            Register a new staff member and assign their branch.
        </p>
    </div>

    <form action="{{ route('admin.employees.store') }}" method="POST">
        @csrf

        <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">

            {{-- Personal Information --}}
            <div class="p-6 sm:p-8">
                <h2 class="text-lg font-bold text-gray-800">
                    Personal Information
                </h2>
                <p class="text-sm text-gray-500 mt-1 mb-6">
                    Enter the employee's basic information.
                </p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    {{-- Full Name --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Full Name <span class="text-red-500">*</span>
                        </label>

                        <input type="text" name="name"
                            value="{{ old('name') }}"
                            placeholder="Enter full name"
                            class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">

                        @error('name')
                            <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Email Address <span class="text-red-500">*</span>
                        </label>

                        <input type="email" name="email"
                            value="{{ old('email') }}"
                            placeholder="employee@example.com"
                            class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">

                        @error('email')
                            <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Contact Number --}}
                <div>
                      <label class="block text-sm font-semibold text-gray-700 mb-2">
                      Contact Number <span class="text-red-500">*</span>
                        </label>

                        <input type="tel" name="contact_number"
                             value="{{ old('contact_number') }}"
                             placeholder="09XXXXXXXXX"
                             class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">

                        @error('contact_number')
                           <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                       @enderror
                 </div>

                  

                </div>
            </div>

            <div class="border-t border-gray-100"></div>

            {{-- Account Security --}}
            <div class="p-6 sm:p-8">
                <h2 class="text-lg font-bold text-gray-800">
                    Account Security
                </h2>
                <p class="text-sm text-gray-500 mt-1 mb-6">
                    Set the employee's initial login password.
                </p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Password <span class="text-red-500">*</span>
                        </label>

                        <input type="password" name="password"
                            placeholder="Minimum 8 characters"
                            class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">

                        @error('password')
                            <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Confirm Password <span class="text-red-500">*</span>
                        </label>

                        <input type="password" name="password_confirmation"
                            placeholder="Confirm password"
                            class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                    </div>

                </div>
            </div>

            <div class="border-t border-gray-100"></div>

            {{-- Branch Assignment --}}
            <div class="p-6 sm:p-8">
                <h2 class="text-lg font-bold text-gray-800">
                    Branch Assignment
                </h2>
                <p class="text-sm text-gray-500 mt-1 mb-5">
                    Select one or more branches where this employee will work.
                </p>

                @error('branch_ids')
                    <p class="text-sm text-red-500 mb-3">{{ $message }}</p>
                @enderror

                @error('branch_ids.*')
                    <p class="text-sm text-red-500 mb-3">{{ $message }}</p>
                @enderror

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    @forelse($branches as $branch)
                        <label class="flex items-center gap-3 p-4 border border-gray-200 rounded-lg cursor-pointer hover:border-blue-400 hover:bg-blue-50 transition">

                            <input type="checkbox"
                                name="branch_ids[]"
                                value="{{ $branch->id }}"
                                {{ in_array($branch->id, old('branch_ids', [])) ? 'checked' : '' }}
                                class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">

                            <div>
                                <p class="text-sm font-semibold text-gray-800">
                                    {{ $branch->name }}
                                </p>
                                <p class="text-xs text-gray-500 mt-1">
                                    {{ $branch->branch_code }}
                                </p>
                            </div>

                        </label>
                    @empty
                        <p class="text-sm text-gray-500 col-span-2">
                            No active branches available.
                        </p>
                    @endforelse

                </div>
            </div>

            {{-- Footer --}}
            <div class="px-6 sm:px-8 py-5 bg-gray-50 border-t border-gray-200 flex flex-col-reverse sm:flex-row justify-end gap-3">

                <a href="{{ route('admin.employees.index') }}"
                    class="px-5 py-2.5 text-sm font-semibold text-gray-600 bg-white border border-gray-300 rounded-lg hover:bg-gray-100 text-center">
                    Cancel
                </a>

                <button type="submit"
                    class="px-5 py-2.5 text-sm font-semibold text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition">
                    Create Employee
                </button>

            </div>

        </div>
    </form>
</div>
@endsection
