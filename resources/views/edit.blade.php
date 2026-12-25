
@extends('layouts.app')

@section('title', 'Edit Product')

@section('content')

<h2 class="fw-bold mb-4">Edit Product</h2>

<div class="card border-0 shadow-sm p-4">

    <form action="{{ route('products.update', $product->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Product Name</label>
            <input type="text" name="name"
                   class="form-control"
                   value="{{ old('name', $product->name) }}"
                   required>
            @error('name')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Category</label>
            <select name="category_id" class="form-select" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        @selected(old('category_id', $product->category_id) == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Price ($)</label>
                <input type="number" step="0.01" min="0"
                       name="price" class="form-control"
                       value="{{ old('price', $product->price) }}"
                       required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Stock</label>
                <input type="number" min="0" name="stock"
                       class="form-control"
                       value="{{ old('stock', $product->stock) }}"
                       required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description"
                      class="form-control"
                      rows="4">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Current Image</label><br>

            @if($product->image)
                <img src="{{ asset('storage/'.$product->image) }}"
                     width="100" class="mb-2">
            @else
                No Image
            @endif

            <input type="file" name="image"
                   class="form-control" accept="image/*">
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="1" @selected(old('status', $product->status) == 1)>
                    Active
                </option>
                <option value="0" @selected(old('status', $product->status) == 0)>
                    Inactive
                </option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            Update Product
        </button>

        <a href="{{ route('products.index') }}"
           class="btn btn-secondary">
            Cancel
        </a>

    </form>

</div>

@endsection
