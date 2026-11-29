<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Inventaris Laboratorium Komputer</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 11px; color: #222; }
        .kop-surat { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 18px; }
        .kop-surat h2 { margin: 0; font-size: 18px; text-transform: uppercase; }
        .kop-surat h4 { margin: 4px 0; font-size: 13px; font-weight: normal; }
        .kop-surat p { margin: 2px 0; font-size: 10px; color: #555; }
        .meta-info { width: 100%; margin-bottom: 12px; }
        .meta-info td { padding: 3px 0; border: none; }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        .data-table th, .data-table td { border: 1px solid #333; padding: 6px; text-align: left; }
        .data-table th { background-color: #2c3e50; color: #ffffff; text-align: center; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .total-row { background-color: #f2f2f2; font-weight: bold; }
        .ttd-table { width: 100%; margin-top: 35px; }
        .ttd-table td { border: none; text-align: center; width: 50%; vertical-align: top; }
        .ruang-ttd { height: 60px; }
    </style>
</head>
<body>
    <div class="kop-surat">
        <h2>Laboratorium Teknik Informatika</h2>
        <h4>Laporan Inventaris Laboratorium Komputer</h4>
        <p>Sistem Informasi Direktori & Inventaris Laboratorium Komputer | Dokumen dibuat otomatis oleh sistem</p>
    </div>

    <table class="meta-info">
        <tr>
            <td style="width: 18%;"><b>Filter Status</b></td>
            <td style="width: 32%;">: {{ $label_filter }}</td>
            <td style="width: 18%;"><b>Tanggal Cetak</b></td>
            <td style="width: 32%;">: {{ $tanggal_cetak }}</td>
        </tr>
        <tr>
            <td><b>Jumlah Data</b></td>
            <td>: {{ $rekap['jumlah_lab'] }} Laboratorium</td>
            <td><b>Status Dokumen</b></td>
            <td>: Resmi (Otomatis dari Sistem)</td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 9%;">Kode</th>
                <th style="width: 20%;">Nama Lab</th>
                <th style="width: 19%;">Penanggung Jawab</th>
                <th style="width: 9%;">Kapasitas PC</th>
                <th style="width: 12%;">Status</th>
                <th style="width: 26%;">Fasilitas</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($labs as $lab)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td class="text-center">{{ $lab['kode_lab'] }}</td>
                <td>{{ $lab['nama_lab'] }}</td>
                <td>{{ $lab['penanggung_jawab'] }}</td>
                <td class="text-center">{{ $lab['kapasitas_pc'] }}</td>
                <td class="text-center">{{ $lab['status'] }}</td>
                <td>{{ $lab['fasilitas'] }}</td>
            </tr>
            @empty
            <tr><td colspan="7" class="text-center">Tidak ada data.</td></tr>
            @endforelse

            <tr class="total-row">
                <td colspan="4" class="text-right">Total Kapasitas PC</td>
                <td class="text-center">{{ $rekap['total_pc'] }}</td>
                <td colspan="2"></td>
            </tr>
            <tr class="total-row">
                <td colspan="4" class="text-right">PC pada Lab Tersedia</td>
                <td class="text-center">{{ $rekap['pc_tersedia'] }}</td>
                <td colspan="2"></td>
            </tr>
            <tr class="total-row" style="background-color: #d9edf7;">
                <td colspan="4" class="text-right">PC pada Lab Maintenance</td>
                <td class="text-center">{{ $rekap['pc_maintenance'] }}</td>
                <td colspan="2"></td>
            </tr>
        </tbody>
    </table>

    <table class="ttd-table">
        <tr>
            <td>
                Mengetahui,<br>
                <b>Kepala Laboratorium</b>
                <div class="ruang-ttd"></div>
                <u><b>( ........................................ )</b></u>
            </td>
            <td>
                Tangerang Selatan, {{ $tanggal_cetak }}<br>
                <b>Petugas Inventaris Laboratorium</b>
                <div class="ruang-ttd"></div>
                <u><b>( ........................................ )</b></u>
            </td>
        </tr>
    </table>
</body>
</html>
