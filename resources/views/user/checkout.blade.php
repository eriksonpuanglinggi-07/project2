<!DOCTYPE html>
<html>
<head>
    <title>Checkout - Tokoh Elektronik Erick</title>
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

<div class="container mt-4" style="max-width:700px;">
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <h2 class="mb-4">Detail Pembelian</h2>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="card-title mb-3">Ringkasan Pesanan</h5>
            <table class="table table-sm mb-0">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Qty</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($carts as $c)
                    @if($c->product)
                    <tr>
                        <td>{{ $c->product->nama }}</td>
                        <td>Rp {{ number_format($c->product->harga, 0, ',', '.') }}</td>
                        <td>{{ $c->qty }}</td>
                        <td class="text-end">Rp {{ number_format($c->product->harga * $c->qty, 0, ',', '.') }}</td>
                    </tr>
                    @endif
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" class="text-end">Total</th>
                        <th class="text-end text-danger">Rp {{ number_format($total, 0, ',', '.') }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title mb-3">Alamat Pengiriman</h5>
            <form action="/checkout" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Alamat Lengkap</label>
                    <textarea name="alamat" class="form-control" rows="3" required>{{ old('alamat') }}</textarea>
                </div>
                <button type="submit" class="btn btn-success w-100 btn-lg">Konfirmasi Pesanan</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>