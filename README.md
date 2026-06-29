# SIAKAD - Sistem Informasi Akademik

A Laravel 11 academic information system (SIAKAD) built for managing dosen, mahasiswa, matakuliah, jadwal, and KRS with role-based access control.

**Link Hosting**
https://zheryldafsk.gt.tc/

## Akun Demo

Setelah menjalankan seeder, Anda dapat menggunakan akun demo berikut:

- Admin 1: email `admin@siakad.ac.id`, password `admin123`
- Mahasiswa 1: email `1234567890@student.ac.id`, password `password`

## Features

- Admin dashboard with CRUD management for:
    - Dosen
    - Mahasiswa
    - Mata Kuliah
    - Jadwal
    - KRS data overview
- Mahasiswa dashboard with:
    - KRS creation and deletion
    - Jadwal view
    - PDF export of KRS
- Role-based authentication and authorization using Laravel Breeze and custom middleware
- Bootstrap 5 frontend using Vite

## Requirements

- PHP ^8.3
- MySQL
- Composer
- Node.js/npm

## Installation

1. Copy environment file:

```bash
cp .env.example .env
```

2. Configure database settings in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=siakad
DB_USERNAME=root
DB_PASSWORD=
```

3. Install PHP dependencies:

```bash
composer install
```

4. Install frontend dependencies:

```bash
npm install
```

5. Generate application key:

```bash
php artisan key:generate
```

6. Run migrations and seed the database:

```bash
php artisan migrate --seed
```

7. Build frontend assets for development:

```bash
npm run dev
```

## PDF Export Bonus

The Mahasiswa KRS page includes a button to export the registered Mata Kuliah to a PDF file. The export uses `barryvdh/laravel-dompdf` and renders the PDF from `resources/views/krs/pdf.blade.php`.

## Notes

- Admin users can manage all academic data from the `/admin` area.
- Mahasiswa users can manage their own KRS and view schedules.
- KRS export is available only to authenticated mahasiswa users.

## Useful Commands

- Start the application:

```bash
php artisan serve
```

- Run tests:

```bash
php artisan test
```

- Clear cache:

```bash
php artisan optimize:clear
```

## License

This project is licensed under the MIT License.
