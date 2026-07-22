<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Kategori</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-4 bg-light">
    <div class="container">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary mb-3">&laquo; Kembali ke Dashboard</a>
        
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <!-- Form Tambah Kategori -->
        <div class="card p-3 mb-4 shadow-sm">
            <h5>Tambah Kategori Baru</h5>
            <form action="{{ route('categories.store') }}" method="POST" class="row g-2">
                @csrf
                <div class="col-md-9">
                    <input type="text" name="name" class="form-control" placeholder="Nama Kategori Baru" required>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-success w-100">Simpan Kategori</button>
                </div>
            </form>
        </div>

        <!-- Tabel Daftar Kategori -->
        <div class="card p-3 shadow-sm">
            <h5 class="mb-3">Daftar Kategori</h5>
            <table class="table table-bordered mb-0">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Nama Kategori</th>
                        <th width="160">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $key => $cat)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $cat->name }}</td>
                            <td>
                                <!-- Tombol Edit -->
                                <a href="{{ route('categories.edit', $cat->id) }}" class="btn btn-warning btn-sm me-1">Edit</a>

                                <!-- Tombol Hapus -->
                                <form action="{{ route('categories.destroy', $cat->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted">Belum ada kategori.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>