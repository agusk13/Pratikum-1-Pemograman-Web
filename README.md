# Magang Politeknik - Laravel Scaffold (Auth + Export CSV)

Paket ini berisi file untuk ditambahkan ke project Laravel Anda. Paket menambahkan:
- Login Admin (seed user: admin@politeknik.test / password: admin123)
- Protect CRUD Mahasiswa dengan middleware auth
- Export CSV untuk data mahasiswa magang
- Migration & seeder untuk mahasiswa, plus admin seeder

## Cara pakai (singkat)
1. Pastikan Anda sudah membuat project Laravel (composer create-project laravel/laravel magang)
2. Ekstrak/merge isi paket ini ke folder project Anda.
3. Atur `.env` untuk koneksi database (Laragon default shown):
   ```env
   DB_DATABASE=magang_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. Buat database `magang_db` di phpMyAdmin atau via MySQL.
5. Jalankan migrasi + seeder:
   ```bash
   php artisan migrate --seed
   ```
   Jika Anda menerima error terkait tabel `users` tidak ada, pastikan project Laravel baru Anda memiliki migration users (default Laravel menyediakan).
6. Jalankan server: `php artisan serve`
7. Buka `http://127.0.0.1:8000/login` dan login dengan: `admin@politeknik.test` / `admin123`

## Catatan
- Seeder Admin akan hanya mencoba memasukkan user bila tabel `users` ada (cek README jika perlu menyesuaikan).
- Jika ingin saya tambahkan register admin UI atau ubah password default, saya bisa update paket lagi.
