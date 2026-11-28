<!DOCTYPE html>
<html>
<head>
    <title>Admin - Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark px-4">
    <a class="navbar-brand fw-bold" href="/admin/dashboard">Admin Panel</a>
    <div>
        <a href="/admin/orders" class="btn btn-outline-light btn-sm me-2">Pesanan</a>
        <form action="/logout" method="POST" class="d-inline">
            @csrf
            <button class="btn btn-danger btn-sm">Logout</button>
        </form>
    </div>
</nav>

<div class="container mt-4">
    <div class="d-flex justify-content-between mb-3">
        <h2>Manajemen Produk</h2>
        <a href="/admin/produk/tambah" class="btn btn-success">+ Tambah Produk</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Gambar</th>
                <th>Nama</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Kategori</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $p)
            @php
                $gbr = $p->gambar
                    ? (str_starts_with($p->gambar, 'http') ? $p->gambar : asset('storage/'.$p->gambar))
                    : 'https://via.placeholder.com/60';
            @endphp
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td><img src="{{ $gbr }}" width="60" style="border-radius:8px"></td>
                <td>{{ $p->nama }}</td>
                <td>Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                <td>{{ $p->stok }}</td>
                <td>{{ $p->kategori ?? '-' }}</td>
                <td>
                    <a href="/admin/produk/edit/{{ $p->id }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="/admin/produk/{{ $p->id }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Hapus produk ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
</body>
</html>