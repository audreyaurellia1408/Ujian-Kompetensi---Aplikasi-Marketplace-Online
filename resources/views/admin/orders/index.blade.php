<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Pesanan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-4 bg-light">
    <div class="container">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary mb-3">&laquo; Kembali ke Dashboard</a>

        <div class="card p-3 shadow-sm">
            <h4>Daftar Pesanan Masuk</h4>
            <table class="table table-striped table-bordered mt-2">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Pembeli</th>
                        <th>No HP</th>
                        <th>Produk Dipesan</th>
                        <th>Jumlah</th>
                        <th>Total Harga</th>
                        <th>Tanggal Pesan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $key => $o)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $o->buyer_name }}</td>
                            <td>{{ $o->buyer_phone }}</td>
                            <td>{{ $o->product->name ?? 'Produk Dihapus' }}</td>
                            <td>{{ $o->qty }}</td>
                            <td>Rp {{ number_format($o->total_price) }}</td>
                            <td>{{ $o->created_at->format('d-m-Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">Belum ada pesanan masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>