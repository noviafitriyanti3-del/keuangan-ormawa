# Keuangan Ormawa

**Sistem Informasi Pengelolaan Keuangan Organisasi Mahasiswa**

Keuangan Ormawa adalah aplikasi web untuk membantu organisasi mahasiswa (ormawa) mencatat dan memantau keuangannya. Semua catatan pemasukan, pengeluaran, kas, dan laporan disimpan dalam satu sistem, sehingga pengurus tidak perlu lagi mencatat secara manual di buku atau lembar kerja yang terpisah-pisah.

## Tentang Proyek

Proyek ini dikerjakan guna memenuhi tugas mata kuliah **Proyek Perangkat Lunak**.

**Tim Pengembang**

| No | Nama | NIM | Peran dalam Tim |
|---|---|---|---|
| 1 | [Minawati Prasetyaningsih] | [12241981] |
| 2 | [Alif Febriansyah] | [12241983] |
| 3 | [Rendi Krisdian] | [12241986] |
| 4 | [Shofi Nur Sabrina] | [12241987] |
| 5 | [Novia Fitriyanti] | [12241990] |


**Dosen Pengampu:** [Wahyu Widodo, S.Kom., M.Kom.]

**Program Studi / Kampus:** [Informatika / STMIK El Rahma Yogyakarta]

---

## Latar Belakang dan Tujuan

Pencatatan keuangan di organisasi mahasiswa sering dilakukan secara manual. Cara ini mudah salah catat, sulit dilacak, dan memakan waktu saat harus menyusun laporan. Aplikasi ini dibuat untuk:

- mencatat keuangan organisasi secara rapi dan terpusat,
- memudahkan pengurus melihat kondisi kas kapan saja,
- membuat laporan keuangan dengan cepat dan dapat diunduh dalam bentuk PDF,
- mengatur siapa saja yang boleh memakai sistem sesuai perannya.

## Fitur Utama

| Fitur | Penjelasan |
|---|---|
| Login dan Profil | Pengguna masuk dengan email dan password, serta dapat mengubah data profilnya sendiri. |
| Dashboard | Halaman awal yang menampilkan ringkasan kondisi keuangan organisasi. |
| Transaksi | Mencatat uang masuk (pemasukan) dan uang keluar (pengeluaran), lengkap dengan detail setiap transaksi. |
| Kas | Mengelola data kas organisasi sebagai tempat penyimpanan dana. |
| Kategori | Mengelompokkan transaksi, misalnya iuran, konsumsi, atau perlengkapan, agar mudah dirangkum. |
| Laporan Keuangan | Menampilkan laporan keuangan beserta riwayatnya, dan dapat diunduh sebagai file PDF. |
| Notifikasi | Pemberitahuan di dalam aplikasi yang dapat ditandai sudah dibaca satu per satu atau sekaligus, dan dapat dihapus. |
| Manajemen Anggota | Menambah akun, mengubah data, mengatur peran, serta mengaktifkan atau menonaktifkan akun pengguna. Fitur ini khusus untuk Admin. |

## Peran Pengguna

Aplikasi memiliki tiga peran:

| Peran | Gambaran Tugas |
|---|---|
| **Admin** | Mengelola akun pengguna dan pengaturan aplikasi. Hanya Admin yang dapat membuka halaman Manajemen Anggota. |
| **Bendahara** | Mengelola data keuangan organisasi. |
| **Anggota** | Pengguna biasa dengan akses terbatas. |

Akun yang dinonaktifkan oleh Admin tidak dapat masuk ke dalam sistem.

## Data yang Dikelola

Aplikasi menyimpan data dalam beberapa tabel utama:

| Data | Isi |
|---|---|
| Pengguna | Nama, email, password (disimpan dalam bentuk terenkripsi), peran, dan status aktif |
| Kategori | Kelompok jenis transaksi |
| Kegiatan | Kegiatan organisasi yang berkaitan dengan keuangan |
| Kas | Data kas organisasi |
| Transaksi | Catatan pemasukan dan pengeluaran |
| Laporan | Hasil rekap keuangan, termasuk saldo awal dan kas yang dilaporkan |
| Notifikasi | Pesan pemberitahuan untuk pengguna beserta jenisnya |

## Teknologi

| Bagian | Teknologi |
|---|---|
| Bahasa pemrograman | PHP 8.1 atau lebih baru |
| Framework | Laravel 10 |
| Database | MySQL |
| Tampilan | Blade, Tailwind CSS, dan Alpine.js |
| Pengelola aset tampilan | Vite |
| Pembuat PDF | DomPDF |
| Login dan autentikasi | Laravel Breeze |
| Pengujian | PHPUnit |

## Struktur Proyek

| Folder | Isi |
|---|---|
| `app/Http/Controllers` | Pengatur alur setiap halaman, misalnya transaksi, kas, laporan, dan anggota |
| `app/Models` | Model data: Kas, Kategori, Kegiatan, Transaksi, Laporan, Notifikasi, dan User |
| `app/Services` | Layanan tambahan, misalnya pengiriman notifikasi |
| `database/migrations` | Rancangan tabel database |
| `resources/views` | Tampilan halaman |
| `routes/web.php` | Daftar alamat halaman aplikasi |
| `tests` | File pengujian otomatis |
| `docs` | Dokumen pendukung, seperti skenario pengujian |

## Pengujian

Modul Manajemen Anggota sudah dilengkapi pengujian, yang mencakup:

- tambah, ubah, dan validasi data pengguna,
- pengaktifan dan penonaktifan akun,
- pembatasan hak akses berdasarkan peran,
- penolakan login untuk akun yang dinonaktifkan.

Daftar skenario pengujian manual tersedia di folder `docs`, sedangkan pengujian otomatisnya ada di `tests/Feature/AnggotaTest.php`.
