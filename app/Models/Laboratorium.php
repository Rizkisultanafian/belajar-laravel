<?php

namespace App\Models;

class Laboratorium
{
    private static $daftar_lab = [
        [
            'kode_lab' => 'LAB-01',
            'nama_lab' => 'Lab Pemrograman Dasar',
            'penanggung_jawab' => 'Septa, S.Kom., M.Kom.',
            'kapasitas_pc' => 40,
            'status' => 'Tersedia',
            'fasilitas' => 'AC, Proyektor, PC Core i5, Whiteboard',
        ],
        [
            'kode_lab' => 'LAB-02',
            'nama_lab' => 'Lab Jaringan Komputer',
            'penanggung_jawab' => 'Rina Wijaya, S.Kom., M.T.',
            'kapasitas_pc' => 30,
            'status' => 'Tersedia',
            'fasilitas' => 'AC, Router & Switch Cisco, Kabel UTP, PC Core i5',
        ],
        [
            'kode_lab' => 'LAB-03',
            'nama_lab' => 'Lab Multimedia & Game',
            'penanggung_jawab' => 'Dr. Budi Santoso, M.Kom.',
            'kapasitas_pc' => 25,
            'status' => 'Sedang Maintenance',
            'fasilitas' => 'AC, PC GPU RTX, Monitor 144Hz, Headset VR',
        ],
        [
            'kode_lab' => 'LAB-04',
            'nama_lab' => 'Lab Basis Data',
            'penanggung_jawab' => 'Andi Prasetyo, S.T., M.Kom.',
            'kapasitas_pc' => 35,
            'status' => 'Tersedia',
            'fasilitas' => 'AC, Server MySQL Lokal, Proyektor, PC Core i5',
        ],
        [
            'kode_lab' => 'LAB-05',
            'nama_lab' => 'Lab Kecerdasan Buatan',
            'penanggung_jawab' => 'Dewi Lestari, S.Kom., M.T.',
            'kapasitas_pc' => 20,
            'status' => 'Sedang Maintenance',
            'fasilitas' => 'AC, Workstation GPU, Server Komputasi, Proyektor',
        ],
    ];

    public static function ambilSemuaLab()
    {
        return self::$daftar_lab;
    }

    public static function cariKodeLab($kode)
    {
        foreach (self::$daftar_lab as $lab) {
            if (strtoupper($lab['kode_lab']) === strtoupper($kode)) {
                return $lab;
            }
        }
        return null;
    }

    public static function filterBerdasarkanStatus($status)
    {
        return array_values(array_filter(self::$daftar_lab, function ($lab) use ($status) {
            return $lab['status'] === $status;
        }));
    }
}
