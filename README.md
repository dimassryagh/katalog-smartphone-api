# Katalog Smartphone API

**Mahasiswa:** Dimas Surya Anugrah  
**Studi kasus:** Katalog Smartphone

API REST untuk melihat dan mengelola katalog smartphone dengan atribut `brand`, `model`, dan `storage` (kapasitas penyimpanan dalam GB). Autentikasi menggunakan Laravel Sanctum.

## Teknologi

- PHP 8.3+
- Laravel 13
- Laravel Sanctum
- SQLite (konfigurasi lokal bawaan)
- Postman Collection v2.1

## Menjalankan secara lokal

Pastikan PHP, Composer, dan ekstensi PHP yang dibutuhkan Laravel tersedia.

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
if (-not (Test-Path database\database.sqlite)) { New-Item database\database.sqlite -ItemType File }
php artisan migrate --seed
php artisan serve
```

Server berjalan di `http://127.0.0.1:8000`. Untuk database selain SQLite, sesuaikan konfigurasi koneksi di `.env` lokal. Jangan commit file `.env`.

Seeder menyediakan lima smartphone contoh. Registrasi pengguna dilakukan melalui endpoint `/api/register`; tidak ada akun atau kredensial bawaan.

## Endpoint API

Semua endpoint memiliki prefix `/api`. Endpoint protected menggunakan header `Authorization: Bearer <token>` dari hasil register atau login.

| Method | Endpoint | Hak akses | Keterangan |
|---|---|---|---|
| POST | `/api/register` | Public | Registrasi pengguna |
| POST | `/api/login` | Public | Login dan membuat token Sanctum |
| GET | `/api/profile` | Protected | Melihat profil pengguna aktif |
| POST | `/api/logout` | Protected | Menghapus token aktif |
| GET | `/api/smartphones` | Public | Melihat semua smartphone |
| GET | `/api/smartphones/{id}` | Public | Melihat detail smartphone |
| POST | `/api/smartphones` | Protected | Membuat smartphone |
| PUT | `/api/smartphones/{id}` | Protected | Mengganti semua atribut smartphone |
| PATCH | `/api/smartphones/{id}` | Protected | Memperbarui sebagian atribut smartphone |
| DELETE | `/api/smartphones/{id}` | Protected | Menghapus smartphone |

### Validasi dan status respons

- Register dan pembuatan smartphone yang berhasil: `201 Created`.
- Login, profile, daftar/detail, dan update yang berhasil: `200 OK`.
- Logout yang berhasil: `200 OK`.
- Delete yang berhasil: `204 No Content` (tanpa body).
- Kredensial login salah atau token tidak valid: `401 Unauthorized`.
- ID smartphone tidak ditemukan: `404 Not Found`.
- Input tidak valid: `422 Unprocessable Entity`.
- Error endpoint `/api/*` dikembalikan dalam format JSON.
- `brand` dan `model` wajib berupa string (maksimum 100 karakter). `storage` wajib berupa integer minimal 16.
- Register memerlukan `name`, `email`, `password` minimal 8 karakter, dan `password_confirmation`.
- PUT mewajibkan `brand`, `model`, dan `storage`; PATCH hanya memvalidasi atribut yang dikirim, tetapi atribut yang dikirim harus valid.

## Contoh request dan response

Contoh berikut hanya menggunakan data placeholder. Ganti `<token>` dengan token lokal yang diperoleh saat pengujian; jangan menyimpan token/password asli di dokumentasi atau repository.

### Register

```http
POST /api/register
Content-Type: application/json
Accept: application/json
```

```json
{
  "name": "Nama Pengguna",
  "email": "pengguna@example.test",
  "password": "<password-lokal>",
  "password_confirmation": "<password-lokal>"
}
```

Respons `201 Created` (token ditampilkan hanya sebagai placeholder):

```json
{
  "message": "Registrasi berhasil",
  "user": {
    "name": "Nama Pengguna",
    "email": "pengguna@example.test",
    "id": 1
  },
  "access_token": "<token-dari-server>",
  "token_type": "Bearer"
}
```

### Login

```http
POST /api/login
Content-Type: application/json
Accept: application/json
```

```json
{
  "email": "pengguna@example.test",
  "password": "<password-lokal>"
}
```

Respons `200 OK`:

```json
{
  "message": "Login berhasil",
  "access_token": "<token-dari-server>",
  "token_type": "Bearer"
}
```

### Membuat smartphone

```http
POST /api/smartphones
Authorization: Bearer <token>
Content-Type: application/json
Accept: application/json
```

```json
{
  "brand": "Contoh Brand",
  "model": "Contoh Model",
  "storage": 256
}
```

Respons `201 Created`:

```json
{
  "data": {
    "id": 1,
    "brand": "Contoh Brand",
    "model": "Contoh Model",
    "storage": 256,
    "created_at": "2026-01-01 10:00:00",
    "updated_at": "2026-01-01 10:00:00"
  }
}
```

### Contoh error validasi

```json
{
  "message": "The brand field is required.",
  "errors": {
    "brand": ["The brand field is required."]
  }
}
```

## Postman

Import [`postman/Katalog_Smartphone.postman_collection.json`](postman/Katalog_Smartphone.postman_collection.json) ke Postman. Variabel `base_url` sudah diset ke `http://127.0.0.1:8000/api`; variabel `token` sengaja kosong. Isi `token` di Postman setelah register/login untuk mencoba endpoint protected. Data contoh di collection bukan kredensial akun yang aktif.

## Bukti 18 skenario pengujian

Screenshot di bawah merupakan bukti yang tersedia saat pemeriksaan. Skenario nomor 7 belum memiliki bukti; satu gambar yang tidak teridentifikasi dipertahankan dengan nama aslinya dan tidak dipakai untuk mengklaim hasil pengujian.

| No. | Skenario | Expected | Bukti |
|---:|---|---:|---|
| 1 | Register berhasil | 201 | [Screenshot](screenshots/01_register_berhasil.png) |
| 2 | Register email duplikat | 422 | [Screenshot](screenshots/02_register_email_duplikat.png) |
| 3 | Login berhasil | 200 | [Screenshot](screenshots/03_login_berhasil.png) |
| 4 | Login password salah | 401 | [Screenshot](screenshots/04_login_password_salah.png) |
| 5 | Get all smartphones | 200 | [Screenshot](screenshots/05_get_all_smartphones.png) |
| 6 | Get detail smartphone | 200 | [Screenshot](screenshots/06_get_detail_smartphone.png) |
| 7 | Create tanpa token | 401 | Belum tersedia |
| 8 | Create dengan token | 201 | [Screenshot](screenshots/08_create_dengan_token.png) |
| 9 | Create data tidak valid | 422 | [Screenshot](screenshots/09_create_data_tidak_valid.png) |
| 10 | Update PUT smartphone | 200 | [Screenshot](screenshots/10_update_put_smartphone.png) |
| 11 | Update PATCH smartphone | 200 | [Screenshot](screenshots/11_update_patch_smartphone.png) |
| 12 | Get ID tidak tersedia | 404 | [Screenshot](screenshots/12_get_id_tidak_tersedia.png) |
| 13 | Delete smartphone | 204 | [Screenshot](screenshots/13_delete_smartphone.png) |
| 14 | Get data telah dihapus | 404 | [Screenshot](screenshots/14_get_data_telah_dihapus.png) |
| 15 | Profile token valid | 200 | [Screenshot](screenshots/15_profile_token_valid.png) |
| 16 | Profile token palsu | 401 | [Screenshot](screenshots/16_profile_token_palsu.png) |
| 17 | Logout | 200 | [Screenshot](screenshots/17_logout.png) |
| 18 | Profile setelah logout | 401 | [Screenshot](screenshots/18_profile_setelah_logout.png) |

> **Pemeriksaan keamanan bukti:** password pada bukti registrasi dan access token pada bukti register/login sudah disamarkan langsung pada gambar; file tidak dihapus. Jangan memasukkan kredensial asli ke screenshot atau mengunggah token yang pernah digunakan.

## Keamanan dan kesiapan Git

- `.env` sudah tercantum di `.gitignore`; file itu hanya untuk konfigurasi lokal. File SQLite lokal juga dikecualikan.
- Collection Postman menggunakan placeholder, dengan nilai `token` kosong.
- Repository ini belum memiliki metadata `.git` atau remote GitHub pada saat pemeriksaan. Inisialisasikan Git dan tambahkan remote milik Anda sebelum commit/push.

Setelah bukti screenshot dibersihkan dan remote GitHub ditentukan:

```powershell
git init
git add .
git status --short
git commit -m "Prepare Katalog Smartphone API submission"
git branch -M main
git remote add origin https://github.com/<username>/<repository>.git
git push -u origin main
```
