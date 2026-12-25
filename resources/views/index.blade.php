
@extends('layouts.app')

@section('title', 'Online Store')

@section('content')
<div class="container-fluid px-3 px-md-4 py-4">

    {{-- Hero Banner --}}
    <section class="rounded-4 p-4 p-md-5 text-white mb-5"
        style="background:linear-gradient(115deg,#4c1d95,#7c3aed,#c084fc);">
        <div class="row align-items-center">
            <div class="col-md-8">
                <span class="badge rounded-pill bg-white text-purple px-3 py-2 mb-3"
                    style="color:#6d28d9;">
                    WELCOME TO PURPLE SHOP
                </span>

                <h1 class="display-5 fw-bold mb-3">
                    Discover Your<br>Favorite Products
                </h1>

                <p class="fs-6 mb-4 text-white-50">
                    Find quality products at great prices.
                    Enjoy shopping with PurpleShop.
                </p>

                <a href="#products"
                   class="btn btn-light rounded-pill px-4 py-2 fw-bold"
                   style="color:#6d28d9;">
                    Shop Now <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <div class="col-md-4 text-center d-none d-md-block">
                <i class="bi bi-bag-heart-fill"
                   style="font-size:150px;color:rgba(255,255,255,.25);"></i>
            </div>
        </div>
    </section>

    {{-- Category Section --}}
    <div class="mb-5">
        <h3 class="fw-bold mb-3">Browse Categories</h3>

        <div class="d-flex flex-wrap gap-2">
            <span class="badge rounded-pill px-3 py-2"
                style="background:#7c3aed;font-size:13px;">
                All Categories
            </span>

            @foreach($categories as $category)
                <span class="badge rounded-pill px-3 py-2"
                    style="background:#f3e8ff;color:#6d28d9;font-size:13px;">
                    {{ $category->name }}
                </span>
            @endforeach
        </div>
    </div>

    {{-- Products --}}
    <section id="products">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-1">Featured Products</h3>
                <p class="text-muted mb-0">Explore our latest collection</p>
            </div>

            <span class="text-muted">
                {{ $products->total() }} products
            </span>
        </div>

        <div class="row g-3 g-md-4">

            @forelse($products as $product)
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card h-100 border-0 rounded-4 overflow-hidden"
                         style="box-shadow:0 5px 25px rgba(70,40,110,.07);">

                        <div class="position-relative">
                            @if($product->image)
                                <img
                                    src="{{ asset('storage/'.$product->image) }}"
                                    alt="{{ $product->name }}"
                                    class="w-100"
                                    style="height:210px;object-fit:cover;">
                            @else
                                <div class="d-flex align-items-center justify-content-center"
                                     style="height:210px;background:#f3e8ff;">
                                    <i class="bi bi-image"
                                       style="font-size:55px;color:#a78bfa;"></i>
                                </div>
                            @endif

                            <span class="badge position-absolute top-0 start-0 m-3 rounded-pill"
                                  style="background:#7c3aed;">
                                {{ $product->category->name ?? 'General' }}
                            </span>
                        </div>

                        <div class="card-body p-3">
                            <h6 class="fw-bold mb-2">
                                {{ $product->name }}
                            </h6>

                            <p class="text-muted small mb-3">
                                {{ \Illuminate\Support\Str::limit($product->description ?? 'Quality product', 65) }}
                            </p>

                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold fs-5"
                                      style="color:#7c3aed;">
                                    ${{ number_format($product->price, 2) }}
                                </span>

                                @if($product->stock > 0)
                                    <span class="badge rounded-pill"
                                          style="background:#dcfce7;color:#166534;">
                                        In Stock
                                    </span>
                                @else
                                    <span class="badge bg-secondary rounded-pill">
                                        Out of Stock
                                    </span>
                                @endif
                            </div>
                        </div>

                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="modern-card text-center py-5">
                        <i class="bi bi-bag-x"
                           style="font-size:55px;color:#a78bfa;"></i>
                        <h5 class="fw-bold mt-3">No Products Yet</h5>
                        <p class="text-muted">
                            Products will appear here when added by Admin.
                        </p>
                        <a href="{{ route('products.create') }}"
                           class="btn purple-btn">
                            Add First Product
                        </a>
                    </div>
                </div>
            @endforelse

        </div>

        <div class="d-flex justify-content-center mt-5">
            {{ $products->links('pagination::bootstrap-5') }}
        </div>
    </section>

    <footer class="text-center text-muted py-5">
        <div class="fw-bold mb-2" style="color:#7c3aed;">
            <i class="bi bi-bag-heart-fill"></i> PurpleShop
        </div>
        <small>© {{ date('Y') }} PurpleShop. All rights reserved.</small>
    </footer>

</div>
@endsection
