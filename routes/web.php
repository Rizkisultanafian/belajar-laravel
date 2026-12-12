<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\LaboratoriumController;
use App\Http\Controllers\AuthController; 
use App\Http\Controllers\PerpusAuthController;
use App\Http\Controllers\NilaiAkademikController;
use App\Http\Controllers\LabRasioController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LaporanLabController;
use App\Http\Controllers\KeamananController;


Route::get('/', function () { 
    return view('welcome'); 
}); 
 
Route::prefix('matakuliah')->group(function () { 
    Route::get('/', [MataKuliahController::class, 'index']); 
    Route::get('/{kode}', [MataKuliahController::class, 'detail']); 
}); 

Route::get('/salam', function () {
    return "Selamat Pagi! Saya sedang belajar Framework Laravel.";
});

Route::get('/info-kampus', function () {
    return "<h1>Portal Akademik Kampus</h1><p>Selamat datang di sistem informasi terpadu.</p>";
});

Route::get('/mahasiswa/{nama}', function ($nama) {
    return "Halo, ini adalah halaman profil mahasiswa bernama: <b>" . e($nama) . "</b>";
});

Route::get('/nilai/{matkul}/{skor}', function ($matkul, $skor) {
    return "Mata Kuliah: <b>" . e($matkul) . "</b> <br> Nilai Akhir: <b>" . e($skor) . "</b>";
});

Route::get('/katalog/{kategori?}', function ($kategori = 'Semua Kategori Barang') {
    return "Menampilkan daftar produk untuk kategori: <b>" . e($kategori) . "</b>";
});

Route::get('/cek-nim/{nim}', function ($nim) {
    return "NIM Mahasiswa valid: " . $nim;
}) ->where('nim', '[0-9]+');

Route::get('/biodata', function () {
    return view('biodata', [
        'nama' => 'Rizki Sultan Afian',
        'nim' => '231011402401',
        'prodi' => 'Teknik Informatika',
        'semester' => 4
    ]);
});

Route::prefix('admin')->group( function () {
    Route::get('/dosen', function () {
        return "Halaman Manajemen Data Dosen (Panel Admin)";
    });

    Route::get('/jadwal', function () {
        return "Halaman Pengaturan Jadwal Kuliah (Panel Admin)";
    });
});

Route::fallback(function () {
    abort(404);
});

Route::prefix('perpustakaan')->group(function () {
    
    Route::get('/', function () {
        return view('perpus_beranda', [
            'nama_perpus' => 'Perpustakaan Digital Universitas',
            'alamat'      => 'Gedung Rektorat Lantai 2'
        ]);
    });

    Route::get('/koleksi', function () {
        return view('perpus_koleksi');
    });

    Route::get('/buku/{judul}', function ($judul) {
        $judul_rapi = str_replace('-', ' ', $judul);
        return "<h2>Detail Informasi Buku</h2>
                <p>Judul Buku yang Anda pilih: <b>" . e($judul_rapi) . "</b></p>
                <p>Status Ketersediaan: <span style='color:green;'>Tersedia di Rak A2</span></p>
                <a href='" . url('/perpustakaan/koleksi') . "'>&laquo; Kembali ke Koleksi Buku</a>";
    });

});

Route::prefix('klinik')->group(function () {
    
    // 1. Halaman Utama Klinik
    Route::get('/', function () {
        return view('klinik_utama', [
            'nama_klinik'     => 'Klinik Sehat Kampus',
            'jam_operasional' => 'Senin - Jumat, 08.00 - 16.00 WIB',
            'kepala_klinik'   => 'dr. Budi Santoso, Sp.A'
        ]);
    });

    // 2. Halaman Daftar Layanan
    Route::get('/layanan', function () {
        return view('klinik_layanan');
    });

    // 3. Halaman Detail Layanan Dinamis (Parameter Opsional)
    Route::get('/poli/{nama_poli?}', function ($nama_poli = 'Poli Umum (Default)') {
        // Mengubah tanda strip menjadi spasi dan mengkapitalisasi huruf awal
        $nama_poli_rapi = ucwords(str_replace('-', ' ', $nama_poli));
        return "<h2>Informasi Layanan Klinik</h2>
                <p>Anda sedang melihat jadwal dan layanan untuk: <b>Poli " . e($nama_poli_rapi) . "</b></p>
                <a href='" . url('/klinik/layanan') . "'>&laquo; Kembali ke Daftar Layanan</a>";
    });

    // 4. Halaman Nomor Antrean Pasien (Parameter Wajib + Validasi Regex Angka)
    Route::get('/antrean/{nomor}', function ($nomor) {
        return "<h2>Kartu Antrean Pasien</h2>
                <div style='border: 2px dashed #27ae60; padding: 20px; width: 300px; text-align: center; background: #f0fff4;'>
                    <h3 style='margin: 0;'>Nomor Antrean Anda adalah: <span style='color: #27ae60; font-size: 24px;'>{$nomor}</span></h3>
                    <p style='margin-top: 10px;'>Silakan menunggu panggilan di ruang tunggu.</p>
                </div>
                <br>
                <a href='" . url('/klinik') . "'>&laquo; Kembali ke Beranda Klinik</a>";
    })->where('nomor', '[0-9]+'); // Regex constraint: Hanya menerima angka

    // 5. Halaman Kontak Darurat
    Route::get('/kontak', function () {
        return view('klinik_kontak');
    });

});

Route::prefix('laboratorium')->group(function () {
    Route::get('/', [LaboratoriumController::class, 'index']);
    Route::get('/detail/{kode}', [LaboratoriumController::class, 'detail']);
    Route::get('/status/{status?}', [LaboratoriumController::class, 'statusLab']);
    Route::get('/rasio/{kode}/{jumlah}', [LabRasioController::class, 'hitungRasio']);
    Route::get('/laporan', [LaporanLabController::class, 'index']);
    Route::get('/laporan/pdf', [LaporanLabController::class, 'exportPdf']);
    Route::get('/laporan/excel', [LaporanLabController::class, 'exportExcel']);
});

Route::get('/register', [AuthController::class, 'tampilRegister']); 
Route::post('/register', [AuthController::class, 'prosesRegister']); 
 
Route::get('/login', [AuthController::class, 'tampilLogin'])->name('login'); 
Route::post('/login', [AuthController::class, 'prosesLogin']); 
 
Route::middleware('auth')->group(function () { 
    Route::get('/dashboard', [AuthController::class, 'dashboard']); 
    Route::post('/logout', [AuthController::class, 'logout']); 
 
    Route::get('/panel-admin', function () { 
        return "<h1>Panel Ruang Server Admin</h1><p>Halo Admin! Kamu memiliki hak akses penuh di halaman ini.</p><a href='/dashboard'>Kembali ke Dashboard</a>"; 
    })->middleware('role:admin');
 
    Route::get('/krs-mahasiswa', function () { 
        return "<h1>Halaman Pengisian KRS Mahasiswa</h1><p>Silakan pilih mata kuliah sesuai peminatan kamu semester ini.</p><a href='/dashboard'>Kembali ke Dashboard</a>"; 
    })->middleware('role:mahasiswa'); 
});

Route::prefix('perpus')->group(function () {
    Route::view('/katalog-api', 'perpus_katalog_api');
    Route::get('/register', [PerpusAuthController::class, 'register']);
    Route::post('/register', [PerpusAuthController::class, 'simpanRegister']);
    Route::get('/login', [PerpusAuthController::class, 'login'])->name('login');
    Route::post('/login', [PerpusAuthController::class, 'cekLogin']);

    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', [PerpusAuthController::class, 'dashboard']);
        Route::post('/logout', [PerpusAuthController::class, 'logout']);

        Route::get('/kelola-buku', fn () => view('perpus_kelola_buku'))
            ->middleware('role:pustakawan');
        Route::get('/pinjam-buku', fn () => view('perpus_pinjam_buku'))
            ->middleware('role:anggota');
    });
});

Route::get('/client-mahasiswa', function () { 
    return view('client_mahasiswa'); 
}); 

Route::prefix('uji-nilai')->group(function () { 
    Route::get('/', [NilaiAkademikController::class, 'index']); 
    Route::get('/hitung/{nim}', [NilaiAkademikController::class, 'hitungIp']); 
});

Route::prefix('laporan')->group(function () {
    Route::get('/', [LaporanController::class, 'index']);
    Route::get('/pdf', [LaporanController::class, 'exportPdf']);
    Route::get('/excel', [LaporanController::class, 'exportExcel']);
});

Route::get('/kontak', function () {
    return view('kontak');
});

Route::get('/tentang', function () { return "Portal Akademik Versi 1.1"; });

Route::prefix('lab-keamanan')->group(function () { 
    Route::get('/', [KeamananController::class, 'index']); 
    Route::post('/komentar', [KeamananController::class, 'simpanKomentar']); 
});
