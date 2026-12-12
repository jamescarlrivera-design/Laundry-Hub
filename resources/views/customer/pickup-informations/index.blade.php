@extends('layouts.customer')

@section('content')
    <div class="max-w-6xl mx-auto px-4 py-8">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">
                    My Pickup Information
                </h1>
                <p class="text-gray-500 text-sm mt-1">
                    Manage your saved pickup addresses and contact information.
                </p>
            </div>

            @if($pickupInformations->count() < 3)
                <a href="{{ route('customer.pickup-informations.create') }}"
                    class="px-5 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-semibold hover:bg-blue-700 transition">
                    + Add Pickup Information
                </a>
            @endif
        </div>

        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="mb-5 p-4 bg-green-100 text-green-700 rounded-lg text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-5 p-4 bg-red-100 text-red-700 rounded-lg text-sm">
                {{ session('error') }}
            </div>
        @endif

        {{-- Address Count --}}
        <div class="mb-6 flex justify-between items-center">
            <p class="text-sm text-gray-600">
                Saved addresses: <span class="font-semibold">{{ $pickupInformations->count() }}/3</span>
            </p>
        </div>

        {{-- Pickup Information Cards --}}
        @forelse($pickupInformations as $information)

            <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 mb-5">

                <div class="flex flex-col sm:flex-row justify-between gap-4">

                    {{-- Information --}}
                    <div class="flex-1">

                        <div class="flex items-center gap-2 mb-4">
                            <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center">
                                <span class="text-lg">📍</span>
                            </div>

                            <h2 class="font-bold text-gray-800">
                                Pickup Address {{ $loop->iteration }}
                            </h2>
                        </div>

                        <div class="space-y-3 text-sm">

                            <div>
                                <p class="text-gray-400 text-xs uppercase font-semibold">
                                    Contact Number
                                </p>
                                <p class="text-gray-700 font-medium">
                                    {{ $information->contact_number }}
                                </p>
                            </div>

                            <div>
                                <p class="text-gray-400 text-xs uppercase font-semibold">
                                    Address
                                </p>
                                <p class="text-gray-700">
                                    {{ $information->address }}
                                </p>
                            </div>

                            @if($information->landmark)
                                <div>
                                    <p class="text-gray-400 text-xs uppercase font-semibold">
                                        Landmark
                                    </p>
                                    <p class="text-gray-700">
                                        {{ $information->landmark }}
                                    </p>
                                </div>
                            @endif

                            @if($information->additional_instructions)
                                <div>
                                    <p class="text-gray-400 text-xs uppercase font-semibold">
                                        Additional Instructions
                                    </p>
                                    <p class="text-gray-700">
                                        {{ $information->additional_instructions }}
                                    </p>
                                </div>
                            @endif

                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="flex items-center gap-2">

                        {{-- Edit Button --}}
                        <a href="{{ route('customer.pickup-informations.edit', $information->id) }}"
                            class="inline-flex items-center justify-center gap-2 px-4 py-2 text-sm font-semibold text-blue-600 bg-blue-50 border border-blue-200 rounded-lg hover:bg-blue-100 transition whitespace-nowrap">

                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z" />
                            </svg>

                            Edit
                        </a>

                        {{-- Delete Button --}}
                        <form action="{{ route('customer.pickup-informations.destroy', $information->id) }}" method="POST"
                            onsubmit="return confirm('Are you sure you want to delete this pickup information?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                class="inline-flex items-center justify-center gap-2 px-4 py-2 text-sm font-semibold text-red-600 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 transition whitespace-nowrap">

                                Delete
                            </button>
                        </form>

                    </div>
                </div>

            </div>

        @empty

            <div class="bg-white border border-gray-200 rounded-xl p-12 text-center">

                <div class="text-5xl mb-4">📍</div>

                <h2 class="text-lg font-bold text-gray-800 mb-2">
                    No Pickup Information Yet
                </h2>

                <p class="text-gray-500 text-sm mb-6">
                    Add your pickup address and contact information to make ordering easier.
                </p>

                <a href="{{ route('customer.pickup-informations.create') }}"
                    class="inline-block px-6 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-semibold hover:bg-blue-700 transition">
                    Add Pickup Information
                </a>

            </div>

        @endforelse

    </div>
@endsection