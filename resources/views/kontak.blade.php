<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak Kampus</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f4f6f9; padding: 40px; color: #333; }
        .card { max-width: 560px; margin: auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,.08); }
        h2 { margin-top: 0; color: #2c3e50; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        .row { margin-bottom: 12px; line-height: 1.6; }
        .label { font-weight: bold; width: 110px; display: inline-block; color: #555; vertical-align: top; }
        .btn { display: inline-block; margin-top: 18px; background: #2c3e50; color: #fff; padding: 8px 16px; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
<div class="card">
    <h2>Kontak Kampus</h2>
    <div class="row"><span class="label">Alamat</span>: Jl. Pendidikan Raya No. 10, Tangerang Selatan, Banten</div>
    <div class="row"><span class="label">Telepon</span>: (021) 1234-5678</div>
    <div class="row"><span class="label">Email</span>: info@kampus.ac.id</div>
    <a href="{{ url('/') }}" class="btn">&laquo; Kembali ke Beranda</a>
</div>
</body>
</html>
