<?php

namespace Tests\Feature;

use Tests\TestCase;

class LaporanLabTest extends TestCase
{
    public function test_halaman_laporan_lab_dapat_diakses(): void
    {
        $response = $this->get('/laboratorium/laporan');

        $response->assertStatus(200);
        $response->assertSee('Laporan Inventaris Laboratorium Komputer');
        $response->assertSee('Lab Pemrograman Dasar');
    }

    public function test_filter_tersedia_menyembunyikan_lab_maintenance(): void
    {
        $response = $this->get('/laboratorium/laporan?status=tersedia');

        $response->assertStatus(200);
        $response->assertSee('Lab Pemrograman Dasar');
        $response->assertDontSee('Lab Multimedia');
    }

    public function test_filter_tidak_dikenal_kembali_ke_semua_lab(): void
    {
        $response = $this->get('/laboratorium/laporan?status=ngawur');

        $response->assertStatus(200);
        $response->assertSee('Lab Jaringan Komputer');
    }

    public function test_export_pdf_mengembalikan_file_pdf(): void
    {
        $response = $this->get('/laboratorium/laporan/pdf?status=semua');

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_export_csv_memakai_bom_dan_filter(): void
    {
        $response = $this->get('/laboratorium/laporan/excel?status=maintenance');

        $response->assertStatus(200);
        $isi = $response->streamedContent();

        $this->assertStringStartsWith("\xEF\xBB\xBF", $isi);
        $this->assertStringContainsString('Lab Multimedia', $isi);
        $this->assertStringNotContainsString('Lab Pemrograman Dasar', $isi);
        $this->assertStringContainsString('TOTAL KAPASITAS PC', $isi);
    }
}
