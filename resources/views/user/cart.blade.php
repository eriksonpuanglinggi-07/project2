<!DOCTYPE html>
<html>
<head>
    <title>Keranjang - Tokoh Elektronik Erick</title>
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
        <a href="/cart" class="text-dark text-decoration-none"><i class="bi bi-cart3"></i></a>
        <a href="/riwayat" class="text-dark text-decoration-none">Pesanan</a>
        <form action="/logout" method="POST" class="d-inline m-0">
            @csrf
            <button class="btn btn-sm btn-outline-danger">Logout</button>
        </form>
    </div>
</nav>

<div class="container mt-4">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <h2 class="mb-4">Keranjang Belanja</h2>

    @if($carts->isEmpty())
        <p class="text-muted">Keranjang kosong. <a href="/produk">Belanja sekarang</a></p>
    @else
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($carts as $c)
                @if($c->product)
                @php
                    $gbr = $c->product->gambar
                        ? (str_starts_with($c->product->gambar, 'http') ? $c->product->gambar : asset('storage/'.$c->product->gambar))
                        : 'https://via.placeholder.com/60';
                @endphp
                <tr>
                    <td class="d-flex align-items-center gap-2">
                        <img src="{{ $gbr }}" width="50" style="border-radius:8px;object-fit:cover;height:50px;">
                        {{ $c->product->nama }}
                    </td>
                    <td>Rp {{ number_format($c->product->harga, 0, ',', '.') }}</td>
                    <td style="width:120px;">
                        <form action="/cart/qty/{{ $c->id }}" method="POST" class="d-flex gap-1">
                            @csrf
                            <input type="number" name="qty" value="{{ $c->qty }}" min="1"
                                   max="{{ $c->product->stok + $c->qty }}" class="form-control form-control-sm">
                            <button class="btn btn-sm btn-outline-secondary">↻</button>
                        </form>
                    </td>
                    <td>Rp {{ number_format($c->product->harga * $c->qty, 0, ',', '.') }}</td>
                    <td>
                        <form action="/cart/{{ $c->id }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endif
                @endforeach
            </tbody>
        </table>

        <div class="d-flex justify-content-between align-items-center mt-4">
            <h4>Total: <span class="text-danger fw-bold">Rp {{ number_format($total, 0, ',', '.') }}</span></h4>
            <a href="/checkout" class="btn btn-success btn-lg">Checkout</a>
        </div>
    @endif
</div>

</body>
</html>