<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Katalog Buku (Konsumen RESTful API)</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 40px; }
        .card { max-width: 880px; margin: auto; background: #fff; padding: 28px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,.08); }
        h2 { margin: 0 0 12px; color: #2c3e50; border-bottom: 2px solid #eee; padding-bottom: 12px; }
        .alert { display: none; padding: 10px 14px; border-radius: 5px; font-size: 13px; margin-top: 12px; }
        .alert-sukses { background: #d4edda; color: #155724; }
        .alert-error { background: #f8d7da; color: #721c24; }
        .form-row { display: flex; gap: 8px; margin-top: 16px; flex-wrap: wrap; }
        .form-row input { flex: 1; min-width: 120px; padding: 9px; border: 1px solid #ccc; border-radius: 5px; }
        .btn-simpan { background: #3498db; color: #fff; border: none; padding: 9px 18px; border-radius: 5px; font-weight: bold; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 14px; }
        th { background: #2c3e50; color: #fff; text-align: left; padding: 10px; }
        td { padding: 10px; border-bottom: 1px solid #eee; }
        .btn-hapus { background: #e74c3c; color: #fff; border: none; padding: 6px 12px; border-radius: 4px; font-size: 12px; font-weight: bold; cursor: pointer; }
        a.kembali { display: inline-block; margin-top: 18px; font-size: 14px; }
    </style>
</head>
<body>
<div class="card">
    <h2>Katalog Buku E-Perpustakaan (via RESTful API)</h2>

    <div id="kotakPesan" class="alert"></div>

    <form id="formBuku" class="form-row">
        <input type="text" id="kode_buku" placeholder="Kode Buku (BK-001)" required>
        <input type="text" id="judul_buku" placeholder="Judul Buku" required>
        <input type="text" id="penulis" placeholder="Penulis" required>
        <input type="number" id="stok" placeholder="Stok" min="0" required>
        <button type="submit" class="btn-simpan">+ Simpan ke API</button>
    </form>

    <table>
        <thead>
            <tr><th>Kode</th><th>Judul Buku</th><th>Penulis</th><th>Stok</th><th>Aksi API</th></tr>
        </thead>
        <tbody id="tabelBody">
            <tr><td colspan="5">Memuat data dari /api/buku...</td></tr>
        </tbody>
    </table>

    <a class="kembali" href="{{ url('/perpus/dashboard') }}">&laquo; Kembali ke Dashboard</a>
</div>

<script>
    const API_URL = '/api/buku';

    // Escape agar data dari API tidak bisa disisipi script (XSS)
    function esc(teks) {
        const d = document.createElement('div');
        d.textContent = teks;
        return d.innerHTML;
    }

    function tampilkanPesan(teks, sukses = true) {
        const box = document.getElementById('kotakPesan');
        box.style.display = 'block';
        box.className = 'alert ' + (sukses ? 'alert-sukses' : 'alert-error');
        box.innerText = (sukses ? '✓ ' : '✗ ') + teks;
    }

    // GET /api/buku
    async function muatBuku() {
        const res = await fetch(API_URL, { headers: { 'Accept': 'application/json' } });
        const json = await res.json();
        const tbody = document.getElementById('tabelBody');
        tbody.innerHTML = '';

        if (json.data.length === 0) {
            tbody.innerHTML = '<tr><td colspan="5">Belum ada buku di katalog.</td></tr>';
            return;
        }

        json.data.forEach(b => {
            tbody.innerHTML += `
                <tr>
                    <td><b>${esc(b.kode_buku)}</b></td>
                    <td>${esc(b.judul_buku)}</td>
                    <td>${esc(b.penulis)}</td>
                    <td>${esc(b.stok)}</td>
                    <td><button class="btn-hapus" onclick="hapusBuku(${b.id})">Hapus (DELETE)</button></td>
                </tr>`;
        });
    }

    // POST /api/buku
    document.getElementById('formBuku').addEventListener('submit', async function (e) {
        e.preventDefault();
        const payload = {
            kode_buku:  document.getElementById('kode_buku').value,
            judul_buku: document.getElementById('judul_buku').value,
            penulis:    document.getElementById('penulis').value,
            stok:       document.getElementById('stok').value,
        };

        const res = await fetch(API_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify(payload),
        });
        const json = await res.json();

        if (res.status === 201) {
            tampilkanPesan(json.pesan, true);
            this.reset();
            muatBuku();
        } else {
            // 422: tampilkan pesan error validasi pertama
            let detail = json.errors ? ' ' + Object.values(json.errors)[0][0] : '';
            tampilkanPesan(json.pesan + detail, false);
        }
    });

    // DELETE /api/buku/{id}
    async function hapusBuku(id) {
        if (!confirm('Yakin ingin menghapus buku ini?')) return;
        const res = await fetch(`${API_URL}/${id}`, {
            method: 'DELETE',
            headers: { 'Accept': 'application/json' },
        });
        const json = await res.json();
        tampilkanPesan(json.pesan, res.ok);
        muatBuku();
    }

    muatBuku();
</script>
</body>
</html>
