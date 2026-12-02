# Sistem Pelayanan BPS Kota Tasikmalaya

Repositori ini berisi tiga aplikasi PHP/MySQL yang berada di bawah satu document root XAMPP. Folder `Tombol` adalah portal navigasi untuk SABUTA dan SAKUMIT.

## Isi repositori

| Folder | Aplikasi | Kegunaan |
| --- | --- | --- |
| `aplikasi-antrian-berbasis-web-master/` | Aplikasi antrean | Membuat nomor antrean, memanggil antrean di loket, dan menampilkan nomor yang sedang dilayani. |
| `sabuta/` | SABUTA — Sistem Aplikasi Buku Tamu | Mencatat kunjungan pengunjung umum, termasuk keperluan dan data kunjungan. |
| `sakumit/` | SAKUMIT — Sistem Aplikasi Kunjungan Mitra | Mencatat kunjungan mitra BPS. Formulir mencari data mitra menggunakan NIK sebelum menyimpan kunjungan. |
| `Tombol/` | Portal Layanan Statistik | Halaman menu yang menautkan ke SABUTA dan SAKUMIT. |

Ketiganya aplikasi terpisah, bukan satu aplikasi dengan satu alur data. Aplikasi antrean menggunakan tabel `tbl_antrian`; SABUTA menyimpan tamu pada tabel `tamu`; SAKUMIT menghubungkan data `mitra` dengan catatan `kunjungan_mitra`.

## Menjalankan di XAMPP

1. Salin atau clone repositori ke `C:\xampp\htdocs\aplikasi-antrian-berbasis-web-master`.
2. Jalankan Apache dan MySQL dari XAMPP.
3. Siapkan database:
   - Buat database `db_antrian`, lalu impor `aplikasi-antrian-berbasis-web-master/database/db_antrian.sql`.
   - Buat database `3278_sabuta`, lalu impor schema tanpa data di `sabuta/database/3278_sabuta_schema.sql`. SABUTA dan SAKUMIT pada konfigurasi lokal menggunakan database ini.
4. Buat konfigurasi lokal SABUTA dan SAKUMIT dengan menyalin file contoh:
   - `sabuta/koneksi.example.php` menjadi `sabuta/koneksi.php`.
   - `sakumit/koneksi.example.php` menjadi `sakumit/koneksi.php`.
   Sesuaikan host, nama pengguna, kata sandi, dan nama database di masing-masing file.
5. Di folder `sabuta`, jalankan `composer install` agar dependensi PHP yang diperlukan tersedia.
6. Buka halaman aplikasi:
   - Antrean: `http://localhost/aplikasi-antrian-berbasis-web-master/aplikasi-antrian-berbasis-web-master/`
   - SABUTA: `http://localhost/aplikasi-antrian-berbasis-web-master/sabuta/`
   - SAKUMIT: `http://localhost/aplikasi-antrian-berbasis-web-master/sakumit/`
   - Portal: `http://localhost/aplikasi-antrian-berbasis-web-master/Tombol/`

Schema SABUTA/SAKUMIT di repositori hanya berisi struktur tabel. Data tamu dan mitra tidak disertakan. Untuk memakai pencarian NIK di SAKUMIT, isi tabel `mitra` dari sumber data yang berwenang.

## Konfigurasi dan data lokal

- File `koneksi.php` untuk SABUTA dan SAKUMIT tidak disimpan di Git. Gunakan file contoh dan isi kredensial lokal.
- Dump database penuh, foto dalam folder `upload`, file log, `vendor`, dan `node_modules` diabaikan oleh Git.
- Dump lokal lama berisi data kunjungan; jangan menambahkannya ke repositori. Gunakan hanya schema tanpa data.
- Beberapa tautan navigasi pada source masih diarahkan ke alamat jaringan BPS. Perbarui ke jalur relatif bila aplikasi dijalankan di luar jaringan tersebut.

## Catatan aplikasi antrean

Aplikasi antrean membaca database bernama `db_antrian`. Jika halaman menampilkan `Unknown database 'db_antrian'`, buat database tersebut dan impor schema yang tersedia. Konfigurasi koneksi berada di `aplikasi-antrian-berbasis-web-master/config/database.php`.
