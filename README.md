# JuniChat – Complete School ERP & Communication Platform

JuniChat is a multi-school School ERP and Communication Platform built on a **single Laravel backend**, a **centralized MySQL database** (`school_management_system`), **Laravel Filament** web panels, and a **React Native (Expo)** mobile app for Android & iOS.

## Documentation
- [System Architecture](docs/ARCHITECTURE.md)
- [Database ER Diagram & Tables](docs/DATABASE_ER_DIAGRAM.md)
- [Folder Structure](docs/FOLDER_STRUCTURE.md)
- [REST API Documentation](docs/API_DOCUMENTATION.md)
- [16-Phase Roadmap](docs/ROADMAP.md)

## Quick Start (Backend)
```bash
cd backend
cp .env.example .env
composer install
php artisan key:generate
php artisan migrate --seed
php artisan test
```
