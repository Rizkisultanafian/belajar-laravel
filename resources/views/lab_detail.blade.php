<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Lab - {{ $lab['nama_lab'] }}</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f4f6f9; padding: 40px; }
        .card { max-width: 620px; margin: auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,.1); }
        h2 { color: #2c3e50; margin-top: 0; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        .row { margin-bottom: 12px; line-height: 1.6; }
        .label { font-weight: bold; width: 160px; display: inline-block; color: #555; vertical-align: top; }
        .badge { padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: bold; color: #fff; }
        .bg-hijau { background: #27ae60; } .bg-merah { background: #e74c3c; }
        .btn-kembali { display: inline-block; margin-top: 20px; background: #2c3e50; color: #fff; padding: 8px 16px; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
<div class="card">
    <h2>Detail Laboratorium</h2>
    <div class="row"><span class="label">Kode Lab</span>: <b>{{ $lab['kode_lab'] }}</b></div>
    <div class="row"><span class="label">Nama Lab</span>: {{ $lab['nama_lab'] }}</div>
    <div class="row"><span class="label">Penanggung Jawab</span>: {{ $lab['penanggung_jawab'] }}</div>
    <div class="row"><span class="label">Kapasitas</span>: {{ $lab['kapasitas_pc'] }} unit PC</div>
    <div class="row"><span class="label">Status</span>:
        @if ($lab['status'] === 'Tersedia')
            <span class="badge bg-hijau">Tersedia</span>
        @else
            <span class="badge bg-merah">Sedang Maintenance</span>
        @endif
    </div>
    <div class="row"><span class="label">Fasilitas</span>: {{ $lab['fasilitas'] }}</div>
    <a href="{{ url('/laboratorium') }}" class="btn-kembali">&laquo; Kembali ke Direktori Lab</a>
</div>
</body>
</html>
