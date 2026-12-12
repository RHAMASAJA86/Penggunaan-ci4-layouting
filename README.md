# Dokumentasi: SIAKAD dengan Login dan CRUD
<br>
<p align="center">
  <img src="public/images/HalamanBeranda.png" alt="Tampilan Halaman Beranda SIAKAD" width="700"><br>
  <em>Tampilan Halaman Beranda</em>
</p>
<br>
<p align="center">
  <img src="public/images/HalamanLogin.png" alt="Tampilan Halaman Beranda SIAKAD" width="700"><br>
  <em>Tampilan Halaman Login</em>
</p>
<br>
<p align="center">
  <img src="public/images/HalamanDataMahasiswa.png" alt="Tampilan Halaman Beranda SIAKAD" width="700"><br>
  <em>Tampilan Halaman Data Mahasiswa</em>
</p>
<br>
<p align="center">
  <img src="public/images/HalamanDataDosen.png" alt="Tampilan Halaman Beranda SIAKAD" width="700"><br>
  <em>Tampilan Halaman Data Dosen</em>
</p>
<br>
<p align="center">
  <img src="public/images/HalamanDataMataKuliah.png" alt="Tampilan Halaman Beranda SIAKAD" width="700"><br>
  <em>Tampilan Halaman Data Mata Kuliah</em>
</p>
<br>
<p align="center">
  <img src="public/images/HalamanTentang.png" alt="Tampilan Halaman Beranda SIAKAD" width="700"><br>
  <em>Tampilan Halaman Tentang</em>
</p>

## Ruang lingkup

Proyek ini menggunakan CodeIgniter 4 dan MySQL/MariaDB untuk mengelola data **mahasiswa, dosen, dan mata kuliah**. Fitur login menggunakan session untuk membatasi akses ke seluruh halaman daftar dan CRUD ketiga data tersebut. Pengguna yang belum login diarahkan ke halaman login.

Mahasiswa memakai NIM, nama, dan program studi dengan `id` otomatis; dosen memakai NIDN, nama, dan program studi; mata kuliah memakai kode, nama, dan jumlah SKS.

## Struktur fitur

- `app/Models/MahasiswaModel.php`, `DosenModel.php`, dan `MataKuliahModel.php` mengatur tabel `mahasiswa`, `dosen`, dan `matakuliah`, beserta primary key (`id`, `nidn`, `kode`) dan field yang boleh disimpan. `app/Models/UserModel.php` mengatur tabel `users`.
- Controller `Mahasiswa`, `Dosen`, dan `MataKuliah` menangani daftar, formulir tambah/edit, validasi, simpan, ubah, dan hapus.
- `app/Controllers/Auth.php` menangani login, verifikasi password dengan `password_verify()`, session pengguna, dan logout. Password akun harus disimpan sebagai hash `password_hash()`, bukan teks biasa.
- `app/Filters/AuthFilter.php` melindungi route mahasiswa, dosen, dan mata kuliah. Alias filter `auth` didaftarkan di `app/Config/Filters.php` dan digunakan di `app/Config/Routes.php`.
- Folder view `mahasiswa/`, `dosen/`, dan `matakuliah/` berisi halaman daftar dan formulir tambah/edit. Tampilan memakai layout bersama di `app/Views/layouts/main.php`.
- `app/Views/auth/login.php` menyediakan halaman login. Setelah login, halaman mahasiswa menampilkan nama pengguna dan tautan logout.
- `app/Config/Routes.php` mendaftarkan route login/logout serta route CRUD untuk ketiga data. Aksi yang mengubah data (simpan, ubah, hapus) menggunakan POST.
- `app/Config/Filters.php` mengaktifkan filter CSRF; semua formulir POST menyertakan token CSRF.
- `siakad_ci4.sql` berisi pembuatan database, struktur tabel termasuk `users`, dan data awal mahasiswa, dosen, serta mata kuliah.

## Menjalankan aplikasi

1. Import file `siakad_ci4.sql` melalui phpMyAdmin (tab **Import**). File ini membuat database `siakad_ci4` beserta tabel dan data awal. Jika diimpor ulang, tabel mahasiswa, dosen, dan mata kuliah akan di-reset ke data awal. Tabel `users` memakai `CREATE TABLE IF NOT EXISTS`, sehingga akun yang sudah ada tidak dihapus oleh perintah itu.
2. Sesuaikan konfigurasi koneksi database pada `.env` (hostname, database, username, password, dan port). Pada XAMPP bawaan, username biasanya `root` dengan password kosong.
3. Buat akun admin jika belum ada. Jalankan perintah berikut di terminal untuk menghasilkan hash password praktikum:

   ```sh
   php -r "echo password_hash('admin123', PASSWORD_DEFAULT), PHP_EOL;"
   ```

   Salin hash yang dihasilkan, lalu jalankan SQL berikut di phpMyAdmin. Ganti `HASH_HASIL_PERINTAH` dengan hash tersebut. Jika username `admin` sudah ada, langkah ini tidak perlu diulang.

   ```sql
   INSERT INTO users (nama, username, password)
   VALUES ('Administrator', 'admin', 'HASH_HASIL_PERINTAH');
   ```

4. Dari direktori proyek, jalankan `php spark serve`.
5. Buka `http://localhost:8080/login`, lalu masuk menggunakan username `admin` dan password `admin123`. Setelah login, pengguna diarahkan ke halaman mahasiswa. Gunakan tombol **Logout** untuk mengakhiri session.

## Alamat halaman

| Halaman | URL |
| --- | --- |
| Beranda | `http://localhost:8080/` |
| Login | `http://localhost:8080/login` |
| Mahasiswa (perlu login) | `http://localhost:8080/mahasiswa` |
| Dosen (perlu login) | `http://localhost:8080/dosen` |
| Mata Kuliah (perlu login) | `http://localhost:8080/mata-kuliah` |
| Tentang | `http://localhost:8080/tentang` |


## Catatan

Konfigurasi database pada `.env` perlu disesuaikan dengan komputer masing-masing. Akun `admin` dengan password `admin123` hanya untuk praktikum; gunakan password yang kuat untuk penggunaan nyata. Layanan MySQL/MariaDB harus aktif agar aplikasi dapat terhubung ke database.