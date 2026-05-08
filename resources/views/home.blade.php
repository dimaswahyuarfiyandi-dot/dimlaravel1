<!DOCTYPE html>
<html>
<head>
    <title>Sistem Informasi HMIT</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background-color: #f2f2f2;">

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-primary px-4">
    <span class="navbar-brand fw-bold">
        SISTEM INFORMASI HMIT
    </span>

    <div>
        <button class="btn btn-link text-white" onclick="showForm('mahasiswa')">
            Login Mahasiswa
        </button>
        <button class="btn btn-link text-white" onclick="showForm('admin')">
            Login Admin
        </button>
    </div>
</nav>

<!-- KONTEN -->
<div class="d-flex justify-content-center align-items-center" style="height: 90vh;">

    <!-- LOGIN MAHASISWA -->
    <div id="mahasiswa" class="card shadow p-3" style="width: 350px; display: none;">
        <div class="card-header bg-success text-white text-center mb-3">
            Login Mahasiswa
        </div>

        <form method="POST" action="/login-mahasiswa">
            @csrf

            <input type="text" name="nim" class="form-control mb-3" placeholder="NIM">
            <input type="password" name="password" class="form-control mb-3" placeholder="Password">

            <button class="btn btn-success w-100">Login</button>
        </form>
    </div>

    <!-- LOGIN ADMIN -->
    <div id="admin" class="card shadow p-3" style="width: 350px; display: none;">
        <div class="card-header bg-primary text-white text-center mb-3">
            Login Admin
        </div>

        <form method="POST" action="/login-admin">
            @csrf

            <input type="text" name="username" class="form-control mb-3" placeholder="Username">
            <input type="password" name="password" class="form-control mb-3" placeholder="Password">

            <button class="btn btn-primary w-100">Login</button>
        </form>
    </div>

</div>

<!-- SCRIPT -->
<script>
function showForm(type) {
    document.getElementById('mahasiswa').style.display = 'none';
    document.getElementById('admin').style.display = 'none';

    document.getElementById(type).style.display = 'block';
}
</script>

</body>
</html>