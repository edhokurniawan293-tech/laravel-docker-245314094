# Deploy Laravel 12 dengan Docker Compose

Project ini merupakan implementasi deployment aplikasi **Laravel 12** (`belajar-laravel`) menggunakan **Docker** dan **Docker Compose** dengan database **MySQL 8.0**, sehingga aplikasi dapat langsung dijalankan tanpa perlu menginstal PHP, Composer, maupun MySQL secara lokal.

## Struktur Konfigurasi Docker
- **`Dockerfile`**: Membangun image PHP 8.3 CLI beserta ekstensi yang dibutuhkan Laravel (`pdo_mysql`, `mbstring`, `zip`, `gd`, `bcmath`), menginstal Composer, menjalankan `composer install`, serta menyinkronkan variabel environment ke file `.env`.
- **`docker-compose.yml`**: Mengatur dua service utama yaitu `app` (aplikasi Laravel pada port `8000`) dan `db` (MySQL 8.0) yang terhubung melalui bridge network `laravel_net`.
- **`.dockerignore`**: Mengabaikan folder lokal seperti `/vendor` dan `.git` saat proses build image Docker.

## Prasyarat
- [Docker](https://www.docker.com/) & Docker Compose sudah terinstal dan berjalan.

## Cara Menjalankan (Deployment)

1. **Clone repository ini:**
   ```bash
   git clone https://github.com/edhokurniawan293-tech/laravel-docker-245314094.git
   cd laravel-docker-245314094
   ```

2. **Build image dan jalankan container:**
   ```bash
   docker compose up -d --build
   ```

3. **Generate Application Key Laravel:**
   ```bash
   docker compose exec app php artisan key:generate
   ```

4. **Jalankan migrasi tabel dan seeder data awal barang:**
   ```bash
   docker compose exec app php artisan migrate --force
   docker compose exec app php artisan db:seed --force
   ```

5. **Buka aplikasi di browser:**
   Akses alamat [http://localhost:8000](http://localhost:8000) atau [http://127.0.0.1:8000](http://127.0.0.1:8000)

## Menghentikan Aplikasi
```bash
docker compose down
```
