<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><title>Kelola Buku</title></head>
<body style="font-family:Arial;padding:40px">
    <h1>Halaman Kelola Buku</h1>
    <p>Halo Pustakawan {{ Auth::user()->name }}! Di sini kamu dapat mengelola koleksi buku.</p>
    <a href="{{ url('/perpus/dashboard') }}">&laquo; Kembali ke Dashboard</a>
</body></html>
