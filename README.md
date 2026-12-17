# Arqivo ProjectHub — built for the Arqivo Technologies Full Stack Developer (Laravel) application

A full-stack agency project-management system matching the Arqivo job stack:
**Laravel 13 (PHP 8.3) REST API + MySQL + React frontend.**

## What's inside
- `laravel-api/` — genuine Laravel application
  - Sanctum token auth (`POST /api/login`, `/api/me`, `/api/logout`)
  - `apiResource` CRUD: clients, projects, tasks + `GET /api/dashboard` stats
  - Eloquent relations, migrations, seeders (4 clients, 6 projects, 24 tasks)
  - Validated requests, search + status filters, pagination
  - Role-based access: only `admin` can delete
  - Feature tests: **10/10 passing** (`php artisan test`)
- `live-demo-app/` — React (Vite) dashboard: stats, project search/filter/create,
  task board (click to advance), clients. Mirrors the Laravel API contract.

## Run the Laravel API
```bash
cd laravel-api
composer install
cp .env.example .env   # set DB_CONNECTION=mysql + credentials, or keep sqlite for a quick try
php artisan key:generate
php artisan migrate --seed
php artisan serve
# demo login: admin@arqivo.demo / Admin@123
```

## Run with Docker (Laravel + MySQL 8)
```bash
docker compose up --build
```

## Run the React frontend
```bash
cd live-demo-app && npm install && npm run dev
```

Built by Md. Shohrab Hossain · INFINISOFT TECHNOLOGY · infinisoftech.com
