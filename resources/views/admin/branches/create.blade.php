@extends('layouts.admin')

@section('title', 'Add Branch')
@section('page-heading', 'Add Branch')

@section('content')

<div class="max-w-4xl mx-auto space-y-6">

    <div>
        <h2 class="text-2xl font-bold text-gray-800">
            Add New Branch
        </h2>

        <p class="text-gray-500 text-sm mt-1">
            Register a new Laundry Hub branch.
        </p>
    </div>

    @include('admin.branches.partials.form')

</div>

@endsection