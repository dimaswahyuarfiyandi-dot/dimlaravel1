<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f2f2f2;">

<!-- NAVBAR (SAMA SEPERTI ADMIN) -->
<nav class="navbar navbar-dark bg-primary px-4">
    <span class="navbar-brand fw-bold">
        Sistem Informasi Anggota HMIT
    </span>

    <div>
        <a href="/" class="btn btn-outline-light btn-sm me-2">
            Home
        </a>

        <a href="/logout-mahasiswa" class="btn btn-light btn-sm">
            Logout
        </a>
    </div>
</nav>

<div class="container mt-4">

    <div class="alert alert-success">
        Berhasil login sebagai Mahasiswa
    </div>

    <div class="card shadow">
        <div class="card-header">
            Dashboard Mahasiswa
        </div>

        <div class="card-body text-center">

            <h4>Selamat datang, {{ $nama }}!</h4>
            <p class="text-muted">Login menggunakan teknik Cookie</p>

            <hr>

            <p><b>NIM:</b> {{ $nim }}</p>
            <p><b>Angkatan:</b> 2024</p>
            <p><b>Alamat:</b> Jl. Raya No. 400</p>
            <p><b>WhatsApp:</b> 08123456789</p>

        </div>
    </div>

</div>

</body>
</html>