<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Layanan</title>
</head>
<body style="font-family: sans-serif; padding: 20px;">
    <nav style="background: #27ae60; padding: 12px; border-radius: 5px; margin-bottom: 20px;">
        <a href="{{ url('/klinik') }}" style="color: white; margin-right: 15px; text-decoration: none;">Beranda Klinik</a>
        <a href="{{ url('/klinik/layanan') }}" style="color: white; margin-right: 15px; text-decoration: none; font-weight: bold;">Daftar Layanan</a>
        <a href="{{ url('/klinik/kontak') }}" style="color: white; text-decoration: none;">Kontak Darurat</a>
    </nav>

    <h2>Daftar Layanan Poli</h2>
    <ul>
        <li><a href="{{ url('/klinik/poli/Umum') }}">Poli Umum</a></li>
        <li><a href="{{ url('/klinik/poli/Gigi') }}">Poli Gigi</a></li>
        <li><a href="{{ url('/klinik/poli/Konseling-Mahasiswa') }}">Poli Konseling Mahasiswa</a></li>
    </ul>
    <p><i>Catatan: Klik salah satu poli untuk melihat detail layanan.</i></p>
</body>
</html>