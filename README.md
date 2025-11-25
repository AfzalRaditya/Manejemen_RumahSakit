# 🏥 SIM Rumah Sakit Sederhana (Data Pasien)

Proyek ini adalah aplikasi web sederhana berbasis PHP yang dirancang untuk memenuhi Tugas 2 Mata Kuliah Pemrograman Web (Semester Ganjil 2025/2026). Aplikasi ini berfungsi sebagai Sistem Informasi Manajemen (SIM) untuk mengelola **Data Pasien** dengan fungsionalitas CRUD lengkap.

## ✨ Fitur Utama

Aplikasi ini mengimplementasikan semua operasi CRUD dasar dan dilengkapi dengan fitur bonus keamanan dan fungsionalitas:

* **CREATE (Tambah Data):** Menambahkan data pasien baru (No. RM, Nama, Tgl Lahir, Alamat, Jenis Kelamin, No. Telepon).
* **READ (Tampilkan Data):** Menampilkan seluruh data pasien dalam format tabel (`index.php`).
* **UPDATE (Edit Data):** Memperbarui data pasien yang sudah ada.
* **DELETE (Hapus Data):** Menghapus data pasien dengan konfirmasi.
* **[BONUS] Pencarian Data:** Memungkinkan pencarian data pasien berdasarkan Nomor Rekam Medis (RM) atau Nama Pasien.
* **[BONUS] Keamanan:** Menggunakan konsep **Prepared Statement** (mysqli_stmt) di semua operasi tulis (Create, Update, Delete) untuk mencegah **SQL Injection**.
* **UI/UX:** Menggunakan **Bootstrap 5** untuk antarmuka pengguna yang responsif dan rapi.

## 🛠️ Persyaratan Sistem

Untuk menjalankan aplikasi ini di lokal:

1.  **Web Server:** Laragon / XAMPP / WAMP
2.  **Bahasa Pemrograman:** PHP (versi 7.x ke atas)
3.  **Database:** MySQL/MariaDB

## Petunjuk Instalasi

1.  **Kloning Repositori:**
    ```bash
    git clone [https://www.andarepository.com/](https://www.andarepository.com/)
    ```
2.  **Pindahkan ke Laragon:** Pindahkan folder `ManejemenRumahSakit` ke dalam direktori `C:\laragon\www`.
3.  **Konfigurasi Database:**
    * Buat database baru di MySQL (misalnya melalui HeidiSQL/phpMyAdmin) dengan nama: **`manajemenrumahsakit`**.
    * Jalankan *query* SQL untuk membuat tabel `pasien` (struktur tabel ada di catatan proyek).
4.  **Sesuaikan Koneksi:** Pastikan *file* `koneksi.php` sudah terhubung ke database `manajemenrumahsakit` dengan kredensial default Laragon (`user: root`, `password: kosong`).
5.  **Akses Aplikasi:** Buka *browser* dan akses URL: `http://manajemenrumahsakit.test`

## Anggota Kelompok

Proyek ini dikerjakan oleh kelompok:

| Nama Anggota | NIM |
| :--- | :--- |
| **Afzal Raditya Dharma** | 2023-236 |
| **Celvin Saputra** | 2023-216 |
| **Erik Putra Hernanda** | 2023-250 |
