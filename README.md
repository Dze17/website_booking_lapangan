# SM Sport Center

Aplikasi reservasi lapangan futsal dan badminton untuk mengelola jadwal, pembayaran, dan operasional sport center.

## Fitur

### Admin

- Dashboard ringkasan pendapatan, reservasi, dan okupansi.
- Kelola reservasi, termasuk booking walk-in, perubahan jadwal, konfirmasi, dan penolakan.
- Kelola lapangan, fasilitas, foto, harga, dan status operasional.
- Verifikasi pembayaran dan ekspor laporan transaksi.

### Pelanggan

- Registrasi, login, dan pemulihan kata sandi.
- Lihat lapangan dan jadwal, lalu buat reservasi online.
- Cek status reservasi dan pembayaran, serta batalkan pesanan.

Pengecekan ketersediaan slot dan batasan unik di database membantu mencegah double-booking.

## Teknologi

- Laravel 12 dan PHP 8.3
- MySQL 8
- Tailwind CSS dan Vite
- Docker Compose

## Menjalankan dengan Docker

Pastikan Docker Desktop atau Docker Engine dengan Docker Compose sudah berjalan. Dari folder project:

1. Salin `.env.example` menjadi `.env`.

   ```bash
   cp .env.example .env
   ```

   Di PowerShell, gunakan `Copy-Item .env.example .env`.

2. Build image dan buat application key.

   ```bash
   docker compose build
   docker compose run --rm app php artisan key:generate --show
   ```

   Salin key yang dicetak ke variabel `APP_KEY` di `.env`.

3. Jalankan container dan siapkan aplikasi.

   ```bash
   docker compose up --build -d
   docker compose exec app php artisan storage:link
   docker compose exec app php artisan migrate --seed
   ```

### Alamat layanan

| Layanan | Alamat |
| --- | --- |
| Aplikasi | <http://localhost:8000> |
| phpMyAdmin | <http://localhost:8081> |

Login phpMyAdmin menggunakan:

- **Server:** `db`
- **Username:** nilai `DOCKER_DB_USERNAME` di `.env` (default `laravel`)
- **Password:** nilai `DOCKER_DB_PASSWORD` di `.env` (default `laravel`)
- **Database:** nilai `DB_DATABASE` di `.env`

### Perintah Docker yang berguna

```bash
# Lihat status container
docker compose ps

# Ikuti log aplikasi
docker compose logs -f app

# Hentikan container, tetap simpan database dan upload
docker compose down

# Rebuild setelah mengubah source atau dependency
docker compose up --build -d
```

Data MySQL dan upload disimpan di Docker volumes. Menyalin source code ke perangkat lain tidak otomatis menyalin data tersebut; gunakan backup dan restore volume/database jika data perlu ikut dipindahkan. `docker compose down -v` akan menghapus volume dan datanya.

## Menjalankan tanpa Docker

Persiapkan PHP 8.3+, Composer, Node.js, dan MySQL. Setelah mengatur koneksi database pada `.env`, jalankan:

```bash
composer install
npm ci
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

## Pengujian

Jalankan test PHPUnit dengan:

```bash
php artisan test
```

Pastikan konfigurasi database pengujian terpisah dari database development sebelum menjalankan test.

## Struktur direktori

```text
app/                 Kode aplikasi Laravel
  Http/Controllers/  Controller admin, autentikasi, dan pelanggan
  Models/            Model Eloquent
 database/
  migrations/        Skema database
  seeders/           Data awal untuk development
 resources/views/    Template halaman Blade
 routes/             Definisi route aplikasi
 tests/              Test otomatis
```

## Akun development

Seeder menyediakan akun berikut untuk penggunaan lokal:

| Peran | Email | Password |
| --- | --- | --- |
| Admin | `admin@smsportcenter.com` | `password123` |
| Pelanggan | `andika.pratama@gmail.com` | `password123` |

Jangan gunakan kredensial contoh ini pada deployment publik.
