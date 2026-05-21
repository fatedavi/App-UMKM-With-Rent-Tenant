# GEMINI.md

## Project Overview
**Skripsi-Web** is a Laravel-based web application designed to manage a marketplace ecosystem involving events, stand rentals, product catalogs, and micro-loan management. It provides a dual-interface for Administrators and Vendors (Pedagang).

### Key Technologies
- **Backend:** Laravel 12.0 (PHP 8.2+)
- **Frontend:** Blade Templates, Tailwind CSS 4.0 (via Vite)
- **Database:** Eloquent ORM (Compatible with SQLite, MySQL, etc.)
- **Tooling:** Composer, NPM, Artisan, Vite

### Core Modules
- **User Management:** Role-based authentication (Admin, Pedagang). Includes a verification workflow for new vendor accounts.
- **Event & Stand Management:** Admins define events and physical stands. Vendors can rent stands by uploading payment proof.
- **Product Management:** A CRUD system for vendors to showcase products in a public catalog.
- **Loan System (Pinjaman):** A module for vendors to request financial assistance, with an approval workflow managed by Admins.

---

## Building and Running

### Prerequisites
- PHP ^8.2
- Composer
- Node.js & NPM
- SQLite (or another database engine configured in `.env`)

### Setup Commands
```bash
# Install dependencies and setup environment
composer run-script setup

# Alternative manual setup
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
npm install
npm run build
```

### Development Commands
```bash
# Run all services concurrently (Server, Vite, Queue, Pail)
composer run-script dev

# Individual commands
php artisan serve
npm run dev
```

### Testing
```bash
# Run PHPUnit tests
composer run-script test
# or
php artisan test
```

---

## Development Conventions

### Architecture
- **MVC Pattern:** Strictly follows Laravel's Model-View-Controller architecture.
- **Routing:** Public, Admin, and Pedagang routes are grouped in `routes/web.php` with appropriate middleware (`auth`, `guest`).
- **Models:** Use Eloquent models located in `app/Models/` with defined relationships:
    - `User` has many `Produk`, `SewaStand`, `Pinjaman`.
    - `Event` has many `Stand`, `SewaStand`.
    - `Stand` belongs to `Event`.
- **Views:** Blade templates are organized in `resources/views/` by role (`admin/`, `pedagang/`) and feature.

### Coding Style
- **Naming:** Follows standard Laravel conventions (PascalCase for Models/Controllers, camelCase for methods, snake_case for database columns).
- **Validation:** Requests are validated within controller methods or route closures using Laravel's validation engine.
- **Styling:** Uses Tailwind CSS 4.0. Utility classes should be used directly in Blade templates.

### Database
- Use migrations for all schema changes.
- Use seeders (`database/seeders/`) to populate initial data for testing and development.
- Current migrations include: `users`, `events`, `stands`, `sewa_stands`, `pinjamans`, `produks`.
