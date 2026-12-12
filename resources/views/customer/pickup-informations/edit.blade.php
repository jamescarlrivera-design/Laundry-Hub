
@extends('layouts.customer')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-8">

    {{-- Header --}}
    <div class="mb-8">
        <a href="{{ route('customer.pickup-informations.index') }}"
            class="text-sm text-blue-600 hover:underline">
            ← Back to Pickup Information
        </a>

        <h1 class="text-2xl font-bold text-gray-800 mt-4">
            Edit Pickup Information
        </h1>

        <p class="text-gray-500 text-sm mt-1">
            Update your saved pickup address and contact details.
        </p>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 sm:p-8">

        <form action="{{ route('customer.pickup-informations.update', $pickupInformation->id) }}" method="POST">

            @csrf
            @method('PUT')

            {{-- Contact Number --}}
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Contact Number <span class="text-red-500">*</span>
                </label>

                <input type="text"
                    name="contact_number"
                    value="{{ old('contact_number', $pickupInformation->contact_number) }}"
                    placeholder="Enter your contact number"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">

                @error('contact_number')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Address --}}
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Complete Address <span class="text-red-500">*</span>
                </label>

                <textarea name="address"
                    rows="3"
                    placeholder="House number, street, barangay, city..."
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">{{ old('address', $pickupInformation->address) }}</textarea>

                @error('address')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Landmark --}}
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Landmark
                </label>

                <input type="text"
                    name="landmark"
                    value="{{ old('landmark', $pickupInformation->landmark) }}"
                    placeholder="Nearby establishment or landmark"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">

                @error('landmark')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Additional Instructions --}}
            <div class="mb-7">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Additional Instructions
                </label>

                <textarea name="additional_instructions"
                    rows="3"
                    placeholder="Example: Please call when you arrive."
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">{{ old('additional_instructions', $pickupInformation->additional_instructions) }}</textarea>

                @error('additional_instructions')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Buttons --}}
            <div class="flex flex-col sm:flex-row justify-end gap-3">

                <a href="{{ route('customer.pickup-informations.index') }}"
                    class="px-5 py-3 text-sm font-semibold text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 text-center transition">
                    Cancel
                </a>

                <button type="submit"
                    class="px-5 py-3 text-sm font-semibold text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition">
                    Update Pickup Information
                </button>

            </div>

        </form>

    </div>
</div>
@endsection
