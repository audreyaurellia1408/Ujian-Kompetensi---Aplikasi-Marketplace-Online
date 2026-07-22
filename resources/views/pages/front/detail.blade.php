<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Produk</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-4 bg-light">
    <div class="container" style="max-width: 800px;">
        <a href="{{ route('home-page') }}" class="btn btn-secondary mb-3">&laquo; Kembali</a>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="card p-4 shadow-sm">
            <div class="row">
                <div class="col-md-5">
                    <img src="{{ asset('storage/' . $product->image) }}" class="img-fluid rounded border" alt="{{ $product->name }}">
                </div>
                <div class="col-md-7">
                    <h2>{{ $product->name }}</h2>
                    <p class="text-muted">Kategori: {{ $product->category->name ?? '-' }}</p>
                    <h4 class="text-danger fw-bold">Rp {{ number_format($product->price) }}</h4>
                    <p>Sisa Stok: <strong>{{ $product->stock }}</strong></p>
                    <p>{{ $product->description }}</p>
                    <hr>

                    <h5>Form Pemesanan</h5>
                    <form action="{{ route('order.store', $product->id) }}" method="POST">
                        @csrf
                        <div class="mb-2">
                            <label class="form-label small">Nama Lengkap Pembeli</label>
                            <input type="text" name="buyer_name" class="form-control" placeholder="Nama Anda" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small">Nomor HP / WhatsApp</label>
                            <input type="text" name="buyer_phone" class="form-control" placeholder="081234567890" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small">Jumlah Beli</label>
                            <input type="number" name="qty" min="1" max="{{ $product->stock }}" class="form-control" value="1" required>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Beli Sekarang</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>