@extends('layouts.front')

@section('content')
<div class="container py-4">
    <h3 class="mb-4 fw-bold">Portal Marketplace</h3>

    <!-- Form Search & Filter Kategori -->
    <form action="{{ route('home-page') }}" method="GET" class="row g-2 mb-4">
        <div class="col-md-5">
            <input type="text" name="search" class="form-control" placeholder="Cari nama produk..." value="{{ request('search') }}">
        </div>
        <div class="col-md-4">
            <select name="category" class="form-select">
                <option value="">-- Semua Kategori --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-primary w-100">Cari / Filter</button>
        </div>
    </form>

    <!-- Grid Produk yang Diambil dari Database -->
    <div class="row">
        @forelse($products as $p)
            <div class="col-md-3 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="{{ asset('storage/' . $p->image) }}" class="card-img-top" style="height: 200px; object-fit: cover;" alt="{{ $p->name }}">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold">{{ $p->name }}</h5>
                        <p class="text-muted small mb-1">Kategori: {{ $p->category->name ?? '-' }}</p>
                        <p class="text-danger fw-bold fs-5">Rp {{ number_format($p->price) }}</p>
                        <p class="small text-secondary">Stok: <strong>{{ $p->stock }}</strong></p>
                        <a href="{{ route('product.detail', $p->id) }}" class="btn btn-primary mt-auto w-100">Detail & Beli</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center text-muted py-5">
                <h5>Belum ada produk yang tersedia.</h5>
            </div>
        @endforelse
    </div>
</div>
@endsection