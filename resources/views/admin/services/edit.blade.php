
@extends('layouts.admin')

@section('title', 'Edit Service')
@section('page-heading', 'Edit Service')

@section('content')

<div class="max-w-4xl mx-auto space-y-6">

    <div>
        <h2 class="text-2xl font-bold text-gray-800">
            Edit Service
        </h2>

        <p class="text-gray-500 text-sm mt-1">
            Update the information for {{ $service->service_name }}.
        </p>
    </div>

    @include('admin.services.partials.form', [
        'service' => $service,
        'action' => route('admin.services.update', ['service' => $service->id]),
        'method' => 'PUT'
    ])

</div>

@endsection
