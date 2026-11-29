<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Beranda Klinik</title>
</head>
<body style="font-family: sans-serif; padding: 20px;">
    <nav style="background: #27ae60; padding: 12px; border-radius: 5px; margin-bottom: 20px;">
        <a href="{{ url('/klinik') }}" style="color: white; margin-right: 15px; text-decoration: none; font-weight: bold;">Beranda Klinik</a>
        <a href="{{ url('/klinik/layanan') }}" style="color: white; margin-right: 15px; text-decoration: none;">Daftar Layanan</a>
        <a href="{{ url('/klinik/kontak') }}" style="color: white; text-decoration: none;">Kontak Darurat</a>
    </nav>

    <h1>Selamat Datang di {{ $nama_klinik }}</h1>
    <p><strong>Jam Operasional:</strong> {{ $jam_operasional }}</p>
    <p><strong>Kepala Klinik:</strong> {{ $kepala_klinik }}</p>
    
    <div style="margin-top: 20px;">
        <a href="{{ url('/klinik/antrean/12') }}"><button style="padding: 10px; cursor: pointer;">Coba Ambil Antrean (Nomor 12)</button></a>
    </div>
</body>
</html>