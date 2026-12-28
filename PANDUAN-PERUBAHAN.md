# Cara memasang (Laragon)

1. Cadangkan folder projek dan database.
2. Ekstrak ZIP ke folder BARU. Salin `.env`, `storage/app`, dan folder `Portofolio_puspa` versimu yang terbaru ke sana.
3. Jalankan:

       composer install
       composer require filament/filament:^3.3.53 -W    (WAJIB: menutup celah keamanan)
       composer audit                                   (harus tanpa peringatan)
       npm install
       npm run build
       php artisan migrate
       php artisan db:seed      (hanya mengisi 6 kategori)
       php artisan storage:link
       php artisan optimize:clear

4. Di `.env`, isi `ADMIN_EMAIL` dan pengaturan email:

       ADMIN_EMAIL=puspaningrumrahayu09@gmail.com
       MAIL_MAILER=smtp
       MAIL_HOST=smtp.gmail.com
       MAIL_PORT=587
       MAIL_USERNAME=puspaningrumrahayu09@gmail.com
       MAIL_PASSWORD="App Password dari akun Google, bukan sandi Gmail biasa"
       MAIL_FROM_ADDRESS=puspaningrumrahayu09@gmail.com

   App Password butuh Verifikasi 2 Langkah di akun Google. Jangan kirim ke siapa pun, termasuk AI.
   Sebelum email diatur, di komputer lokal kode bisa dibaca di `storage/logs/laravel.log`.

5. Akun admin harus beremail sama dengan `ADMIN_EMAIL`: `php artisan make:filament-user`.
6. Unggah 3D besar: di php.ini set `upload_max_filesize=60M` dan `post_max_size=64M`.

# Sebelum hosting

- `APP_ENV=production`, `APP_DEBUG=false`, `SESSION_SECURE_COOKIE=true`, pakai HTTPS. PHP 8.4 atau lebih baru.
- Arahkan domain ke folder `public/`, bukan folder projek.
- Jangan unggah `.env` ke GitHub.
- Hapus akun `test@example.com` (sandinya `password`) kalau pernah dibuat.
- Sandi admin panjang dan tidak dipakai di tempat lain.
