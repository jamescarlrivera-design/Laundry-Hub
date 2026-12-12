
@extends('layouts.admin')

@section('title', 'Create Service')
@section('page-heading', 'Create Service')

@section('content')

<div class="max-w-4xl mx-auto space-y-6">

    <div>
        <h2 class="text-2xl font-bold text-gray-800">
            Add New Service
        </h2>

        <p class="text-gray-500 text-sm mt-1">
            Add a new laundry service and configure its pricing.
        </p>
    </div>

    @include('admin.services.partials.form', [
        'action' => route('admin.services.store'),
        'method' => 'POST'
    ])

</div>

@endsection
