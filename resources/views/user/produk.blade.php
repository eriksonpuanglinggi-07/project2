<!DOCTYPE html>
<html>
<head>
    <title>Daftar Produk - Tokoh Elektronik Erick</title>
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

    <h2 class="mb-3 text-center">Produk Pilihan Kami</h2>

    {{-- Filter Kategori --}}
    @php
        $productsCollection = collect($products);
        $kategoriList = $productsCollection->pluck('kategori')->unique()->filter();
        $activeKategori = request('kategori');
    @endphp
    <div class="d-flex justify-content-center flex-wrap gap-2 mb-4">
        <a href="/produk" class="btn btn-sm {{ !$activeKategori ? 'btn-dark' : 'btn-outline-dark' }}">Semua</a>
        @foreach($kategoriList as $kat)
            <a href="/produk?kategori={{ urlencode($kat) }}"
               class="btn btn-sm {{ $activeKategori == $kat ? 'btn-dark' : 'btn-outline-dark' }}">
                {{ $kat }}
            </a>
        @endforeach
    </div>

    <div class="row">
        @php
            $filtered = $activeKategori
                ? $productsCollection->where('kategori', $activeKategori)
                : $productsCollection;
        @endphp

        @forelse($filtered as $p)
        @php
            $gambarUrl = $p->gambar
                ? (str_starts_with($p->gambar, 'http') ? $p->gambar : asset('storage/'.$p->gambar))
                : 'https://via.placeholder.com/300x200?text=No+Image';
        @endphp
        <div class="col-md-3 mb-4">
            <div class="card h-100 shadow-sm">
                <img src="{{ $gambarUrl }}" class="card-img-top" style="height:200px;object-fit:cover">
                <div class="card-body">
                    <h6 class="card-title">{{ $p->nama }}</h6>
                    <p class="text-muted small mb-1">Kategori: {{ $p->kategori ?? '-' }}</p>
                    <p class="text-danger fw-bold mb-1">Rp {{ number_format($p->harga, 0, ',', '.') }}</p>
                    <p class="text-muted small">Stok: {{ $p->stok }}</p>
                </div>
                <div class="card-footer bg-white border-0 d-flex gap-2">
                    <a href="/produk/{{ $p->id }}" class="btn btn-danger btn-sm flex-fill">Lihat Detail</a>

                    @auth
                        @if($p->stok > 0)
                            <form action="/cart/add" method="POST" class="flex-fill m-0">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $p->id }}">
                                <button class="btn btn-success btn-sm w-100">Pesan Sekarang</button>
                            </form>
                        @else
                            <button class="btn btn-secondary btn-sm flex-fill" disabled>Stok Habis</button>
                        @endif
                    @else
                        <a href="/login" class="btn btn-success btn-sm flex-fill">Pesan Sekarang</a>
                    @endauth
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center text-muted">Belum ada produk pada kategori ini.</div>
        @endforelse
    </div>
</div>

<footer class="bg-dark text-white text-center py-4 mt-4">
    <p class="mb-0">&copy; 2026 Tokoh Elektronik Erick. All rights reserved.</p>
</footer>

</body>
</html>