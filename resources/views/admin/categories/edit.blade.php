<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Kategori</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-4 bg-light">
    <div class="container" style="max-width: 500px;">
        <a href="{{ route('categories.index') }}" class="btn btn-secondary mb-3">&laquo; Kembali</a>

        <div class="card p-4 shadow-sm">
            <h4 class="mb-3">Edit Nama Kategori</h4>
            <form action="{{ route('categories.update', $category->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Nama Kategori</label>
                    <input type="text" name="name" value="{{ $category->name }}" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-warning w-100">Update Kategori</button>
            </form>
        </div>
    </div>
</body>
</html>