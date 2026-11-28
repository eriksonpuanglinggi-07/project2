<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Pesanan - Tokoh Elektronik Erick</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-danger px-4">
    <a class="navbar-brand fw-bold" href="/">Tokoh Elektronik Erick</a>
    <div>
        <a href="/produk" class="btn btn-outline-light btn-sm me-2">← Belanja Lagi</a>
        <a href="/cart" class="btn btn-warning btn-sm">🛒 Keranjang</a>
    </div>
</nav>

<div class="container mt-4">
    <h2 class="mb-4">📦 Riwayat Pesanan</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @forelse($orders as $order)
    <div class="card mb-3 shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <strong>Order #{{ $order->id }}</strong>
                <span class="text-muted ms-2 small">{{ $order->created_at->format('d M Y, H:i') }} WIB</span>
            </div>
            <span class="badge fs-6
                @if($order->status == 'pending') bg-warning text-dark
                @elseif($order->status == 'proses') bg-info
                @elseif($order->status == 'kirim') bg-primary
                @elseif($order->status == 'selesai') bg-success
                @else bg-secondary @endif">
                {{ strtoupper($order->status) }}
            </span>
        </div>
        <div class="card-body">
            <p class="mb-2"><strong>Alamat:</strong> {{ $order->alamat }}</p>
            <table class="table table-sm table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>Produk</th>
                        <th>Qty</th>
                        <th>Harga</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->product->nama ?? 'Produk dihapus' }}</td>
                        <td>{{ $item->qty }}</td>
                        <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($item->harga * $item->qty, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="text-end">
                <strong>Total: Rp {{ number_format($order->total_harga, 0, ',', '.') }}</strong>
            </div>
        </div>
    </div>
    @empty
        <div class="alert alert-warning">
            Belum ada pesanan. <a href="/produk">Belanja sekarang</a>
        </div>
    @endforelse
</div>
</body>
</html>