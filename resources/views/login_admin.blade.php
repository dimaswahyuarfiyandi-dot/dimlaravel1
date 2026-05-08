<!DOCTYPE html>
<html>
<head>
    <title>Login Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-primary px-4">
    <span class="navbar-brand fw-bold">
        Login Admin
    </span>

    <div>
    <a href="/login-mahasiswa" class="btn btn-outline-light btn-sm me-2">
        Login Mahasiswa
    </a>

    <a href="/login-admin" class="btn btn-light btn-sm">
        Login Admin
    </a>
</div>
</nav>

<div class="container mt-5" style="max-width:400px;">
    <div class="card p-4 shadow">

        <h4 class="text-center mb-3">Login Admin</h4>

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="/login-admin">
            @csrf

            <input type="text" name="username" class="form-control mb-3" placeholder="Username">
            <input type="password" name="password" class="form-control mb-3" placeholder="Password">

            <button class="btn btn-primary w-100">Login</button>
        </form>

    </div>
</div>

</body>
</html>