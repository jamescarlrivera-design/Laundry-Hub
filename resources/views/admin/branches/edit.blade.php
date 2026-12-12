
@extends('layouts.admin')

@section('title', 'Edit Branch')
@section('page-heading', 'Edit Branch')

@section('content')

<div class="max-w-4xl mx-auto space-y-6">

    <div>
        <h2 class="text-2xl font-bold text-gray-800">
            Edit Branch
        </h2>

        <p class="text-gray-500 text-sm mt-1">
            Update the information for {{ $branch->name }}.
        </p>
    </div>

    @include('admin.branches.partials.form', [
        'branch' => $branch,
        'action' => route('admin.branches.update', $branch->id),
        'method' => 'PUT'
    ])

</div>

@endsection
