<!DOCTYPE html>
<html>
<head>
    <title>Warehouse Items</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #f4f6f9; }
        .header-title {
            font-weight: 700;
            color: #0d6efd;
        }
        .card-custom {
            border-radius: 12px;
            border: none;
        }
    </style>
</head>
<body>

<div class="container py-5">

    <div class="d-flex justify-content-between mb-4">
        <h2 class="header-title">📦 Warehouse Inventory</h2>
        <a href="{{ route('items.create') }}" class="btn btn-primary">+ Tambah Item</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card card-custom shadow-sm">
        <div class="card-body">

            <table class="table table-bordered table-hover align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Nama Item</th>
                        <th>SKU</th>
                        <th>Stok</th>
                        <th>Lokasi</th>
                        <th width="180">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->name }}</td>
                            <td class="fw-bold">{{ $item->sku }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>{{ $item->location ?? '-' }}</td>

                            <td>
                                <a href="{{ route('items.show', $item->id) }}" class="btn btn-info btn-sm">Detail</a>
                                <a href="{{ route('items.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>

                                <form method="POST" action="{{ route('items.destroy', $item->id) }}"
                                      class="d-inline"
                                      onsubmit="return confirm('Hapus item?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm">Del</button>
                                </form>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada item gudang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

</div>
</body>
</html>
