
@extends('layouts.app')

@section('title', $product->name)

@section('content')

<style>
    .product-detail-card {
        background: #fff;
        border-radius: 22px;
        padding: 25px;
        box-shadow: 0 5px 25px rgba(70,40,110,.07);
    }

    .detail-image {
        width: 100%;
        height: 430px;
        object-fit: contain;
        padding: 20px;
        background: #faf5ff;
        border-radius: 18px;
    }

    .detail-price {
        color: #7c3aed;
        font-size: 32px;
        font-weight: 800;
    }

    .detail-btn {
        background: #7c3aed;
        color: white;
        border: none;
        border-radius: 12px;
        padding: 13px 25px;
        font-weight: 700;
    }

    .detail-btn:hover {
        background: #5b21b6;
        color: white;
    }

    .related-card {
        border: 0;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(70,40,110,.07);
        height: 100%;
    }

    .related-image {
        width: 100%;
        height: 180px;
        object-fit: contain;
        padding: 12px;
        background: #faf5ff;
    }

    @media(max-width:767px) {
        .detail-image {
            height: 280px;
        }
    }
</style>

<div class="container-fluid px-3 px-md-4 py-4">

    {{-- Breadcrumb --}}
    <div class="mb-4">
        <a href="{{ route('shop') }}" class="text-decoration-none"
           style="color:#7c3aed;">
            <i class="bi bi-house"></i> Home
        </a>
        <span class="text-muted mx-2">/</span>
        <span class="text-muted">Product Details</span>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- Product Details --}}
    <div class="product-detail-card mb-5">

        <div class="row g-4 align-items-center">

            <div class="col-md-6">

                @if($product->image)
                    <img
                        src="{{ asset('storage/'.$product->image) }}"
                        alt="{{ $product->name }}"
                        class="detail-image">
                @else
                    <div class="detail-image d-flex align-items-center justify-content-center">
                        <i class="bi bi-image"
                           style="font-size:90px;color:#a78bfa;"></i>
                    </div>
                @endif

            </div>

            <div class="col-md-6">

                <span class="badge rounded-pill px-3 py-2 mb-3"
                      style="background:#f3e8ff;color:#6d28d9;">
                    {{ $product->category->name ?? 'General' }}
                </span>

                <h1 class="fw-bold mb-3">
                    {{ $product->name }}
                </h1>

                <div class="detail-price mb-3">
                    ${{ number_format($product->price, 2) }}
                </div>

                <hr>

                <h6 class="fw-bold">Product Description</h6>

                <p class="text-muted">
                    {{ $product->description ?? 'No description available.' }}
                </p>

                <div class="mb-4">
                    @if($product->stock > 0)
                        <span class="badge rounded-pill px-3 py-2"
                              style="background:#dcfce7;color:#166534;">
                            <i class="bi bi-check-circle"></i>
                            In Stock: {{ $product->stock }}
                        </span>
                    @else
                        <span class="badge bg-secondary">
                            Out of Stock
                        </span>
                    @endif
                </div>

                @if($product->stock > 0)

                    <form action="{{ route('cart.store', $product->id) }}"
                          method="POST">

                        @csrf

                        <label class="form-label fw-semibold">
                            Quantity
                        </label>

                        <div class="d-flex gap-3 align-items-center mb-4">

                            <input
                                type="number"
                                name="quantity"
                                class="form-control"
                                value="1"
                                min="1"
                                max="{{ $product->stock }}"
                                required
                                style="max-width:120px;">

                            <span class="text-muted small">
                                Maximum {{ $product->stock }} items
                            </span>

                        </div>

                        <button type="submit" class="detail-btn">
                            <i class="bi bi-cart-plus me-2"></i>
                            Add to Cart
                        </button>

                    </form>

                @else

                    <button class="btn btn-secondary" disabled>
                        <i class="bi bi-cart-x"></i>
                        Out of Stock
                    </button>

                @endif

                <div class="mt-4">
                    <a href="{{ route('shop') }}"
                       class="text-decoration-none"
                       style="color:#7c3aed;">
                        <i class="bi bi-arrow-left"></i>
                        Continue Shopping
                    </a>
                </div>

            </div>

        </div>

    </div>


    {{-- Related Products --}}
    @if($relatedProducts->count() > 0)

        <section class="mb-5">

            <h3 class="fw-bold mb-4">
                Related Products
            </h3>

            <div class="row g-3 g-md-4">

                @foreach($relatedProducts as $item)

                    <div class="col-6 col-md-3">

                        <div class="related-card">

                            @if($item->image)
                                <img
                                    src="{{ asset('storage/'.$item->image) }}"
                                    class="related-image"
                                    alt="{{ $item->name }}">
                            @else
                                <div class="related-image d-flex align-items-center justify-content-center">
                                    <i class="bi bi-image"
                                       style="font-size:45px;color:#a78bfa;"></i>
                                </div>
                            @endif

                            <div class="p-3">

                                <h6 class="fw-bold">
                                    {{ $item->name }}
                                </h6>

                                <div class="fw-bold mb-3"
                                     style="color:#7c3aed;">
                                    ${{ number_format($item->price, 2) }}
                                </div>

                                <a href="{{ route('shop.products.show', $item->id) }}"
                                   class="btn btn-sm w-100"
                                   style="background:#7c3aed;color:white;">
                                    View Details
                                </a>

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

        </section>

    @endif

</div>

@endsection
