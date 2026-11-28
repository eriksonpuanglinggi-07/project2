<!DOCTYPE html>
<html>
<head>
    <title>Admin - Pesanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark px-4">
    <a class="navbar-brand fw-bold" href="/admin/dashboard">Admin Panel</a>
    <div>
        <a href="/admin/produk" class="btn btn-outline-light btn-sm me-2">Produk</a>
        <form action="/logout" method="POST" class="d-inline">
            @csrf
            <button class="btn btn-danger btn-sm">Logout</button>
        </form>
    </div>
</nav>

<div class="container mt-4">
    <h2 class="mb-4">📋 Manajemen Pesanan</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @forelse($orders as $order)
    <div class="card mb-3 shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <strong>Order #{{ $order->id }}</strong>
                <span class="text-muted ms-2 small">{{ $order->created_at->format('d M Y, H:i') }} WIB</span>
                <span class="ms-2 text-muted small">| User ID: {{ $order->user_id }}</span>
            </div>
            <form action="/admin/orders/{{ $order->id }}/status" method="POST" class="d-flex gap-2">
                @csrf
                <select name="status" class="form-select form-select-sm" style="width:150px">
                    <option value="pending" {{ $order->status=='pending' ? 'selected' : '' }}>Pending</option>
                    <option value="proses" {{ $order->status=='proses' ? 'selected' : '' }}>Diproses</option>
                    <option value="kirim" {{ $order->status=='kirim' ? 'selected' : '' }}>Dikirim</option>
                    <option value="selesai" {{ $order->status=='selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="batal" {{ $order->status=='batal' ? 'selected' : '' }}>Batal</option>
                </select>
                <button class="btn btn-sm btn-primary">Update</button>
            </form>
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
        <div class="alert alert-info">Belum ada pesanan masuk.</div>
    @endforelse
</div>
</body>
</html>