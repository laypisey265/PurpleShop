
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Online Shopping System')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
            font-family: Arial, sans-serif;
        }
        .sidebar {
            min-height: 100vh;
            background: #172554;
            padding: 25px 15px;
        }
        .sidebar a {
            color: #dbeafe;
            display: block;
            padding: 12px;
            text-decoration: none;
            border-radius: 7px;
            margin-bottom: 8px;
        }
        .sidebar a:hover {
            background: #2563eb;
            color: white;
        }
        .main-content {
            padding: 30px;
        }
        .brand {
            color: white;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 30px;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">

        <aside class="col-md-2 sidebar">
            <div class="brand">🛒 Online Shop</div>

            <a href="{{ route('dashboard') }}">🏠 Dashboard</a>
            <a href="{{ route('products.index') }}">📦 Products</a>
            <a href="{{ route('categories.index') }}">📁 Categories</a>
            <a href="{{ route('customers.index') }}">👥 Customers</a>
            <a href="{{ route('orders.index') }}">🛍️ Orders</a>
        </aside>

        <main class="col-md-10 main-content">
            @yield('content')
        </main>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
