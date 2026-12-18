# Bite Genie – Smart Recipe and Kitchen Hub

Aplikasi koleksi resep masakan berbasis Laravel 13 dan Neon PostgreSQL. UI menggunakan Blade + CSS responsif dengan tema cream, orange, dan sage green.

## Fitur
- Register, login, logout, dan proteksi `auth` middleware.
- Dashboard, Explore Recipes, My Recipes, pencarian, dan filter kategori.
- Detail resep berisi deskripsi, bahan, langkah memasak, dan estimasi waktu.
- CRUD resep pribadi dengan pemeriksaan kepemilikan di backend.
- 20 resep bawaan yang dimasukkan melalui Laravel Seeder.
- Resep bawaan hanya-baca untuk pengguna biasa; resep pengguna hanya dapat diubah pemiliknya.

## Kebutuhan
- PHP 8.3 atau lebih baru dengan ekstensi `pdo_pgsql`, `pgsql`, `mbstring`, `openssl`, `curl`, `xml`, `zip`, `fileinfo`.
- Composer 2.x.
- Node.js 20+ dan NPM.
- Git dan VS Code.
- Akun Neon untuk PostgreSQL.

## Menjalankan secara lokal
1. Ekstrak ZIP, lalu buka folder `BiteGenie` di VS Code.
2. Buka terminal di folder project dan jalankan:

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install
```

3. Buat database di Neon. Pada dashboard Neon, buka **Connect** dan salin detail koneksi PostgreSQL. Isi `.env` lokal:

```env
DB_CONNECTION=pgsql
DB_HOST=HOST_DARI_NEON
DB_PORT=5432
DB_DATABASE=NAMA_DATABASE
DB_USERNAME=USERNAME
DB_PASSWORD=PASSWORD
DB_SSLMODE=require
```

Jangan menambahkan tanda kutip yang tidak diperlukan pada password. Jangan unggah `.env` ke GitHub.

4. Jalankan migration dan seeder:

```bash
php artisan migrate --seed
```

5. Build aset dan jalankan aplikasi:

```bash
npm run build
php artisan serve
```

Buka `http://127.0.0.1:8000`.

Untuk pengembangan CSS/JS, gunakan terminal kedua: `npm run dev`.

## Akun
Daftar akun melalui halaman Register. Tidak ada akun admin atau password bawaan. Resep bawaan akan tersedia setelah `php artisan migrate --seed`.

## GitHub
Pastikan `.env` tidak terlacak:

```bash
git status
 git init
git add .
git commit -m "feat: build Bite Genie recipe hub"
git branch -M main
git remote add origin https://github.com/USERNAME/REPOSITORY.git
git push -u origin main
```

Repository untuk pengumpulan UAS sebaiknya Public dan tetap menyertakan folder migration serta seeder. Jangan pernah commit password Neon, `APP_KEY`, atau file `.env`.

## Deploy ke Vercel + Neon
Project menyertakan `Dockerfile.vercel`, `Caddyfile`, dan `vercel.json` untuk jalur Container Runtime Vercel dengan FrankenPHP. Vercel Container Runtime masih dapat berubah; pastikan opsi Container tersedia pada akun/project sebelum deployment.

1. Hubungkan repository GitHub ke Vercel.
2. Pastikan project menggunakan Container preset / `vercel.json` yang disertakan.
3. Tambahkan environment variables untuk Production (dan Preview bila diperlukan):
   - `APP_NAME=Bite Genie`
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_KEY=base64:...` (buat dengan `php artisan key:generate --show` secara lokal)
   - `APP_URL=https://nama-project.vercel.app`
   - `DB_CONNECTION=pgsql`
   - `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` dari Neon
   - `DB_SSLMODE=require`
   - `SESSION_DRIVER=cookie`
   - `SESSION_ENCRYPT=true`
   - `CACHE_STORE=array`
   - `LOG_CHANNEL=stderr`
4. Deploy. Setelah deployment berhasil, jalankan migration produksi satu kali dari lingkungan aman yang memiliki akses ke database Neon:

```bash
php artisan migrate --force --seed
```

Jangan menjalankan migration produksi setiap kali request web diproses. Data resep dan akun tersimpan di Neon; jangan mengandalkan filesystem container untuk penyimpanan permanen.

## Struktur data
- `users`: akun pengguna.
- `categories`: kategori resep.
- `recipes`: resep, pemilik, bahan (JSONB), instruksi (JSONB), waktu memasak, dan penanda `is_default`.

## Catatan implementasi
- Resep bawaan memiliki `user_id = null` dan `is_default = true`.
- Resep pengguna memiliki `user_id` sesuai akun pembuat dan `is_default = false`.
- Authorization edit/delete diperiksa di backend melalui `RecipePolicy`.
- Pencarian menggunakan `ILIKE` PostgreSQL.
- Foto resep tidak diunggah ke filesystem; kartu memakai ilustrasi emoji dan warna, sehingga tidak membutuhkan penyimpanan file eksternal.
- ZIP berisi source code; folder `vendor` dan `node_modules` dibuat saat instalasi.

## Pemeriksaan
```bash
php artisan route:list
php artisan test
```

Jika tes SQLite tidak tersedia di mesin lokal, siapkan ekstensi `pdo_sqlite` atau sesuaikan konfigurasi testing. Pengujian deployment tetap perlu dilakukan setelah environment Neon dan Vercel milik pengguna diisi.
