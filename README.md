# Dompet Mahasiswa: Catatan Pemasukan dan Pengeluaran

Aplikasi web untuk mencatat uang masuk dan keluar mahasiswa, lengkap dengan dashboard, grafik, dan sisa saldo.

Proyek UAS Pemrograman CMS, Program Studi Pendidikan Informatika, Universitas Trunojoyo Madura, Gasal 2026/2027.

| | |
|---|---|
| Nama | [Achmad Arif Akbar Maulidi] |
| NIM | [240631100096] |
| Kelas | [5C] |
| Dosen | Krisna Raditya Pratama, M.Pd. |
| Tema | Aplikasi Pencatatan Pengeluaran Mahasiswa (ditambah pemasukan) |

Repositori: [isi link GitHub]

## Tampilan Aplikasi

![Tampilan Dompet Mahasiswa](dashboard.png)

## Latar Belakang

Uang bulanan mahasiswa sering habis tanpa diketahui ke mana perginya. Dengan mencatat setiap pemasukan dan pengeluaran, sisa uang dan pola belanja bisa dipantau.

## Teknologi

- CodeIgniter 3.1.13 (pola MVC)
- PHP dan MySQL/MariaDB (XAMPP)
- Bootstrap 5.3 dan Chart.js (CDN)

## Fitur

**Fitur wajib sesuai soal UAS**

- Halaman utama berisi nama aplikasi dan dashboard
- **Create**: form tambah transaksi
- **Read**: daftar transaksi dari MySQL, urut dari tanggal terbaru
- **Update**: form ubah dengan data lama terisi otomatis
- **Delete**: konfirmasi sebelum data dihapus
- Validasi: semua kolom wajib diisi, nominal harus lebih dari 0
- Pesan sukses setelah data ditambah, diubah, atau dihapus
- Tampilan responsif dengan Bootstrap
- Struktur kode mengikuti pola MVC CodeIgniter 3

**Fitur tambahan**

- Pencatatan pemasukan dan perhitungan saldo
- Kartu rekap hari ini, bulan ini, tahun ini, dan seluruhnya
- Grafik keuangan per bulan dan per tahun

## Struktur Tabel

Database `db_dompet`, tabel `transaksi`

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT, AUTO_INCREMENT | Primary key |
| tanggal | DATE | Tanggal transaksi |
| jenis | ENUM | pemasukan / pengeluaran |
| kategori | VARCHAR(50) | Kategori |
| keterangan | VARCHAR(150) | Catatan |
| nominal | INT UNSIGNED | Jumlah rupiah |

## Struktur Folder (bagian yang dibuat)

```
NIM_Nama_DompetMahasiswa/
├── application/
│   ├── config/                  # config, database, autoload, routes
│   ├── controllers/Transaksi.php
│   ├── models/Transaksi_model.php
│   └── views/
│       ├── template/            # header.php, footer.php
│       └── transaksi/           # index.php, form.php
├── system/                      # inti CodeIgniter 3
├── db_dompet.sql
├── index.php
└── README.md
```

## Instalasi

1. Unduh repositori, lalu ekstrak ke `C:\xampp\htdocs\NIM_Nama_DompetMahasiswa`.
2. Jalankan Apache dan MySQL di XAMPP.
3. Buka phpMyAdmin, lalu import `db_dompet.sql` (database dibuat otomatis).
4. Cek `application/config/database.php` (bawaan: user `root`, tanpa password).
5. Cek `base_url` di bagian bawah `application/config/config.php`:
   `http://localhost/NIM_Nama_DompetMahasiswa/`
6. Buka alamat tersebut di browser. Internet diperlukan untuk Bootstrap dan Chart.js.

### URL Penting

Semua diawali `http://localhost/NIM_Nama_DompetMahasiswa/`

| Halaman | Lanjutan URL |
|---|---|
| Dashboard dan daftar | (kosong) |
| Tambah transaksi | `index.php/transaksi/tambah` |
| Ubah transaksi | `index.php/transaksi/edit/{id}` |
| Hapus transaksi | `index.php/transaksi/hapus/{id}` (lewat tombol) |

## Alur MVC (contoh: tambah data)

1. Pengguna membuka halaman tambah, lalu Controller `tambah()` menampilkan View `form.php`.
2. Setelah form dikirim, `validasi()` memeriksa isian.
3. Jika tidak valid, form tampil lagi dengan pesan kesalahan.
4. Jika valid, Model `tambah()` menyimpan data ke MySQL.
5. Controller membuat pesan sukses dan kembali ke dashboard.

## Pengujian

| No | Skenario | Hasil yang diharapkan | Status |
|---|---|---|---|
| 1 | Buka halaman utama | Dashboard dan data tampil | [ ] |
| 2 | Simpan form kosong | Muncul pesan wajib diisi | [ ] |
| 3 | Tambah data lengkap | Data tersimpan, ada pesan sukses | [ ] |
| 4 | Ubah data | Perubahan tersimpan | [ ] |
| 5 | Hapus lalu pilih Batal | Data tetap ada | [ ] |
| 6 | Hapus lalu pilih OK | Data terhapus | [ ] |
| 7 | Buka di layar ponsel | Tampilan menyesuaikan | [ ] |

## Sumber dan Bantuan

- CodeIgniter 3, Bootstrap 5.3, Chart.js
- Bantuan AI: kode, tampilan, dan README disusun dengan bantuan Claude (Anthropic).
- Data pada `db_dompet.sql` adalah data contoh.
