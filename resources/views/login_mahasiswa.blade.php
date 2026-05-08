<!DOCTYPE html>
<html>
<head>
    <title>Login Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f2f2f2;">

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-primary px-4">
    <span class="navbar-brand fw-bold">
        Login Mahasiswa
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

<div class="d-flex justify-content-center align-items-center" style="height:90vh;">
    
    <div class="card shadow" style="width:350px;">
        
        <div class="card-header bg-success text-white text-center">
            Login Mahasiswa
        </div>

        <div class="card-body">

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="/login-mahasiswa">
                @csrf

                <input type="text" name="nim" class="form-control mb-3" placeholder="NIM">

                <input type="password" name="password" class="form-control mb-3" placeholder="Password">

                <button class="btn btn-success w-100">
                    Login
                </button>
            </form>

        </div>
    </div>

</div>

</body>
</html>