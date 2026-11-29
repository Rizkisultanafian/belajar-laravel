<?php

namespace App\Http\Controllers;

use App\Models\Laboratorium;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LabRasioController extends Controller
{
    /**
     * Menghitung rasio mahasiswa per PC dan jumlah sesi praktikum.
     * URL: /laboratorium/rasio/{kode}/{jumlah}
     */
    public function hitungRasio(Request $request, $kode, $jumlah)
    {
        // 1) Data tidak ditemukan -> 404
        $lab = Laboratorium::cariKodeLab($kode);

        if (!$lab) {
            Log::warning("Akses kode lab tidak terdaftar: {$kode}");
            abort(404, "Laboratorium dengan kode {$kode} tidak ditemukan.");
        }

        // 2) Debugging: buka URL dengan ?debug=1 untuk melihat data mentah
        if ($request->query('debug') == '1') {
            dd([
                'INFO_DEBUG' => 'Data mentah sebelum dihitung',
                'kode'       => $kode,
                'jumlah_url' => $jumlah,
                'data_lab'   => $lab,
            ]);
        }

        // 3) Error handling: try-catch + throw Exception + Log::error
        try {
            if (!preg_match('/^-?\d+$/', $jumlah)) {
                throw new \Exception('Jumlah mahasiswa harus berupa bilangan bulat.');
            }

            $jumlah = (int) $jumlah;

            if ($jumlah <= 0) {
                throw new \Exception('Jumlah mahasiswa harus lebih dari 0.');
            }

            if ($lab['status'] !== 'Tersedia') {
                throw new \Exception("Lab {$lab['nama_lab']} sedang maintenance dan tidak dapat dijadwalkan.");
            }

            if ($lab['kapasitas_pc'] <= 0) {
                throw new \Exception('Kapasitas PC lab bernilai 0, rasio tidak dapat dihitung.');
            }

            $rasio       = $jumlah / $lab['kapasitas_pc'];
            $jumlah_sesi = (int) ceil($rasio); // ceil: 2,5 sesi harus dibulatkan ke 3

            Log::info("Rasio lab {$kode} berhasil dihitung", ['jumlah' => $jumlah, 'sesi' => $jumlah_sesi]);

            return view('lab_rasio', [
                'lab'          => $lab,
                'jumlah_input' => $jumlah,
                'rasio'        => number_format($rasio, 2),
                'jumlah_sesi'  => $jumlah_sesi,
                'pesan_error'  => null,
            ]);
        } catch (\Throwable $e) {
            Log::error("Gagal menghitung rasio lab {$kode}: " . $e->getMessage(), [
                'file'  => $e->getFile(),
                'baris' => $e->getLine(),
            ]);

            return view('lab_rasio', [
                'lab'          => $lab,
                'jumlah_input' => $jumlah,
                'rasio'        => '0.00',
                'jumlah_sesi'  => 0,
                'pesan_error'  => $e->getMessage(),
            ]);
        }
    }
}
