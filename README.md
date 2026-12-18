# Sahabat Satwa — Aplikasi Manajemen Klinik Hewan (CodeIgniter 4)

Aplikasi web untuk mengelola klinik dokter hewan: klien (pemilik), hewan pasien, dokter, stok obat & vaksin,
pemeriksaan dengan resep obat, pembayaran + cetak struk, dan laporan Excel. Strukturnya mengikuti project
`bengkel_hg` (controller / model / view / filter role yang sama), dengan domain diganti menjadi klinik hewan.

## Cara Menjalankan

1. **Import database**: impor file `klinik_hewan.sql` (satu folder di atas project ini) lewat phpMyAdmin
   atau CLI:
   ```bash
   mysql -u root -p < klinik_hewan.sql
   ```
   File ini membuat database `klinik_hewan`, 8 tabel, akun login, dan data contoh.
2. **Cek koneksi** di file `.env` (default: host `localhost`, user `root`, password kosong, database `klinik_hewan`).
3. **Jalankan server** dari folder project:
   ```bash
   php spark serve
   ```
   lalu buka <http://localhost:8080>.
   Jika memakai XAMPP/Laragon tanpa `spark serve`, ubah `app.baseURL` di `.env` sesuai alamatnya,
   misalnya `http://localhost/klinik_hewan/public/`.

Folder `vendor/` sudah disertakan (termasuk PhpSpreadsheet untuk export Excel). Jika perlu memasang ulang: `composer install`.

Persyaratan: PHP 8.2+ dengan ekstensi `intl`, `mbstring`, `mysqli`, `zip`, `xml`, `gd`; MySQL/MariaDB.

## Akun Bawaan

| Username | Password   | Role  | Akses                                           |
|----------|------------|-------|-------------------------------------------------|
| admin    | admin123   | admin | Semua menu                                      |
| owner    | owner123   | owner | Semua menu                                      |
| kasir    | kasir123   | kasir | Dashboard dan Pembayaran (termasuk cetak struk) |

**Ganti password setelah login pertama** (menu Pengaturan).

## Fitur

| Modul        | Keterangan |
|--------------|------------|
| Login/Logout | Session + filter role (`AuthFilter`), password di-hash (bcrypt) |
| Dashboard    | Jumlah klien/hewan/pasien yang sedang diperiksa/stok menipis, pendapatan & pemeriksaan selesai hari ini, daftar pasien aktif dan obat yang hampir habis |
| Klien        | CRUD pemilik hewan |
| Hewan        | CRUD hewan pasien (jenis, ras, jenis kelamin, tanggal lahir) milik klien |
| Dokter       | CRUD dokter hewan (no. STR, spesialisasi); status `tersedia`/`sibuk` berubah otomatis mengikuti pemeriksaan |
| Obat         | CRUD obat, vaksin, vitamin dengan **stok nyata**; stok ≤ 10 ditandai menipis |
| Pemeriksaan  | Keluhan, diagnosa, tindakan, berat & suhu, biaya jasa dokter, dan **banyak obat sekaligus** dengan aturan pakai; stok berkurang otomatis, total dihitung di server dari harga database |
| Pembayaran   | Bayar pemeriksaan yang sudah selesai (cash/QRIS/debit), kembalian otomatis, cetak struk |
| Laporan      | Export Excel harian / mingguan / bulanan / tahunan (dengan baris total pendapatan lunas) |
| Pengaturan   | CRUD user dan role (admin/kasir/owner) |

### Alur kerja

1. Admin menambah klien lalu hewan miliknya.
2. **Pemeriksaan → Pemeriksaan Baru**: pilih hewan, dokter yang tersedia, isi keluhan dan (opsional) obat yang diberikan.
   Stok obat langsung berkurang dan dokter otomatis `sibuk`.
3. Setelah selesai, ubah status pemeriksaan menjadi **Selesai** (dokter otomatis `tersedia` lagi) dan lengkapi diagnosa/tindakan.
4. Kasir membuka **Pembayaran**, memilih pemeriksaan selesai, memasukkan uang klien, lalu mencetak struk.

## Struktur Database (8 tabel)

Padanan dengan project bengkel: `servis` → `pemeriksaan`, `detail_servis` → `detail_pemeriksaan`,
`sparepart` → `obat`, `mekanik` → `dokter`, `pelanggan` → `klien`, `kendaraan` → `hewan`;
`users` dan `pembayaran` tetap.

```
users             (admin | kasir | owner)
klien       1─N   hewan
pemeriksaan N─1   hewan, N─1 dokter
pemeriksaan 1─N   detail_pemeriksaan N─1 obat
pemeriksaan 1─1   pembayaran
```

Aturan integritas data:
- Klien, hewan, dokter, dan obat yang sudah punya riwayat pemeriksaan **tidak bisa dihapus**.
- Stok obat dikurangi secara atomik di dalam transaksi database; jika stok tidak cukup, seluruh pemeriksaan dibatalkan.
- Menghapus pemeriksaan **mengembalikan** stok obat yang terpakai.
- Pemeriksaan yang sudah dibayar tidak bisa diedit/dihapus; hapus dulu data pembayarannya.
- Pemeriksaan baru hanya bisa dibuat dengan dokter berstatus `tersedia`.

## Catatan Teknis

- **Keamanan**: proteksi CSRF aktif di semua form; penghapusan memakai tombol POST (bukan link GET);
  semua output di-escape; session di-regenerate saat login.
- **Zona waktu** diatur di `app/Config/App.php` (`appTimezone = 'Asia/Jayapura'`). Ubah ke `Asia/Jakarta`
  atau `Asia/Makassar` bila perlu, dan samakan dengan zona waktu server MySQL agar laporan "harian" tepat.
- **Bahasa**: pesan validasi berbahasa Indonesia (`app/Language/id/Validation.php`).
- **Helper**: `rupiah()` untuk format mata uang dan `tombol_hapus()` ada di `app/Helpers/`.
- Batas stok menipis diatur di `ObatModel::BATAS_STOK_MENIPIS`.
- Nama klinik/alamat/telepon pada struk diubah di `app/Views/pembayaran/cetak_struk.php`.
- Data contoh transaksi di `klinik_hewan.sql` (bagian "Contoh transaksi") boleh dihapus jika ingin mulai dari data kosong.
- Untuk produksi: set `CI_ENVIRONMENT = production` di `.env`, beri password database, dan arahkan web server ke folder `public/`.
