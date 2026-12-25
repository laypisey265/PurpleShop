
@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h2 class="page-heading mb-1">Dashboard Overview</h2>
            <p class="text-muted mb-0">Welcome back, Admin! Here's your store summary.</p>
        </div>

        <a href="{{ route('shop') }}" class="btn purple-btn">
            <i class="bi bi-shop me-2"></i>View Store
        </a>
    </div>

    <div class="row g-4">

        <div class="col-6 col-xl-4">
            <div class="modern-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted fw-semibold">Products</span>
                    <span class="rounded-3 p-3"
                          style="background:#f3e8ff;color:#7c3aed;">
                        <i class="bi bi-box-seam fs-4"></i>
                    </span>
                </div>
                <h2 class="fw-bold mb-1">{{ $products }}</h2>
                <a href="{{ route('products.index') }}"
                   class="small fw-semibold" style="color:#7c3aed;">
                    Manage Products →
                </a>
            </div>
        </div>

        <div class="col-6 col-xl-4">
            <div class="modern-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted fw-semibold">Categories</span>
                    <span class="rounded-3 p-3"
                          style="background:#ede9fe;color:#6d28d9;">
                        <i class="bi bi-tags fs-4"></i>
                    </span>
                </div>
                <h2 class="fw-bold mb-1">{{ $categories }}</h2>
                <a href="{{ route('categories.index') }}"
                   class="small fw-semibold" style="color:#7c3aed;">
                    Manage Categories →
                </a>
            </div>
        </div>

        <div class="col-6 col-xl-4">
            <div class="modern-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted fw-semibold">Customers</span>
                    <span class="rounded-3 p-3"
                          style="background:#fae8ff;color:#a21caf;">
                        <i class="bi bi-people fs-4"></i>
                    </span>
                </div>
                <h2 class="fw-bold mb-1">{{ $customers }}</h2>
                <a href="{{ route('customers.index') }}"
                   class="small fw-semibold" style="color:#7c3aed;">
                    Manage Customers →
                </a>
            </div>
        </div>

    </div>

    <div class="row g-4 mt-2">

        <div class="col-lg-7">
            <div class="modern-card p-4 h-100">
                <h5 class="fw-bold mb-3">Quick Actions</h5>
                <p class="text-muted">Manage your online store easily.</p>

                <div class="row g-3">
                    <div class="col-md-6">
                        <a href="{{ route('products.create') }}"
                           class="btn w-100 text-start p-3 rounded-3"
                           style="background:#f3e8ff;color:#6d28d9;">
                            <i class="bi bi-plus-circle me-2"></i>
                            Add New Product
                        </a>
                    </div>

                    <div class="col-md-6">
                        <a href="{{ route('categories.create') }}"
                           class="btn w-100 text-start p-3 rounded-3"
                           style="background:#ede9fe;color:#6d28d9;">
                            <i class="bi bi-folder-plus me-2"></i>
                            Add Category
                        </a>
                    </div>

                    <div class="col-md-6">
                        <a href="{{ route('customers.create') }}"
                           class="btn w-100 text-start p-3 rounded-3"
                           style="background:#fae8ff;color:#a21caf;">
                            <i class="bi bi-person-plus me-2"></i>
                            Add Customer
                        </a>
                    </div>

                    <div class="col-md-6">
                        <a href="{{ route('orders.create') }}"
                           class="btn w-100 text-start p-3 rounded-3"
                           style="background:#f5f3ff;color:#7c3aed;">
                            <i class="bi bi-cart-plus me-2"></i>
                            Create Order
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="modern-card p-4 h-100">
                <h5 class="fw-bold mb-3">Store Information</h5>

                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="rounded-3 p-3"
                         style="background:#f3e8ff;color:#7c3aed;">
                        <i class="bi bi-shop fs-3"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">PurpleShop</h6>
                        <small class="text-muted">Online Shopping System</small>
                    </div>
                </div>

                <hr>

                <p class="text-muted small mb-2">
                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                    Product Management
                </p>
                <p class="text-muted small mb-2">
                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                    Category Management
                </p>
                <p class="text-muted small mb-2">
                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                    Customer Management
                </p>
                <p class="text-muted small mb-0">
                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                    Order Management
                </p>
            </div>
        </div>

    </div>

</div>
@endsection
