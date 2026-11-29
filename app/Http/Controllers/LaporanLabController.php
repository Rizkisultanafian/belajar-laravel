<?php

namespace App\Http\Controllers;

use App\Models\Laboratorium;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanLabController extends Controller
{
    // Kunci filter di URL => label yang tampil di laporan
    private const FILTER = [
        'semua'       => 'Semua Lab',
        'tersedia'    => 'Tersedia',
        'maintenance' => 'Sedang Maintenance',
    ];

    // Nilai filter tidak dikenal otomatis menjadi 'semua'
    private function normalisasiFilter($filter)
    {
        $filter = strtolower((string) $filter);

        return array_key_exists($filter, self::FILTER) ? $filter : 'semua';
    }

    private function ambilData($filter)
    {
        if ($filter === 'tersedia') {
            return Laboratorium::filterBerdasarkanStatus('Tersedia');
        }

        if ($filter === 'maintenance') {
            return Laboratorium::filterBerdasarkanStatus('Sedang Maintenance');
        }

        return Laboratorium::ambilSemuaLab();
    }

    // Baris rekapitulasi total di bawah tabel
    private function hitungRekap($labs)
    {
        $rekap = [
            'jumlah_lab'      => count($labs),
            'total_pc'        => 0,
            'pc_tersedia'     => 0,
            'pc_maintenance'  => 0,
        ];

        foreach ($labs as $lab) {
            $rekap['total_pc'] += $lab['kapasitas_pc'];

            if ($lab['status'] === 'Tersedia') {
                $rekap['pc_tersedia'] += $lab['kapasitas_pc'];
            } else {
                $rekap['pc_maintenance'] += $lab['kapasitas_pc'];
            }
        }

        return $rekap;
    }

    // 1. Halaman laporan di web: /laboratorium/laporan
    public function index(Request $request)
    {
        $filter = $this->normalisasiFilter($request->query('status', 'semua'));
        $labs = $this->ambilData($filter);

        return view('laporan_lab_index', [
            'labs'         => $labs,
            'filter_aktif' => $filter,
            'label_filter' => self::FILTER[$filter],
            'rekap'        => $this->hitungRekap($labs),
        ]);
    }

    // 2. Export PDF: /laboratorium/laporan/pdf?status=...&mode=stream|download
    public function exportPdf(Request $request)
    {
        $filter = $this->normalisasiFilter($request->query('status', 'semua'));
        $mode = $request->query('mode', 'download');
        $labs = $this->ambilData($filter);

        $pdf = Pdf::loadView('laporan_lab_pdf', [
            'labs'          => $labs,
            'label_filter'  => self::FILTER[$filter],
            'rekap'         => $this->hitungRekap($labs),
            'tanggal_cetak' => now()->locale('id')->translatedFormat('d F Y'),
        ])->setPaper('a4', 'landscape');

        $nama_file = 'Laporan-Inventaris-Lab-' . $filter . '-' . date('Ymd') . '.pdf';

        if ($mode === 'stream') {
            return $pdf->stream($nama_file);
        }

        return $pdf->download($nama_file);
    }

    // 3. Export Excel/CSV (UTF-8 BOM): /laboratorium/laporan/excel?status=...
    public function exportExcel(Request $request)
    {
        $filter = $this->normalisasiFilter($request->query('status', 'semua'));
        $labs = $this->ambilData($filter);
        $rekap = $this->hitungRekap($labs);

        $nama_file = 'Laporan-Inventaris-Lab-' . $filter . '-' . date('Ymd') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$nama_file\"",
        ];

        return response()->streamDownload(function () use ($labs, $rekap) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM agar Excel membaca karakter dengan benar
            fwrite($handle, "\xEF\xBB\xBF");

            // Pemisah ';' untuk Excel setelan regional Indonesia (ganti ',' jika Excel berformat US)
            fputcsv($handle, ['No', 'Kode Lab', 'Nama Lab', 'Penanggung Jawab', 'Kapasitas PC', 'Status', 'Fasilitas'], ';');

            $no = 1;
            foreach ($labs as $lab) {
                fputcsv($handle, [
                    $no++,
                    $lab['kode_lab'],
                    $lab['nama_lab'],
                    $lab['penanggung_jawab'],
                    $lab['kapasitas_pc'],
                    $lab['status'],
                    $lab['fasilitas'],
                ], ';');
            }

            // Baris kosong lalu ringkasan total
            fputcsv($handle, [], ';');
            fputcsv($handle, ['', '', '', 'TOTAL LABORATORIUM', $rekap['jumlah_lab'], '', ''], ';');
            fputcsv($handle, ['', '', '', 'TOTAL KAPASITAS PC', $rekap['total_pc'], '', ''], ';');
            fputcsv($handle, ['', '', '', 'PC PADA LAB TERSEDIA', $rekap['pc_tersedia'], '', ''], ';');
            fputcsv($handle, ['', '', '', 'PC PADA LAB MAINTENANCE', $rekap['pc_maintenance'], '', ''], ';');

            fclose($handle);
        }, $nama_file, $headers);
    }
}
