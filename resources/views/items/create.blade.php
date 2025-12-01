<!DOCTYPE html>
<html>
<head>
    <title>Tambah Item Gudang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #f4f6f9; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="card shadow-sm" style="border-radius: 12px;">
        <div class="card-header bg-primary text-white">
            <h4 class="m-0">Tambah Item Gudang</h4>
        </div>

        <div class="card-body">

            <form method="POST" action="{{ route('items.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Item</label>
                    <input type="text" class="form-control" name="name" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">SKU</label>
                    <input type="text" class="form-control" name="sku" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Stok</label>
                    <input type="number" class="form-control" name="quantity" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Lokasi (Rak/Lantai)</label>
                    <input type="text" class="form-control" name="location">
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea class="form-control" rows="4" name="description"></textarea>
                </div>

                <a href="{{ route('items.index') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-success">Simpan</button>
            </form>

        </div>
    </div>
</div>

</body>
</html>
