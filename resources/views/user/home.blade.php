<!DOCTYPE html>
<html>
<head>
    <title>Tokoh Elektronik Erick</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; }
        .hero {
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
                        url('https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=1600&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 120px 20px;
            text-align: center;
        }
        .hero h1 span { color: #ff4d4d; }
        .produk-scroll {
            display: flex;
            overflow-x: auto;
            gap: 16px;
            padding-bottom: 10px;
        }
        .produk-scroll .card {
            flex: 0 0 220px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm px-4 py-3">
    <a class="navbar-brand fw-bold text-danger d-flex align-items-center gap-2" href="/">
        <i class="bi bi-cpu-fill"></i> Tokoh Elektronik Erick
    </a>
    <div class="d-flex align-items-center gap-3 ms-auto">
        <a href="/produk" class="text-dark text-decoration-none">Produk</a>
        <a href="/produk" class="text-dark text-decoration-none">Kategori</a>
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

<div class="hero">
    <h1 class="fw-bold display-4">Selamat Datang di <span>Tokoh Elektronik Erick</span></h1>
    <p class="lead">Temukan produk elektronik terbaik kami dengan kualitas terjamin.</p>
    <a href="/produk" class="btn btn-success btn-lg mt-3 px-4">Jelajahi Produk</a>
</div>

<div class="container py-5">
    <h3 class="text-center fw-bold mb-4" style="color:#0d3b3b">Produk Pilihan Kami</h3>

    <div class="produk-scroll">
        @php
            $produkPilihan = \App\Models\Product::latest()->take(4)->get();
        @endphp

        @foreach($produkPilihan as $p)
        @php
            $gambarUrl = $p->gambar
                ? (str_starts_with($p->gambar, 'http') ? $p->gambar : asset('storage/'.$p->gambar))
                : 'https://via.placeholder.com/400x150?text=No+Image';
        @endphp
        <div class="card shadow-sm">
            <img src="{{ $gambarUrl }}" class="card-img-top" style="height:150px;object-fit:cover">
            <div class="card-body">
                <h6 class="card-title mb-1">{{ $p->nama }}</h6>
                <p class="text-danger fw-bold mb-0">Rp {{ number_format($p->harga, 0, ',', '.') }}</p>
                <a href="/produk/{{ $p->id }}" class="btn btn-sm btn-outline-danger mt-2 w-100">Lihat Detail</a>
            </div>
        </div>
        @endforeach
    </div>

    <div class="text-center mt-4">
        <a href="/produk" class="btn btn-outline-danger">Lihat Semua Produk →</a>
    </div>
</div>

<footer class="bg-dark text-white text-center py-4 mt-4">
    <p class="mb-0">&copy; 2026 Tokoh Elektronik Erick. Mari Belanja .</p>
</footer>

</body>
</html>