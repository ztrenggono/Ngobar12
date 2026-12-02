# Ngobar12

Project Laravel 12 sederhana untuk belajar CRUD data Murid, Rombel, dan Rayon.

## Setup

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
```

`--seed` dipakai untuk mengisi daftar rayon awal dari `database/seeders/RayonSeeder.php`.

Atau lewat satu perintah:

```bash
composer setup
```

## Menjalankan

```bash
php artisan serve
```

## Test

```bash
php artisan test
```
