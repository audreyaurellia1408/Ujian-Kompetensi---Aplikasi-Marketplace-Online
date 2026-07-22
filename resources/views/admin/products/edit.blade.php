<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-4 bg-light">
    <div class="container" style="max-width: 600px;">
        <a href="{{ route('products.index') }}" class="btn btn-secondary mb-3">&laquo; Kembali</a>
        <div class="card p-4 shadow-sm">
            <h4>Edit Produk / Penambahan Stok Manual</h4>
            <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="mb-2">
                    <label class="form-label">Kategori</label>
                    <select name="category_id" class="form-select" required>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="name" value="{{ $product->name }}" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" class="form-control" required>{{ $product->description }}</textarea>
                </div>
                <div class="mb-2">
                    <label class="form-label">Harga (Rp)</label>
                    <input type="number" name="price" value="{{ $product->price }}" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Stok Produk (Ubah nilai ini untuk tambah stok)</label>
                    <input type="number" name="stock" value="{{ $product->stock }}" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Foto Produk (Kosongkan jika tidak diubah)</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
                <button type="submit" class="btn btn-warning w-100">Update Produk</button>
            </form>
        </div>
    </div>
</body>
</html>