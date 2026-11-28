<!DOCTYPE html>
<html>
<head>
    <title>Admin - Tokoh Elektronik Erick</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark px-4">
    <a class="navbar-brand fw-bold" href="/admin/dashboard">Admin Panel</a>
    <div>
        <a href="/admin/produk" class="btn btn-outline-light btn-sm me-2">Produk</a>
        <a href="/admin/orders" class="btn btn-outline-light btn-sm me-2">Pesanan</a>
        <form action="/logout" method="POST" class="d-inline">
            @csrf
            <button class="btn btn-danger btn-sm">Logout</button>
        </form>
    </div>
</nav>
<div class="container mt-4">
    <h2>Selamat datang, Admin!</h2>
    <div class="row mt-3">
        <div class="col-md-4 mb-3">
            <div class="card text-white bg-danger p-3 shadow">
                <h5>Kelola Produk</h5>
                <a href="/admin/produk" class="btn btn-light btn-sm mt-2">Buka</a>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card text-white bg-dark p-3 shadow">
                <h5>Kelola Pesanan</h5>
                <a href="/admin/orders" class="btn btn-light btn-sm mt-2">Buka</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>