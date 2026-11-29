<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kontak Darurat</title>
</head>
<body style="font-family: sans-serif; padding: 20px;">
    <nav style="background: #c0392b; padding: 12px; border-radius: 5px; margin-bottom: 20px;">
        <a href="{{ url('/klinik') }}" style="color: white; margin-right: 15px; text-decoration: none;">Beranda Klinik</a>
        <a href="{{ url('/klinik/layanan') }}" style="color: white; margin-right: 15px; text-decoration: none;">Daftar Layanan</a>
        <a href="{{ url('/klinik/kontak') }}" style="color: white; text-decoration: none; font-weight: bold;">Kontak Darurat</a>
    </nav>

    <h2 style="color: #c0392b;">Informasi Kontak Darurat</h2>
    <ul>
        <li><strong>Telepon Ambulans Kampus:</strong> 0811-2233-4455</li>
        <li><strong>Email Klinik:</strong> klinik@kampus.ac.id</li>
    </ul>
    
    <br>
    <a href="{{ url('/klinik') }}" style="display: inline-block; padding: 10px 15px; background-color: #3498db; color: white; text-decoration: none; border-radius: 5px;">&laquo; Kembali ke Halaman Utama</a>
</body>
</html>