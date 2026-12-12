
@extends('layouts.admin')

@section('title', 'Services')
@section('page-heading', 'Services')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                Laundry Services
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Manage the services offered by your laundry business.
            </p>
        </div>

        <a href="{{route('admin.services.create')}}"
           class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
            + Add Service
        </a>

    </div>

    {{-- Services Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

        @forelse($services as $service)

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 hover:shadow-md transition">

                {{-- Icon and Status --}}
                <div class="flex justify-between items-start mb-4">

                    <div class="w-12 h-12 flex items-center justify-center bg-blue-100 text-blue-600 rounded-xl">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="w-6 h-6"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M3 7h18M5 7l1 13h12l1-13M9 7V4h6v3"/>
                        </svg>
                    </div>

                    @if($service->status === 'active')
                        <span class="px-3 py-1 text-xs font-medium rounded-full bg-green-100 text-green-700">
                            Active
                        </span>
                    @else
                        <span class="px-3 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-600">
                            Inactive
                        </span>
                    @endif

                </div>

                {{-- Service Information --}}
                <h3 class="text-lg font-semibold text-gray-800">
                    {{ $service->service_name }}
                </h3>

                <p class="text-sm text-gray-500 mt-1 min-h-10">
                    {{ $service->description ?: 'No description available.' }}
                </p>

                {{-- Pricing --}}
                <div class="mt-4 py-4 border-t border-b border-gray-100">

                    <p class="text-xs text-gray-500 uppercase tracking-wide">
                        Service Price
                    </p>

                    <div class="flex items-baseline gap-1 mt-1">
                        <span class="text-2xl font-bold text-gray-800">
                            ₱{{ number_format($service->price, 2) }}
                        </span>

                        <span class="text-sm text-gray-500">
                            / {{ $service->unit }}
                        </span>
                    </div>

                    <p class="text-xs text-gray-500 mt-2">
                        Pricing Type:
                        <span class="font-medium text-gray-700">
                            {{ ucfirst(str_replace('_', ' ', $service->pricing_type)) }}
                        </span>
                    </p>

                </div>

                {{-- Actions --}}
                <div class="flex items-center gap-2 mt-4">

                    <a href="{{ route('admin.services.edit', $service->id) }}"
                       class="flex-1 text-center px-3 py-2 text-sm font-medium text-blue-600 bg-blue-50 rounded-lg hover:bg-blue-100">
                        Edit
                    </a>

                    <form action="{{-- route('admin.services.destroy', $service->id) --}}"
                          method="POST"
                          class="flex-1"
                          onsubmit="return confirm('Are you sure you want to delete this service?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="w-full px-3 py-2 text-sm font-medium text-red-600 bg-red-50 rounded-lg hover:bg-red-100">
                            Delete
                        </button>

                    </form>

                </div>

            </div>

        @empty

            <div class="col-span-full bg-white rounded-xl border border-gray-200 p-10 text-center">

                <div class="text-4xl mb-3">🧺</div>

                <h3 class="text-lg font-semibold text-gray-800">
                    No Services Found
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    Start by adding your first laundry service.
                </p>

                <a href="{{-- route('admin.services.create') --}}"
                   class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Add First Service
                </a>

            </div>

        @endforelse

    </div>

    {{-- Pagination --}}
    <div>
        {{ $services->links() }}
    </div>

</div>

@endsection
