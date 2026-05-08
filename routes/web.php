<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| HALAMAN AWAL
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('home');
});


/*
|--------------------------------------------------------------------------
| LOGIN MAHASISWA (COOKIE)
|--------------------------------------------------------------------------
*/
Route::get('/login-mahasiswa', function () {
    return view('login_mahasiswa');
});

Route::post('/login-mahasiswa', function (Request $request) {

    if ($request->nim === "123456789" && $request->password === "123") {

        return response()
            ->redirectTo('/dashboard-mahasiswa')
            ->cookie('nim', $request->nim, 60);
    }

    return back()->with('error', 'Username atau password salah');
});

Route::get('/dashboard-mahasiswa', function (Request $request) {

    if (!$request->cookie('nim')) {
        return redirect('/login-mahasiswa');
    }

    return view('dashboard_mahasiswa', [
        'nim' => $request->cookie('nim'),
        'nama' => 'Dimas Wahyu Arfiyandi' // ← INI WAJIB
    ]);
});

Route::get('/logout-mahasiswa', function () {
    return redirect('/')->cookie('nim', null, -1);
});


/*
|--------------------------------------------------------------------------
| LOGIN ADMIN (SESSION)
|--------------------------------------------------------------------------
*/
Route::get('/login-admin', function () {
    return view('login_admin');
});

Route::post('/login-admin', function (Request $request) {

    if ($request->username === "admin" && $request->password === "admin") {

        session(['admin' => 'admin']);
        return redirect('/dashboard-admin');
    }

    return back()->with('error', 'Username atau password salah');
});

Route::get('/logout-admin', function () {
    session()->forget('admin');
    return redirect('/');
});


/*
|--------------------------------------------------------------------------
| DASHBOARD ADMIN
|--------------------------------------------------------------------------
*/
Route::get('/dashboard-admin', function () {

    if (!session('admin')) {
        return redirect('/login-admin');
    }

    // INIT DATA SEKALI
    if (!session()->has('anggota')) {
        session([
            'anggota' => [
                [
                    'nama' => 'Dimas Wahyu Arfiyandi',
                    'nim' => '123456789',
                    'angkatan' => '2024',
                    'wa' => '08123456789'
                ]
            ]
        ]);
    }

    $anggota = session('anggota');

    return view('dashboard_admin', compact('anggota'));
});


/*
|--------------------------------------------------------------------------
| TAMBAH ANGGOTA
|--------------------------------------------------------------------------
*/
Route::get('/tambah', function () {
    if (!session('admin')) return redirect('/login-admin');
    return view('tambah_anggota');
});

Route::post('/tambah', function (Request $request) {

    if (!session('admin')) return redirect('/login-admin');

    $anggota = session('anggota', []);

    $anggota[] = [
        'nama' => $request->nama,
        'nim' => $request->nim,
        'angkatan' => $request->angkatan,
        'wa' => $request->wa,
    ];

    session(['anggota' => $anggota]);

    return redirect('/dashboard-admin')->with('success', 'Data berhasil ditambah!');
});


/*
|--------------------------------------------------------------------------
| EDIT ANGGOTA
|--------------------------------------------------------------------------
*/
Route::get('/edit/{id}', function ($id) {

    if (!session('admin')) return redirect('/login-admin');

    $anggota = session('anggota', []);

    if (!isset($anggota[$id])) {
        return redirect('/dashboard-admin');
    }

    $data = $anggota[$id];

    return view('edit_anggota', compact('data', 'id'));
});

Route::post('/update/{id}', function (Request $request, $id) {

    if (!session('admin')) return redirect('/login-admin');

    $anggota = session('anggota', []);

    $anggota[$id] = [
        'nama' => $request->nama,
        'nim' => $request->nim,
        'angkatan' => $request->angkatan,
        'wa' => $request->wa,
    ];

    session(['anggota' => $anggota]);

    return redirect('/dashboard-admin')->with('success', 'Data berhasil diupdate!');
});


/*
|--------------------------------------------------------------------------
| HAPUS ANGGOTA
|--------------------------------------------------------------------------
*/
Route::get('/hapus/{id}', function ($id) {

    if (!session('admin')) return redirect('/login-admin');

    $anggota = session('anggota', []);

    if (!isset($anggota[$id])) {
        return redirect('/dashboard-admin');
    }

    unset($anggota[$id]);
    $anggota = array_values($anggota);

    session(['anggota' => $anggota]);

    return redirect('/dashboard-admin')->with('success', 'Data berhasil dihapus!');
});