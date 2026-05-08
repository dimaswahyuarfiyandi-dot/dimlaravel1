<!DOCTYPE html>
<html>
<head>
    <title>Edit Anggota</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5" style="max-width:400px;">
    <div class="card p-4 shadow">

        <h4 class="text-center mb-3">Edit Anggota</h4>

        <form method="POST" action="/update/{{ $id }}">
            @csrf

            <input type="text" name="nama" value="{{ $data['nama'] }}" class="form-control mb-3">
            <input type="text" name="nim" value="{{ $data['nim'] }}" class="form-control mb-3">
            <input type="text" name="angkatan" value="{{ $data['angkatan'] }}" class="form-control mb-3">
            <input type="text" name="wa" value="{{ $data['wa'] }}" class="form-control mb-3">

            <button class="btn btn-warning w-100">Update</button>
        </form>

    </div>
</div>

</body>
</html>