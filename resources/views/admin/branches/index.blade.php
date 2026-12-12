@extends('layouts.admin')

@section('page-heading', 'Branches')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                Branch Management
            </h2>
            <p class="text-gray-500 text-sm">
                Manage all your laundry branches.
            </p>
        </div>

        <a href="{{ route('admin.branches.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
            + Add Branch
        </a>
    </div>

    {{-- Branch Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

        @forelse ($branches as $branch)

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition">

                {{-- Branch Image --}}
                <div class="h-40 bg-gray-100">
                    @if ($branch->image)
                        <img src="{{ asset('storage/' . $branch->image) }}"
                             alt="{{ $branch->name }}"
                             class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-gray-400">
                            <span class="text-5xl">🏢</span>
                        </div>
                    @endif
                </div>

                {{-- Branch Details --}}
                <div class="p-5">

                    <div class="flex justify-between items-start mb-2">
                        <h3 class="text-lg font-semibold text-gray-800">
                            {{ $branch->name }}
                        </h3>

                        <span class="px-2 py-1 text-xs rounded-full
                            {{ $branch->status === 'active'
                                ? 'bg-green-100 text-green-700'
                                : 'bg-red-100 text-red-700' }}">
                            {{ ucfirst($branch->status) }}
                        </span>
                    </div>

                    <p class="text-sm text-gray-500 mb-1">
                        {{ $branch->branch_code }}
                    </p>

                    <p class="text-sm text-gray-600 mb-4">
                        {{ $branch->address }}
                    </p>

                    <div class="border-t pt-4 flex justify-between items-center">

                        <a href="{{route('admin.branches.show', $branch->id)}}"
                           class="text-blue-600 text-sm font-medium hover:underline">
                            View Details →
                        </a>

                        <a href="{{route('admin.branches.edit', $branch->id)}}"
                           class="text-gray-500 text-sm hover:text-blue-600">
                            Edit
                        </a>

                    </div>

                </div>
            </div>

        @empty

            <div class="col-span-full bg-white rounded-xl p-10 text-center">
                <p class="text-gray-500">
                    No branches found.
                </p>
            </div>

        @endforelse

    </div>

    {{-- Pagination --}}
    <div>
        {{ $branches->links() }}
    </div>

</div>

@endsection
