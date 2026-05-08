<!DOCTYPE html>
<html>
<head>
    <title>Tambah Anggota</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5" style="max-width:500px;">
    <div class="card p-4 shadow">

        <h4 class="mb-3 text-center">Tambah Anggota</h4>

        <form method="POST" action="/tambah">
            @csrf

            <input type="text" name="nama" class="form-control mb-2" placeholder="Nama">
            <input type="text" name="nim" class="form-control mb-2" placeholder="NIM">
            <input type="text" name="angkatan" class="form-control mb-2" placeholder="Angkatan">
            <input type="text" name="wa" class="form-control mb-2" placeholder="No WhatsApp">

            <button class="btn btn-success w-100">Simpan</button>
        </form>

    </div>
</div>

</body>
</html>