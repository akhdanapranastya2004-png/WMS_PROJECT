<!DOCTYPE html>
<html>
<head>
    <title>Detail Item Gudang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #f4f6f9; }
    </style>
</head>
<body>

<div class="container py-5">

    <div class="card shadow-sm" style="border-radius: 12px;">
        <div class="card-header bg-info text-white">
            <h4 class="m-0">Detail Item Gudang</h4>
        </div>

        <div class="card-body">

            <p><strong>Nama Item:</strong> {{ $item->name }}</p>
            <p><strong>SKU:</strong> {{ $item->sku }}</p>
            <p><strong>Stok:</strong> {{ $item->quantity }}</p>
            <p><strong>Lokasi:</strong> {{ $item->location }}</p>
            <p><strong>Deskripsi:</strong><br>{{ $item->description }}</p>

            <a href="{{ route('items.index') }}" class="btn btn-secondary mt-3">Kembali</a>
        </div>
    </div>

</div>

</body>
</html>
