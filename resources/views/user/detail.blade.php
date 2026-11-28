<!DOCTYPE html>
<html>
<head>
    <title>{{ $product->nama }} - Tokoh Elektronik Erick</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm px-4 py-3">
    <a class="navbar-brand fw-bold text-danger d-flex align-items-center gap-2" href="/">
        <i class="bi bi-cpu-fill"></i> Tokoh Elektronik Erick
    </a>
    <div class="d-flex align-items-center gap-3 ms-auto">
        <a href="/produk" class="text-dark text-decoration-none">Produk</a>
        @auth
            <a href="/cart" class="text-dark text-decoration-none"><i class="bi bi-cart3"></i></a>
            <a href="/riwayat" class="text-dark text-decoration-none">Pesanan</a>
            <form action="/logout" method="POST" class="d-inline m-0">
                @csrf
                <button class="btn btn-sm btn-outline-danger">Logout</button>
            </form>
        @else
            <a href="/login" class="text-dark text-decoration-none">Log in</a>
            <a href="/register" class="btn btn-danger btn-sm">Register</a>
        @endauth
    </div>
</nav>

<div class="container mt-4">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @php
        $gambarUrl = $product->gambar
            ? (str_starts_with($product->gambar, 'http') ? $product->gambar : asset('storage/'.$product->gambar))
            : 'https://via.placeholder.com/400x300?text=No+Image';
    @endphp

    <a href="/produk" class="btn btn-outline-dark btn-sm mb-3">&larr; Kembali ke Produk</a>

    <div class="row">
        <div class="col-md-5">
            <img src="{{ $gambarUrl }}" class="img-fluid rounded shadow-sm" style="width:100%; height:350px; object-fit:cover;">
        </div>
        <div class="col-md-7">
            <h3 class="fw-bold">{{ $product->nama }}</h3>
            <p class="text-muted mb-1">Kategori: {{ $product->kategori ?? '-' }}</p>
            <h4 class="text-danger fw-bold mb-3">Rp {{ number_format($product->harga, 0, ',', '.') }}</h4>

            <p class="mb-1"><strong>Stok:</strong> {{ $product->stok }}</p>

            <hr>

            <h6 class="fw-bold">Deskripsi Produk</h6>
            <p class="text-muted">{{ $product->deskripsi ?? 'Tidak ada deskripsi.' }}</p>

            <hr>

            @auth
                @if($product->stok > 0)
                    <form action="/cart/add" method="POST" class="d-flex gap-2 align-items-center">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                        <label for="quantity" class="me-2 mb-0">Jumlah:</label>
                        <input type="number" name="quantity" id="quantity" value="1" min="1" max="{{ $product->stok }}"
                               class="form-control" style="width:100px;">

                        <button class="btn btn-success px-4">Pesan Sekarang</button>
                    </form>
                @else
                    <button class="btn btn-secondary" disabled>Stok Habis</button>
                @endif
            @else
                <a href="/login" class="btn btn-success px-4">Login untuk Memesan</a>
            @endauth
        </div>
    </div>
</div>

<footer class="bg-dark text-white text-center py-4 mt-4">
    <p class="mb-0">&copy; 2026 Tokoh Elektronik Erick. All rights reserved.</p>
</footer>

</body>
</html>