
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'PurpleShop') | Online Shopping</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --purple: #7c3aed;
            --purple-dark: #5b21b6;
            --purple-light: #f3e8ff;
            --body-bg: #f8f7fc;
            --text-dark: #27213b;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--body-bg);
            color: var(--text-dark);
            font-family: Arial, sans-serif;
        }

        /* NAVBAR */
        .top-navbar {
            height: 72px;
            background: #fff;
            border-bottom: 1px solid #eee;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .brand {
            color: var(--purple-dark);
            font-size: 25px;
            font-weight: 800;
            text-decoration: none;
        }

        .brand i {
            color: var(--purple);
        }

        .nav-link {
            color: #514b61 !important;
            font-weight: 600;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--purple) !important;
        }

        .purple-btn {
            background: var(--purple);
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 10px 18px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
        }

        .purple-btn:hover {
            background: var(--purple-dark);
            color: #fff;
        }

        /* ADMIN LAYOUT */
        .admin-layout {
            display: flex;
            min-height: calc(100vh - 72px);
        }

        .sidebar {
            width: 250px;
            min-width: 250px;
            background: #fff;
            border-right: 1px solid #eee;
            padding: 25px 15px;
        }

        .sidebar-label {
            color: #999;
            font-size: 12px;
            font-weight: 700;
            margin: 10px 12px 15px;
            text-transform: uppercase;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 15px;
            margin-bottom: 7px;
            color: #514b61;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 600;
            transition: .2s;
        }

        .sidebar-link i {
            font-size: 19px;
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            background: var(--purple-light);
            color: var(--purple-dark);
        }

        .main-content {
            flex: 1;
            min-width: 0;
            padding: 30px;
        }

        .page-heading {
            font-size: 27px;
            font-weight: 800;
            margin-bottom: 25px;
        }

        .modern-card {
            background: #fff;
            border: 1px solid #eee;
            border-radius: 16px;
            padding: 22px;
            box-shadow: 0 4px 15px rgba(0,0,0,.03);
        }

        /* SHOP */
        .shop-navbar {
            background: linear-gradient(135deg, #5b21b6, #7c3aed);
        }

        .shop-navbar .brand,
        .shop-navbar .nav-link {
            color: #fff !important;
        }

        .shop-navbar .nav-link:hover {
            color: #e9d5ff !important;
        }

        .shop-main {
            min-height: 75vh;
        }

        .shop-footer {
            background: #24123f;
            color: #ddd;
            padding: 30px 15px;
            margin-top: 50px;
        }

        .shop-footer a {
            color: #ddd;
            text-decoration: none;
        }

        /* FORM */
        .form-control,
        .form-select {
            border-radius: 9px;
            padding: 11px 13px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--purple);
            box-shadow: 0 0 0 .2rem rgba(124,58,237,.12);
        }

        /* TABLE */
        .table thead th {
            background: var(--purple-light);
            color: var(--purple-dark);
            border: none;
        }

        /* RESPONSIVE */
        @media(max-width: 768px) {
            .sidebar {
                width: 75px;
                min-width: 75px;
                padding: 20px 8px;
            }

            .sidebar-link {
                justify-content: center;
                padding: 13px 5px;
            }

            .sidebar-link span,
            .sidebar-label {
                display: none;
            }

            .main-content {
                padding: 18px 12px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

@php
    $isShop = request()->routeIs(
        'shop',
        'shop.*',
        'cart.*',
        'checkout.*'
    );

    $cartCount = collect(session('cart', []))->sum('quantity');
@endphp

@if($isShop)

    <!-- SHOP NAVBAR -->
    <nav class="navbar navbar-expand-lg shop-navbar top-navbar">
        <div class="container">

            <a class="brand" href="{{ route('shop') }}">
                <i class="bi bi-bag-heart-fill"></i>
                PurpleShop
            </a>

            <button class="navbar-toggler bg-white"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#shopNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="shopNavbar">

                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('shop') ? 'active' : '' }}"
                           href="{{ route('shop') }}">
                            Home
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link"
                           href="{{ route('shop') }}#products">
                            Products
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link"
                           href="{{ route('cart.index') }}">
                            <i class="bi bi-cart3"></i>
                            Cart

                            @if($cartCount > 0)
                                <span class="badge bg-warning text-dark">
                                    {{ $cartCount }}
                                </span>
                            @endif
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link"
                           href="{{ route('dashboard') }}">
                            Admin
                        </a>
                    </li>

                </ul>

            </div>
        </div>
    </nav>

    <!-- SHOP CONTENT -->
    <main class="shop-main">
        @if(session('success'))
            <div class="container mt-3">
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close"
                            data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="container mt-3">
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button" class="btn-close"
                            data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="shop-footer">
        <div class="container text-center">
            <h5 class="fw-bold">PurpleShop</h5>
            <p class="mb-1">Your Favorite Online Shopping Store</p>
            <small>© {{ date('Y') }} PurpleShop. All Rights Reserved.</small>
        </div>
    </footer>

@else

    <!-- ADMIN NAVBAR -->
    <nav class="navbar top-navbar">
        <div class="container-fluid px-4">

            <a class="brand" href="{{ route('dashboard') }}">
                <i class="bi bi-bag-heart-fill"></i>
                PurpleShop
            </a>

            <div class="d-flex align-items-center gap-3">

                <a href="{{ route('shop') }}" class="purple-btn">
                    <i class="bi bi-shop me-2"></i>
                    Visit Store
                </a>

                <div class="text-secondary">
                    <i class="bi bi-person-circle fs-4"></i>
                </div>

            </div>
        </div>
    </nav>

    <!-- ADMIN SIDEBAR + CONTENT -->
    <div class="admin-layout">

        <aside class="sidebar">

            <div class="sidebar-label">MAIN MENU</div>

            <a href="{{ route('dashboard') }}"
               class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('products.index') }}"
               class="sidebar-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam"></i>
                <span>Products</span>
            </a>

            <a href="{{ route('categories.index') }}"
               class="sidebar-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                <i class="bi bi-tags"></i>
                <span>Categories</span>
            </a>

            <a href="{{ route('customers.index') }}"
               class="sidebar-link {{ request()->routeIs('customers.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i>
                <span>Customers</span>
            </a>

            <a href="{{ route('orders.index') }}"
               class="sidebar-link {{ request()->routeIs('orders.*') ? 'active' : '' }}">
                <i class="bi bi-receipt"></i>
                <span>Orders</span>
            </a>

            <div class="sidebar-label mt-4">STORE</div>

            <a href="{{ route('shop') }}" class="sidebar-link">
                <i class="bi bi-shop"></i>
                <span>Visit Store</span>
            </a>

        </aside>

        <main class="main-content">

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

            @yield('content')

        </main>

    </div>

@endif

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>
