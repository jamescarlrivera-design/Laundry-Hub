@extends('layouts.customer')

@section('content')



    <div class="max-w-7xl  mx-auto px-6 py-8">

        {{-- Header --}}
        <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

            <div>
                <h1 class="text-3xl font-bold text-gray-800">
                    Dashboard
                </h1>

                <p class="text-gray-500 mt-2">
                    Welcome back, {{ auth()->user()->name }}!
                    Manage and track your laundry orders here.
                </p>
            </div>

          

        </div>

        @if (file_exists(public_path('images/promotionalimage.png')))

            <div class="w-full mb-8 overflow-hidden rounded-2xl">
                <img src="{{ asset('images/promotionalimage.png') }}" class="w-full h-64 sm:h-72 object-cover"
                    alt="Laundry Hub Promotion">
            </div>

        @else

            <div
                class="w-full h-64 sm:h-72 mb-8 bg-gray-50 border-2 border-dashed border-gray-300 rounded-2xl flex items-center justify-center">
                <div class="text-center">
                    <h3 class="text-lg font-semibold text-gray-700">
                        No images yet
                    </h3>
                    <p class="text-sm text-gray-400">
                        Promotional images will appear here.
                    </p>
                </div>
            </div>

        @endif





        {{-- Quick Actions --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 mb-8">

            {{-- New Request --}}
            <a href="{{ route('customer.branches.index') }}"
                class="flex items-center justify-between bg-blue-900 border border-blue-600 rounded-xl shadow-sm p-5 hover:bg-blue-700 hover:shadow-md transition">

                <div>
                    <h3 class="font-bold text-white">
                        New Laundry Request
                    </h3>

                    <p class="text-sm text-blue-100 mt-1">
                        Place a new laundry order.
                    </p>
                </div>

                <span class="text-white text-2xl font-bold">+</span>
            </a>


            {{-- My Requests --}}
            <a href="{{ route('customer.requests.index') }}"
                class="flex items-center justify-between bg-white border border-gray-200 rounded-xl shadow-sm p-5 hover:shadow-md hover:border-blue-300 transition">

                <div>
                    <h3 class="font-bold text-gray-800">
                        My Laundry Requests
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        Track all your laundry orders.
                    </p>
                </div>

                <span class="text-blue-600 text-xl">→</span>
            </a>

        </div>



        {{-- Dashboard Statistics --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

            {{-- Total Requests --}}
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6">

                <div class="flex items-center justify-between">

                    <div>
                        <p class="text-sm text-gray-500">
                            Total Requests
                        </p>

                        <h2 class="text-3xl font-bold text-gray-800 mt-2">
                            {{ $totalRequests ?? 0 }}
                        </h2>
                    </div>

                    <div class="bg-gray-100 p-3 rounded-xl">
                        <svg class="w-7 h-7 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>

                </div>
            </div>


            {{-- Pending Requests --}}
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6">

                <div class="flex items-center justify-between">

                    <div>
                        <p class="text-sm text-gray-500">
                            Pending
                        </p>

                        <h2 class="text-3xl font-bold text-yellow-600 mt-2">
                            {{ $pendingRequests ?? 0 }}
                        </h2>
                    </div>

                    <div class="bg-yellow-100 p-3 rounded-xl">
                        <svg class="w-7 h-7 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>

                </div>
            </div>


            {{-- Processing Requests --}}
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6">

                <div class="flex items-center justify-between">

                    <div>
                        <p class="text-sm text-gray-500">
                            Processing
                        </p>

                        <h2 class="text-3xl font-bold text-blue-600 mt-2">
                            {{ $processingRequests ?? 0 }}
                        </h2>
                    </div>

                    <div class="bg-blue-100 p-3 rounded-xl">
                        <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </div>

                </div>
            </div>


            {{-- Completed Requests --}}
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6">

                <div class="flex items-center justify-between">

                    <div>
                        <p class="text-sm text-gray-500">
                            Completed
                        </p>

                        <h2 class="text-3xl font-bold text-green-600 mt-2">
                            {{ $completedRequests ?? 0 }}
                        </h2>
                    </div>

                    <div class="bg-green-100 p-3 rounded-xl">
                        <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>

                </div>
            </div>

        </div>


        {{-- Recent Laundry Requests --}}
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden mb-8">

            <div class="p-6 border-b border-gray-200 flex items-center justify-between">

                <div>
                    <h2 class="text-xl font-bold text-gray-800">
                        Recent Laundry Requests
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        Keep track of your latest laundry orders.
                    </p>
                </div>

                <a href="{{ route('customer.requests.index') }}"
                    class="text-sm font-semibold text-blue-600 hover:text-blue-800">
                    View All →
                </a>

            </div>


            @forelse($recentRequests ?? [] as $request)

                <div class="p-6 border-b border-gray-100 last:border-0 hover:bg-gray-50 transition">

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">

                        <div>

                            <h3 class="font-semibold text-gray-800">
                                Request #{{ $request->id }}
                            </h3>

                            <p class="text-sm text-gray-500 mt-1">
                                {{ $request->branch->name ?? 'Unknown Branch' }}
                            </p>

                            <p class="text-xs text-gray-400 mt-1">
                                {{ $request->created_at->format('M d, Y h:i A') }}
                            </p>

                        </div>


                        <div class="flex items-center gap-4">

                            <div class="text-right">

                                <p class="font-bold text-gray-800">
                                    ₱{{ number_format($request->total_amount, 2) }}
                                </p>

                                @php
                                    $statusColors = [
                                        'pending' => 'bg-yellow-100 text-yellow-700',
                                        'approved' => 'bg-blue-100 text-blue-700',
                                        'processing' => 'bg-indigo-100 text-indigo-700',
                                        'completed' => 'bg-green-100 text-green-700',
                                        'cancelled' => 'bg-red-100 text-red-700',
                                    ];
                                @endphp

                                <span
                                    class="inline-block mt-2 px-3 py-1 rounded-full text-xs font-semibold {{ $statusColors[$request->status] ?? 'bg-gray-100 text-gray-700' }}">
                                    {{ ucfirst($request->status) }}
                                </span>

                            </div>

                            <a href="{{ route('customer.requests.show', $request->id) }}"
                                class="text-blue-600 hover:text-blue-800 font-semibold text-sm">
                                View
                            </a>

                        </div>

                    </div>

                </div>

            @empty

                <div class="p-10 text-center">

                    <div class="text-5xl mb-4">
                        🧺
                    </div>

                    <h3 class="font-semibold text-gray-800">
                        No laundry requests yet
                    </h3>

                    <p class="text-sm text-gray-500 mt-2">
                        Start by creating your first laundry request.
                    </p>

                    <a href="{{ route('customer.requests.create') }}"
                        class="inline-block mt-5 bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-lg text-sm font-semibold">
                        Create Laundry Request
                    </a>

                </div>

            @endforelse

        </div>




        {{-- Pickup Information
        <a href="{{ route('customer.pickup-information.index') }}"
            class="flex items-center justify-between p-5 border rounded-lg hover:bg-blue-50 hover:border-blue-300 transition">

            <div>
                <h3 class="font-semibold text-gray-800">
                    Pickup Information
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    Manage your pickup addresses.
                </p>
            </div>

            <span class="text-blue-600 text-xl">→</span>

        </a>
        --}}

    </div>

    </div>

    </div>

@endsection