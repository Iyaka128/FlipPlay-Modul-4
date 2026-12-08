# Upload FlipPlay Modul 5 ke GitHub

Branch tujuan: `modul-5-demo` (sudah dibuat di repository).

1. Ekstrak ZIP ini.
2. Buka PowerShell pada folder hasil ekstraksi.
3. Jika diperlukan, jalankan: `Set-ExecutionPolicy -Scope Process -ExecutionPolicy Bypass`
4. Jalankan: `./PUSH-TO-GITHUB.ps1`
5. Pastikan Git for Windows tersedia dan akun GitHub sudah terautentikasi melalui Git Credential Manager.

Script meng-clone branch `modul-5-demo` ke folder sementara, mengganti hanya folder `flipplay-api/`, lalu commit dan push. Branch `main` tidak diubah. File `.env`, `vendor/`, `node_modules/`, cache runtime, dan database SQLite lokal tidak ikut diunggah. File `.env.example`, source code, migration, seeder, Postman collection, README, serta aset cover publik yang ada di proyek disertakan.
