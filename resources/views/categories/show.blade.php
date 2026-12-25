
@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Category Details</h2>
            <p class="text-muted">View category information</p>
        </div>

        <div>
            <a href="{{ route('categories.edit', $category->id) }}"
               class="btn btn-primary">
                <i class="bi bi-pencil-square"></i> Edit
            </a>

            <a href="{{ route('categories.index') }}"
               class="btn btn-secondary">
                Back
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <div class="mb-3">
                <label class="text-muted">Category ID</label>
                <h5>{{ $category->id }}</h5>
            </div>

            <hr>

            <div class="mb-3">
                <label class="text-muted">Category Name</label>
                <h5>{{ $category->name }}</h5>
            </div>

            <hr>

            <div class="mb-3">
                <label class="text-muted">Slug</label>
                <h5>{{ $category->slug }}</h5>
            </div>

            <hr>

            <div class="mb-3">
                <label class="text-muted">Description</label>
                <p>{{ $category->description ?? 'No description' }}</p>
            </div>

            <hr>

            <div class="mb-3">
                <label class="text-muted">Status</label>
                @if($category->status)
                    <span class="badge bg-success">Active</span>
                @else
                    <span class="badge bg-danger">Inactive</span>
                @endif
            </div>

            <hr>

            <div>
                <label class="text-muted">Created At</label>
                <p>{{ $category->created_at?->format('d M Y, h:i A') }}</p>
            </div>

        </div>
    </div>
</div>
@endsection
