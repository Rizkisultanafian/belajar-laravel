<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Inventaris Laboratorium Komputer</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f4f6f9; padding: 30px; color: #333; }
        .container { max-width: 1050px; margin: auto; background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,.08); }
        h2 { margin-top: 0; color: #2c3e50; border-bottom: 3px solid #3498db; padding-bottom: 10px; font-size: 21px; }
        .toolbar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 20px; background: #f8f9fa; padding: 15px; border-radius: 8px; border: 1px solid #e9ecef; }
        select { padding: 8px 12px; border-radius: 5px; border: 1px solid #ccc; }
        .btn { padding: 8px 14px; border-radius: 5px; text-decoration: none; color: #fff; font-size: 13px; font-weight: bold; border: none; cursor: pointer; display: inline-block; }
        .btn-filter { background: #34495e; }
        .btn-preview { background: #e67e22; }
        .btn-pdf { background: #e74c3c; }
        .btn-excel { background: #27ae60; }
        .btn-print { background: #3498db; }
        .btn-kembali { background: #7f8c8d; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 10px 12px; border: 1px solid #ddd; text-align: left; font-size: 14px; }
        th { background: #2c3e50; color: #fff; }
        .text-center { text-align: center; }
        .badge { padding: 4px 9px; border-radius: 10px; color: #fff; font-size: 12px; font-weight: bold; }
        .bg-hijau { background: #27ae60; }
        .bg-merah { background: #e74c3c; }
        .summary-box { margin-top: 20px; padding: 15px; background: #eef6ff; border-left: 5px solid #3498db; border-radius: 5px; line-height: 1.8; }

        /* Aturan khusus saat cetak langsung: tombol, filter, dan navigasi disembunyikan */
        @media print {
            .no-print { display: none !important; }
            body { background: white; padding: 0; }
            .container { box-shadow: none; border: none; max-width: 100%; padding: 0; }
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Laporan Inventaris Laboratorium Komputer (Filter: {{ $label_filter }})</h2>

    <div class="toolbar no-print">
        <form method="GET" action="{{ url('/laboratorium/laporan') }}">
            <label><b>Filter Status:</b></label>
            <select name="status">
                <option value="semua" {{ $filter_aktif === 'semua' ? 'selected' : '' }}>Semua Lab</option>
                <option value="tersedia" {{ $filter_aktif === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                <option value="maintenance" {{ $filter_aktif === 'maintenance' ? 'selected' : '' }}>Sedang Maintenance</option>
            </select>
            <button type="submit" class="btn btn-filter">Terapkan Filter</button>
        </form>

        <div>
            {{-- Tombol export membawa filter aktif agar sinkron dengan tabel --}}
            <a href="{{ url('/laboratorium/laporan/pdf?status=' . $filter_aktif . '&mode=stream') }}" target="_blank" class="btn btn-preview">Preview PDF</a>
            <a href="{{ url('/laboratorium/laporan/pdf?status=' . $filter_aktif . '&mode=download') }}" class="btn btn-pdf">Download PDF</a>
            <a href="{{ url('/laboratorium/laporan/excel?status=' . $filter_aktif) }}" class="btn btn-excel">Export Excel (CSV)</a>
            <button onclick="window.print()" class="btn btn-print">Cetak Langsung</button>
            <a href="{{ url('/laboratorium') }}" class="btn btn-kembali">&laquo; Direktori Lab</a>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Lab</th>
                <th>Penanggung Jawab</th>
                <th class="text-center">Kapasitas PC</th>
                <th>Status</th>
                <th>Fasilitas</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($labs as $lab)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td><b>{{ $lab['kode_lab'] }}</b></td>
                <td>{{ $lab['nama_lab'] }}</td>
                <td>{{ $lab['penanggung_jawab'] }}</td>
                <td class="text-center">{{ $lab['kapasitas_pc'] }}</td>
                <td>
                    @if ($lab['status'] === 'Tersedia')
                        <span class="badge bg-hijau">Tersedia</span>
                    @else
                        <span class="badge bg-merah">Maintenance</span>
                    @endif
                </td>
                <td>{{ $lab['fasilitas'] }}</td>
            </tr>
            @empty
            <tr><td colspan="7">Tidak ada data laboratorium untuk filter ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary-box">
        <b>Total Laboratorium:</b> {{ $rekap['jumlah_lab'] }} lab <br>
        <b>Total Kapasitas PC:</b> {{ $rekap['total_pc'] }} unit <br>
        <b>PC pada Lab Tersedia:</b> {{ $rekap['pc_tersedia'] }} unit <br>
        <b>PC pada Lab Maintenance:</b> {{ $rekap['pc_maintenance'] }} unit
    </div>
</div>
</body>
</html>
