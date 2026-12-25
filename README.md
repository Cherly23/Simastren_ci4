# SIMASTREN

**Sistem Informasi Manajemen Santri** — Pondok Pesantren Al Huda Bonggah.
Aplikasi web berbasis CodeIgniter 4 untuk mengelola data santri, ustadz, pengurus, kelas,
kitab, dan jadwal kegiatan belajar mengajar.

## Fitur

- **Dashboard**: statistik jumlah data, grafik sebaran santri per kelas, jadwal hari ini, dan log login terakhir.
- **Data Santri**: tambah/edit/hapus santri beserta data ayah dan ibu dalam satu form, halaman detail, NIS wajib dan unik, NIK 16 digit dan unik, format email/HP divalidasi.
- **Data Ustadz & Pengurus**: CRUD lengkap, pencegahan duplikat nama/telepon ustadz dan duplikat pengurus, validasi format nama, jabatan, dan nomor telepon.
- **Data Kelas**: CRUD dengan ID kelas otomatis (format `K00001`) jika dikosongkan; kelas yang masih memuat santri tidak dapat dihapus.
- **Data Kitab**: CRUD lengkap dengan pencegahan nama kitab ganda.
- **Jadwal**: CRUD dengan validasi jam selesai > jam mulai dan pencegahan bentrok kelas/ustadz pada jam yang sama.
- **Cetak & Ekspor Jadwal**: filter per hari dan per kelas, siap dicetak atau disimpan sebagai PDF dari browser, serta ekspor Excel.
- **Laporan Santri**: ringkasan statistik, cetak, ekspor PDF, dan ekspor Excel.
- **Log**: riwayat login (nama + email) dan riwayat perubahan data santri, dengan filter rentang tanggal, status, dan kata kunci.
- **Manajemen User**: khusus Admin, termasuk edit profil sendiri.
- **Tentang**: halaman informasi aplikasi dan pondok.
- Tampilan responsif (Bootstrap 5, Bootstrap Icons, DataTables, Chart.js).

## Kebutuhan Sistem

- PHP **8.1+** (diuji pada PHP 8.2) dengan ekstensi `mysqli`, `mbstring`, `intl`, `json`.
- MySQL **8.x** (atau MariaDB yang kompatibel).
- Apache dengan `mod_rewrite` aktif (Laragon/XAMPP/WAMP).
- Browser modern (Chrome, Edge, Firefox).

## Struktur Penting

```
app/                          Kode aplikasi (controller, model, view)
app/Views/errors/html/        Halaman error, termasuk 404 kustom
public/                       Document root (index.php, assets)
database/manajemen_pesantren.sql   Dump struktur + data database
writable/                     Cache, log, session (harus bisa ditulis)
.env                          Konfigurasi environment & database
```

## Instalasi

1. **Letakkan folder proyek** di dalam `htdocs`/`www`. Nama folder bebas
   (contoh: `manajemen_pesantren`). `baseURL` dideteksi otomatis, jadi tidak perlu
   diubah saat nama folder berbeda.

2. **Siapkan database**:

   Lewat phpMyAdmin:
   - Buat database baru bernama `manajemen_pesantren` (collation `utf8mb4_0900_ai_ci`).
   - Pilih database tersebut, lalu **Import** file `database/manajemen_pesantren.sql`.

   Lewat terminal:

   ```bash
   mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS manajemen_pesantren CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;"
   mysql -u root -p manajemen_pesantren < database/manajemen_pesantren.sql
   ```

3. **Atur `.env`** (jika belum ada, salin dari file `env`):

   ```ini
   CI_ENVIRONMENT = development

   database.default.hostname = localhost
   database.default.database = manajemen_pesantren
   database.default.username = root
   database.default.password =
   database.default.DBDriver = MySQLi
   database.default.port = 3306
   ```

   `app.baseURL` tidak perlu diisi karena dideteksi otomatis dari request.
   Untuk presentasi, `CI_ENVIRONMENT = development` menampilkan pesan error yang
   detail. Saat aplikasi benar-benar dipakai, ganti menjadi `production`.

4. **Pastikan folder `writable/` dapat ditulis** oleh web server.

5. **Buka aplikasi**:

   ```
   http://localhost/<nama-folder>/public/
   ```

## Akun Demo

| Role     | Email                 | Password    |
| -------- | --------------------- | ----------- |
| Admin    | `demo@simastren.local` | `Demo12345` |
| Operator | `izamgl@gmail.com`     | akun pemilik |

Akun lama `admin@pesantren.com` juga tersedia. Jika password-nya lupa, login
menggunakan akun demo Admin, buka menu **User**, pilih user tersebut, lalu isi
password baru.

> **Penting:** hapus atau ganti password akun demo sebelum aplikasi dipakai di
> lingkungan publik.

## Catatan Penggunaan

- **Cetak, PDF, dan ekspor**: buka halaman terkait, klik tombol **Cetak / Simpan PDF**,
  lalu pada dialog cetak pilih printer atau **Save as PDF**. Halaman cetak dibuat
  mandiri (CSS inline, tanpa CDN) sehingga hasilnya konsisten. Jadwal dan laporan
  santri juga dapat diekspor ke Excel.
- **Tampilan aplikasi** (tabel, filter, grafik) memakai library dari CDN, sehingga
  membutuhkan koneksi internet. Halaman cetak tetap dapat dibuka tanpa internet.
- **Registrasi publik ditutup**: akun baru hanya dibuat oleh Admin melalui menu **User**.
- **Keamanan login**: 5 kali gagal login untuk email yang sama memblokir sementara
  selama 15 menit.
- **Zona waktu** aplikasi diset `Asia/Jakarta` agar jadwal "hari ini" dan tanggal cetak
  mengikuti WIB.
- **Log login** menampilkan nama dan email pengguna (tanpa alamat IP) dengan filter
  rentang tanggal, status, dan kata kunci. Log perubahan santri mencatat aktivitas
  tambah/ubah/hapus.
- **NIS** wajib diisi dan unik, **NIK** unik dan harus 16 digit. **ID Kelas** boleh
  dikosongkan dan akan dibuat otomatis.

## Troubleshooting

| Masalah | Solusi |
| --- | --- |
| Halaman 404 / link rusak | Pastikan `mod_rewrite` Apache aktif dan akses melalui folder `public/`. |
| `Unable to connect to the database` | MySQL belum berjalan atau kredensial di `.env` salah. |
| Tampilan tanpa CSS/JS | Tidak ada koneksi internet (library memakai CDN) atau cache browser; lakukan hard refresh. |
| Error "writable" | Beri izin tulis pada folder `writable/`. |
| Halaman error setelah login | Kosongkan cache browser, lalu pastikan aset `?v=` termuat (hard refresh). |

## Lisensi

Aplikasi ini dibangun di atas [CodeIgniter 4](https://codeigniter.com) (lisensi MIT)
dan dibuat untuk keperluan tugas/skripsi. Silakan sesuaikan isi halaman **Tentang**
dan identitas pondok sebelum digunakan.
