# FlipPlay API (Backend)

REST API untuk aplikasi FlipPlay (streaming anime, drama, manga, light novel) menggunakan Laravel 12, JWT Authentication, dan role-based access control (creator / user).

## Fitur

- Autentikasi JWT (`register`, `login`, `logout`, `me`)
- Role: `user` (default) dan `creator`
- Creator Studio (CRUD Media)
- File upload thumbnail (disk `public`)
- CORS untuk frontend lokal

## Teknologi

- Laravel 12
- PHP 8.2+
- MySQL
- `php-open-source-saver/jwt-auth`

## Cara Menjalankan

### 1. Prasyarat

- PHP 8.2+
- Composer
- MySQL (Laragon / XAMPP)
- Node.js tidak wajib (hanya jika ingin build asset, saat ini tidak dipakai)

### 2. Clone & Install

```bash
git clone <url-repo-backend> flipplay-api
cd flipplay-api
composer install