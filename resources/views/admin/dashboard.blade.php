<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-4 bg-light">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Dashboard Admin</h2>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm">Logout</button>
            </form>
        </div>

        <div class="mb-4">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">Dashboard</a>
            <a href="{{ route('categories.index') }}" class="btn btn-outline-primary">Kelola Kategori</a>
            <a href="{{ route('products.index') }}" class="btn btn-outline-primary">Kelola Produk</a>
            <a href="{{ route('admin.orders') }}" class="btn btn-outline-primary">Daftar Pesanan</a>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <div class="card bg-primary text-white p-3 shadow-sm">
                    <h5>Total Produk</h5>
                    <h2>{{ $totalProducts }}</h2>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card bg-success text-white p-3 shadow-sm">
                    <h5>Total Kategori</h5>
                    <h2>{{ $totalCategories }}</h2>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card bg-warning text-dark p-3 shadow-sm">
                    <h5>Total Pesanan</h5>
                    <h2>{{ $totalOrders }}</h2>
                </div>
            </div>
        </div>
    </div>
</body>
</html>