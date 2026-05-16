# Courier Management API

Technical test pengerjaan REST API menggunakan Laravel 12.

## Fitur

- CRUD Courier (index, show, store, update, destroy)
- Pagination (default 15 items)
- Search berdasarkan nama (fleksibel multiple keywords)
- Filter berdasarkan level (multiple levels support)
- Sorting berdasarkan nama (default ASC) dan tanggal daftar (ASC/DESC)
- REST API JSON Response yang konsisten
- Form Request Validation
- Feature Tests

## Requirement

- PHP ^8.2
- Composer
- SQLite (atau database lain yang didukung Laravel)

## Instalasi

1. Clone repository:
   ```bash
   git clone <repository-url>
   cd gradin_surabaya
   ```

2. Install dependensi:
   ```bash
   composer install
   ```

3. Setup environment file:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Setup database (menggunakan SQLite):
   Pastikan file database ada (default Laravel sudah membuatnya jika menggunakan perintah `composer create-project` atau `php artisan install:api`):
   ```bash
   touch database/database.sqlite
   ```
   Lalu jalankan migration:
   ```bash
   php artisan migrate
   ```

## Menjalankan Aplikasi

Jalankan local server:
```bash
php artisan serve
```
API akan dapat diakses di `http://localhost:8000/api`.

## Menjalankan Test

Untuk memastikan semua fitur berjalan dengan benar, jalankan perintah:
```bash
php artisan test
```

## List Endpoint

| Method | Endpoint | Deskripsi |
| --- | --- | --- |
| GET | `/api/couriers` | List semua courier (dengan pagination, search, filter, sort) |
| GET | `/api/couriers/{id}` | Detail satu courier |
| POST | `/api/couriers` | Tambah courier baru |
| PUT/PATCH | `/api/couriers/{id}` | Update data courier |
| DELETE | `/api/couriers/{id}` | Hapus courier |

### Parameter Endpoint Index (`GET /api/couriers`)

- `page`: Nomor halaman (integer).
- `search`: Keyword pencarian nama (string, contoh: `?search=budi+agung`).
- `level`: Filter level (comma separated, contoh: `?level=2,3`).
- `sort`: Sorting data (pilihan: `name`, `registered_at`, `-registered_at` untuk descending).
- `per_page`: Jumlah data per halaman (default 15).

## Struktur Project

- **Controller**: `app/Http/Controllers/Api/CourierController.php` (menghandle request masuk).
- **Service**: `app/Services/CourierService.php` (menghandle business logic dan query).
- **Request**: `app/Http/Requests/StoreCourierRequest.php` & `UpdateCourierRequest.php` (validasi).
- **Resource**: `app/Http/Resources/CourierResource.php` (format response JSON).
- **Test**: `tests/Feature/CourierApiTest.php` (automated testing).
