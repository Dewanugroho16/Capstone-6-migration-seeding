<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'Toko' ?></title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icon -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            display: flex;
        }
        .sidebar {
            width: 250px;
            height: 100vh;
            background: #f8f9fa;
            padding: 20px;
        }
        .content {
            flex: 1;
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h4>Toko</h4>
    <hr>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a href="/dashboard" class="nav-link">🏠 Home</a>
        </li>
        <li class="nav-item">
            <a href="#" class="nav-link">🛒 Keranjang</a>
        </li>
        <li class="nav-item">
            <a href="#" class="nav-link">📦 Produk</a>
        </li>
        <li class="nav-item">
            <a href="/profile" class="nav-link">👤 Profile</a>
        </li>
    </ul>
</div>

<!-- CONTENT -->
<div class="content">

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary px-3">
        <span class="navbar-brand">Dashboard</span>

        <div class="ms-auto text-white">
            🔔 4 &nbsp;&nbsp;
            💬 3 &nbsp;&nbsp;
            👤 <?= session()->get('username'); ?>
            <a href="/logout" class="btn btn-danger btn-sm ms-2">Logout</a>
        </div>
    </nav>

    <div class="container mt-3">
        <?= $this->renderSection('content'); ?>
    </div>

</div>

</body>
</html>