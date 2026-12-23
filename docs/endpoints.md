# Dokumentasi Endpoint API FlipPlay

Base URL: `http://127.0.0.1:8000/api`

## Ringkasan

| Method | Endpoint        | Auth | Role        | Deskripsi                          |
|--------|-----------------|------|-------------|------------------------------------|
| POST   | /auth/register  | -    | -           | Registrasi user baru (role=user)   |
| POST   | /auth/login     | -    | -           | Login, mengembalikan token JWT     |
| GET    | /auth/me        | ✓    | user/creator| Profil user yang login             |
| POST   | /auth/logout    | ✓    | user/creator| Logout, token jadi tidak valid     |
| GET    | /media          | -    | -           | Daftar semua media (publik)        |
| GET    | /media/{media}  | -    | -           | Detail satu media                  |
| POST   | /media          | ✓    | creator     | Tambah media (form-data)           |
| PATCH  | /media/{media}  | ✓    | creator     | Update media (form-data)           |
| DELETE | /media/{media}  | ✓    | creator     | Hapus media                        |

Keterangan:
- Auth `-` = publik (boleh tanpa token)
- Auth `✓` = perlu header `Authorization: Bearer <token>`
- Semua endpoint menerima/mengembalikan JSON (`Accept: application/json`)

---

## 1. POST /api/auth/register

Mendaftarkan user baru. Role otomatis `user`.

Body (JSON):
```json
{
  "name": "Jeno",
  "email": "jeno@example.com",
  "password": "password123"
}