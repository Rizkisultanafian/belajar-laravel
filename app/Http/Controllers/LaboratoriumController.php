<?php

namespace App\Http\Controllers;

use App\Models\Laboratorium;

class LaboratoriumController extends Controller
{
    public function index()
    {
        $labs = Laboratorium::ambilSemuaLab();

        return view('lab_index', [
            'judul'        => 'Direktori & Inventaris Laboratorium Komputer',
            'labs'         => $labs,
            'total_pc'     => array_sum(array_column($labs, 'kapasitas_pc')),
            'filter_aktif' => 'semua',
        ]);
    }

    public function detail($kode)
    {
        $lab = Laboratorium::cariKodeLab($kode);

        if (!$lab) {
            abort(404, 'Data laboratorium dengan kode tersebut tidak ditemukan.');
        }

        return view('lab_detail', ['lab' => $lab]);
    }

    public function statusLab($status = 'Tersedia')
    {
        // URL memakai kata pendek: /status/tersedia atau /status/maintenance
        $peta = [
            'tersedia'    => 'Tersedia',
            'maintenance' => 'Sedang Maintenance',
        ];
        $kunci = strtolower($status);

        if (!isset($peta[$kunci])) {
            abort(404, 'Status tidak dikenal. Gunakan: tersedia atau maintenance.');
        }

        $labs = Laboratorium::filterBerdasarkanStatus($peta[$kunci]);

        return view('lab_index', [
            'judul'        => 'Laboratorium dengan Status: ' . $peta[$kunci],
            'labs'         => $labs,
            'total_pc'     => array_sum(array_column($labs, 'kapasitas_pc')),
            'filter_aktif' => $kunci,
        ]);
    }
}
