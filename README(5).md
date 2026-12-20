# Praktikum 12: Integrasi API dan Web Dinamis

Pengembangan lanjutan project **Lab10Web** (Praktikum 10–11). CRUD, template, routing, dan login tetap berjalan.

**Nama:** _isi_ | **NIM:** _isi_ | **Kelas:** _isi_

## Cara Menjalankan

1. Salin project ke `htdocs/Lab10Web` (XAMPP) atau `www/Lab10Web` (Laragon).
2. Jalankan Apache dan MySQL, lalu import database lewat phpMyAdmin.
3. Sesuaikan koneksi di `config.php`.
4. Buka `http://localhost/Lab10Web/` dan login.
5. Buka halaman demo API: `module/artikel/api-demo.php` (lewat route di `index.php`).

## Endpoint

Base URL: `http://localhost/Lab10Web/api/artikel.php`

| Method | Autentikasi | Fungsi |
|---|---|---|
| GET | Tidak | Ambil daftar artikel |
| POST | Wajib login (session) | Tambah artikel |

**GET** → `200`
```json
{ "success": true, "data": [ { "id": 1, "judul": "...", "isi": "..." } ] }
```

**POST** (`Content-Type: application/json`)
```json
{ "judul": "Judul", "isi": "Isi artikel" }
```
→ `201`
```json
{ "success": true, "message": "Artikel berhasil ditambahkan", "id": 3 }
```

| Status | Kondisi |
|---|---|
| 400 | Judul/isi kosong |
| 401 | POST tanpa login (JSON, bukan redirect) |
| 405 | Method tidak didukung |
| 500 | Kesalahan server (pesan umum) |

## Autentikasi dan Keamanan

- Endpoint POST memeriksa `$_SESSION['user']` (session Praktikum 11).
- Validasi input di server dan prepared statement.
- Detail error tidak dikirim ke client.
- Data ditampilkan dengan `textContent` (aman dari XSS).
- Belum ada token CSRF.

## Bukti Pengujian

| Skenario | Hasil | Screenshot |
|---|---|---|
| GET artikel (200) | _isi_ | `screenshots/get.png` |
| POST valid (201) | _isi_ | `screenshots/post-201.png` |
| POST tanpa login (401) | _isi_ | `screenshots/post-401.png` |
| POST input kosong (400) | _isi_ | `screenshots/post-400.png` |
| Data tersimpan di database | _isi_ | `screenshots/database.png` |
| Network tab | _isi_ | `screenshots/network.png` |

## Kendala dan Debugging

| Kendala | Solusi |
|---|---|
| _isi_ | _isi_ |
