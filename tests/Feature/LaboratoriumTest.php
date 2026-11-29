<?php

namespace Tests\Feature;

use Tests\TestCase;

class LaboratoriumTest extends TestCase
{
    // ===== 1. SKENARIO NORMAL (Positive Test) =====
    public function test_halaman_direktori_lab_dapat_diakses(): void
    {
        $response = $this->get('/laboratorium');

        $response->assertStatus(200);
        $response->assertSee('Lab Pemrograman Dasar');
        $response->assertSee('150 unit PC');
    }

    public function test_rasio_normal_dihitung_dengan_benar(): void
    {
        // LAB-01 berkapasitas 40 PC -> 30 mahasiswa = 0.75, cukup 1 sesi
        $response = $this->get('/laboratorium/rasio/LAB-01/30');

        $response->assertStatus(200);
        $response->assertSee('0.75');
        $response->assertSee('1 sesi');
    }

    public function test_jumlah_sesi_dibulatkan_ke_atas(): void
    {
        // 100 / 40 = 2.5 -> harus 3 sesi (bukan 2)
        $response = $this->get('/laboratorium/rasio/LAB-01/100');

        $response->assertStatus(200);
        $response->assertSee('2.50');
        $response->assertSee('3 sesi');
    }

    // ===== 2. SKENARIO PENANGANAN ERROR (Exception Test) =====
    public function test_input_nol_ditangani_try_catch_tanpa_crash(): void
    {
        $response = $this->get('/laboratorium/rasio/LAB-01/0');

        $response->assertStatus(200);
        $response->assertSee('harus lebih dari 0');
    }

    public function test_input_bukan_angka_ditangani_try_catch(): void
    {
        $response = $this->get('/laboratorium/rasio/LAB-01/abc');

        $response->assertStatus(200);
        $response->assertSee('bilangan bulat');
    }

    public function test_lab_maintenance_tidak_dapat_dijadwalkan(): void
    {
        // LAB-03 berstatus Sedang Maintenance
        $response = $this->get('/laboratorium/rasio/LAB-03/10');

        $response->assertStatus(200);
        $response->assertSee('sedang maintenance');
    }

    // ===== 3. SKENARIO DATA TIDAK DITEMUKAN (Negative Test) =====
    public function test_kode_lab_palsu_mengembalikan_404_pada_rasio(): void
    {
        $response = $this->get('/laboratorium/rasio/LAB-99/30');

        $response->assertStatus(404);
    }

    public function test_kode_lab_palsu_mengembalikan_404_pada_detail(): void
    {
        $response = $this->get('/laboratorium/detail/LAB-99');

        $response->assertStatus(404);
    }
}
