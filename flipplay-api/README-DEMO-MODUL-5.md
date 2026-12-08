# FlipPlay API — Demo Modul 5

Project ini melanjutkan backend FlipPlay dari Demo Modul 4 (Laravel 12). Fitur tambahan:
- JWT Authentication: register, login, logout, dan `GET /api/me`.
- Role-based authorization: `user` dan `creator`.
- Middleware `auth:api` dan `role:creator`.
- Creator Studio CRUD pada `/api/creator/media`.
- Upload cover media ke public storage.
- CORS untuk frontend pada origin berbeda.
- Postman collection untuk pengujian.

## 1. Instalasi

Pastikan PHP 8.2+, Composer, dan MySQL/MariaDB aktif.

```powershell
composer update tymon/jwt-auth -W
Copy-Item .env.example .env
php artisan key:generate
php artisan vendor:publish --provider="Tymon\JWTAuth\Providers\LaravelServiceProvider"
php artisan jwt:secret
```

Atur `.env` sesuai database MySQL yang digunakan. Jika melanjutkan database Modul 4, gunakan nama database yang sama. Jangan menjalankan `migrate:fresh`.

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database_modul4
DB_USERNAME=root
DB_PASSWORD=
APP_URL=http://127.0.0.1:8000
FILESYSTEM_DISK=public
```

Lalu jalankan:

```powershell
php artisan config:clear
php artisan migrate
php artisan db:seed
php artisan storage:link
php artisan route:clear
php artisan route:list --path=api
php artisan serve
```

`migrate` hanya menjalankan migration baru. Seeder menggunakan `firstOrCreate`, jadi media contoh tidak dibuat berulang. Jika tabel `users` sudah ada dari Modul 4, migration kompatibilitas tidak akan membuat ulang tabel tersebut.

## 2. Akun demo

Seeder membuat dua akun demo:

| Role | Email | Password |
|---|---|---|
| user (akun Modul 4) | `demo@flipplay.test` | `password` |
| creator (akun demo baru) | `creator@flipplay.test` | `password123` |

Registrasi publik selalu menghasilkan role `user`. Role `creator` hanya disediakan melalui seeder atau perubahan database oleh pengelola. Jangan menerima `role` dari payload register.

## 3. Endpoint

### Public
- `POST /api/auth/register`
- `POST /api/auth/login`
- `GET /api/media`
- `GET /api/media/{media}`

### Authenticated (Bearer JWT)
- `GET /api/me`
- `POST /api/auth/logout`
- `GET /api/users/{user}/collection`
- `POST /api/users/{user}/collection/{media}`
- `DELETE /api/users/{user}/collection/{media}`

### Creator only (Bearer JWT + role creator)
- `GET /api/creator/media`
- `POST /api/creator/media`
- `GET /api/creator/media/{media}`
- `PUT/PATCH /api/creator/media/{media}`
- `DELETE /api/creator/media/{media}`

Creator Studio hanya dapat diakses oleh akun role `creator`. Pengguna biasa akan menerima `403 Forbidden`, dan request tanpa token menerima `401 Unauthorized`.

## 4. Upload cover

Creator mengirim `POST /api/creator/media` dengan Body `form-data`:
- `title` (Text)
- `type` (Text: Anime/Drama/Manga/Light Novel)
- `genre` (Text, optional)
- `description` (Text, optional)
- `release_year` (Text, optional)
- `cover` (File, optional)

Format file: JPG/JPEG/PNG/WEBP. Ukuran maksimal 2 MB. File disimpan ke `storage/app/public/media-covers`. Jalankan `php artisan storage:link`; API mengembalikan URL publik di field `cover_url`.

## 5. Postman

Import file `postman/FlipPlay-Modul-5-Demo.postman_collection.json`.

Urutan yang disarankan:
1. Register user (opsional, bisa memakai akun seeder).
2. Login as User.
3. Me (User).
4. User tries Creator Studio — expected 403.
5. Login as Creator.
6. Creator Studio: List Media.
7. Create Media + Cover.
8. Show, Update, Delete Media.
9. Public Catalog.
10. User Collection (gunakan token user).
11. Logout.

Postman menyimpan token ke collection variables `userToken` dan `creatorToken` secara otomatis setelah login yang sesuai.

## 6. Catatan keamanan dan database

- Jangan commit `.env` atau membagikan `JWT_SECRET`.
- Jangan gunakan `migrate:fresh` pada database Modul 4 karena akan menghapus data.
- Ganti `DB_DATABASE` pada `.env` dengan database yang memang berisi data FlipPlay Modul 4.
- Untuk frontend berbeda origin, sesuaikan `CORS_ALLOWED_ORIGINS` di `.env`.
