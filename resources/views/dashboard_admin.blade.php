<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f2f2f2;">

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-primary px-4">
    <span class="navbar-brand fw-bold">
        Sistem Informasi Anggota HMIT
    </span>

    <div>
        <a href="/" class="btn btn-outline-light btn-sm me-2">
            Home
        </a>

        <a href="/logout-admin" class="btn btn-light btn-sm">
            Logout
        </a>
    </div>
</nav>

<div class="container mt-4">

    <div class="alert alert-success">
        Berhasil login sebagai Admin
    </div>

    <!-- TOMBOL TAMBAH -->
    <a href="/tambah" class="btn btn-primary mb-3">
        + Tambah Anggota
    </a>

    <!-- NOTIF -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow">
        <div class="card-header">
            Daftar Anggota HMIT
        </div>

        <div class="card-body">

            <table class="table table-bordered text-center">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>NIM</th>
                    <th>Angkatan</th>
                    <th>No WA</th>
                    <th>Aksi</th>
                </tr>

                @foreach($anggota as $i => $a)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $a['nama'] }}</td>
                    <td>{{ $a['nim'] }}</td>
                    <td>{{ $a['angkatan'] }}</td>
                    <td>{{ $a['wa'] }}</td>
                    <td>
                        <a href="/edit/{{ $i }}" class="btn btn-warning btn-sm">Edit</a>
                        <a href="/hapus/{{ $i }}" 
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Yakin mau hapus?')">
                        Hapus
                    </a>
                    </td>
                </tr>
                @endforeach

            </table>

        </div>
    </div>

</div>

</body>
</html>