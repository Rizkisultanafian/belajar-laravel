<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $judul }}</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f4f6f9; margin: 0; padding: 30px; color: #333; }
        .container { max-width: 950px; margin: auto; background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,.08); }
        h1 { color: #2c3e50; margin-top: 0; border-bottom: 3px solid #3498db; padding-bottom: 10px; font-size: 22px; }
        .nav a { display: inline-block; padding: 7px 14px; margin-right: 6px; background: #ecf0f1; color: #2c3e50; text-decoration: none; border-radius: 5px; font-size: 14px; }
        .nav a.aktif { background: #2c3e50; color: #fff; }
        .info-box { background: #eef6ff; border-left: 4px solid #3498db; padding: 12px 15px; margin: 18px 0; border-radius: 4px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 11px 12px; text-align: left; border-bottom: 1px solid #ddd; font-size: 14px; }
        th { background: #2c3e50; color: #fff; }
        tr:hover { background: #f9f9f9; }
        .badge { padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: bold; color: #fff; }
        .bg-hijau { background: #27ae60; }
        .bg-merah { background: #e74c3c; }
        .btn { background: #3498db; color: #fff; padding: 6px 12px; text-decoration: none; border-radius: 5px; font-size: 13px; }
        .btn:hover { background: #2980b9; }
    </style>
</head>
<body>
<div class="container">
    <h1>{{ $judul }}</h1>

    <div class="nav">
        <a href="{{ url('/laboratorium') }}" class="{{ $filter_aktif === 'semua' ? 'aktif' : '' }}">Semua Lab</a>
        <a href="{{ url('/laboratorium/status/tersedia') }}" class="{{ $filter_aktif === 'tersedia' ? 'aktif' : '' }}">Tersedia</a>
        <a href="{{ url('/laboratorium/status/maintenance') }}" class="{{ $filter_aktif === 'maintenance' ? 'aktif' : '' }}">Maintenance</a>
        <a href="{{ url('/laboratorium/laporan') }}">Laporan Inventaris</a>
    </div>

    <div class="info-box">
        Menampilkan <b>{{ count($labs) }} laboratorium</b> dengan total kapasitas <b>{{ $total_pc }} unit PC</b>.
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th><th>Kode</th><th>Nama Lab</th><th>Penanggung Jawab</th>
                <th>Kapasitas PC</th><th>Status</th><th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($labs as $lab)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td><b>{{ $lab['kode_lab'] }}</b></td>
                <td>{{ $lab['nama_lab'] }}</td>
                <td>{{ $lab['penanggung_jawab'] }}</td>
                <td>{{ $lab['kapasitas_pc'] }} PC</td>
                <td>
                    @if ($lab['status'] === 'Tersedia')
                        <span class="badge bg-hijau">Tersedia</span>
                    @else
                        <span class="badge bg-merah">Maintenance</span>
                    @endif
                </td>
                <td><a href="{{ url('/laboratorium/detail/' . $lab['kode_lab']) }}" class="btn">Lihat Detail</a></td>
            </tr>
            @empty
            <tr><td colspan="7">Tidak ada data laboratorium.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
</body>
</html>
