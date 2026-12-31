# Amba Cafe Shop

## Identitas

- Nama: Muhammad Ziad Pahlevi
- NIM: 3042026023
- Kelas: 1A

## Cara instalasi

1. Install dan buka Laragon, lalu klik **Start All** agar Apache dan MySQL berjalan.
2. Letakkan folder project di `C:\laragon\www`, atau buka terminal di folder project dan jalankan `php -S localhost:8000`. Jika memakai server PHP bawaan, biarkan terminal tetap terbuka.
3. Buat database bernama `amba_cafe` di phpMyAdmin, lalu import file `database/amba_cafe.sql`.
4. Dari terminal di folder project, jalankan `php database/buat-admin.php` sekali. Masukkan nama, email, dan password admin saat diminta.
5. Buka `http://localhost:8000/admin/login.php` jika menggunakan server PHP bawaan.

## Skema database

### Tabel `produk`

| Kolom | Tipe |
|---|---|
| id | INT, AUTO_INCREMENT, PRIMARY KEY |
| nama | VARCHAR(100), NOT NULL |
| kategori | VARCHAR(50), NOT NULL |
| harga | INT, NOT NULL |
| stok | INT, NOT NULL, DEFAULT 0 |
| status | VARCHAR(20), NOT NULL, DEFAULT 'Tersedia' |
| gambar | VARCHAR(500), NULL |
| tagline | VARCHAR(255), NULL |
| deskripsi | TEXT, NULL |

### Tabel `admin`

| Kolom | Tipe |
|---|---|
| id | INT, AUTO_INCREMENT, PRIMARY KEY |
| nama | VARCHAR(100), NOT NULL |
| email | VARCHAR(150), NOT NULL, UNIQUE |
| password_hash | VARCHAR(255), NOT NULL |
| created_at | TIMESTAMP, DEFAULT CURRENT_TIMESTAMP |

