<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Punto de Venta - Mueblería El Roble')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f5f5f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar-pos {
            background-color: #2C3E50;
            padding: 8px 16px;
            color: white;
        }
        .navbar-pos .brand {
            font-weight: bold;
            font-size: 18px;
        }
        .navbar-pos .brand i {
            margin-right: 8px;
        }
        .navbar-pos .user-info {
            font-size: 14px;
            opacity: 0.9;
        }
        .btn-primary-custom {
            background-color: #8B5A2B;
            border-color: #8B5A2B;
            color: white;
        }
        .btn-primary-custom:hover {
            background-color: #6B3E1A;
            border-color: #6B3E1A;
            color: white;
        }
        .card {
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        .pos-container {
            height: calc(100vh - 70px);
            overflow: hidden;
        }
        .product-item {
            cursor: pointer;
            transition: transform 0.2s;
            border: 1px solid #e0e0e0;
        }
        .product-item:hover {
            transform: scale(1.03);
            border-color: #8B5A2B;
        }
        .product-list {
            max-height: 400px;
            overflow-y: auto;
        }
        .cart-items {
            max-height: 280px;
            overflow-y: auto;
        }
        .alert-stock-bajo {
            background-color: #fee2e2;
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Navbar simple para el POS -->
    <nav class="navbar-pos d-flex justify-content-between align-items-center">
        <div class="brand">
            <i class="bi bi-cart-plus"></i> Punto de Venta
        </div>
        <div class="d-flex align-items-center gap-3">
            <span class="user-info">
                <i class="bi bi-person-circle"></i> {{ Auth::user()->nombre_completo ?? 'Usuario' }}
            </span>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-light">
                    <i class="bi bi-box-arrow-right"></i> Salir
                </button>
            </form>
        </div>
    </nav>

    <div class="container-fluid mt-2 pos-container">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>