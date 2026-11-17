# {APP_NAME}

## About

{APP_NAME} is a web application built with Laravel and React (Inertia.js).

## Requirements

- PHP >= 8.2
- Composer
- Node.js >= 20
- MySQL / MariaDB / SQLite

## Local Setup

```bash
# Clone the repository
git clone git@github.com:{GITHUB_REPO}.git
cd {PROJECT_SHORT_NAME}

# Install PHP dependencies
composer install

# Copy environment file and generate app key
cp .env.example .env
php artisan key:generate

# Configure your database in .env, then run migrations and seed
php artisan migrate --seed

# Install frontend dependencies and build
npm install
npm run build
```

## Development

```bash
# Start the development server (PHP + Vite)
composer run dev
```

This runs the Laravel dev server and Vite HMR in parallel.

### Access from another device on the same network

In this Laravel project, run:

```bash
php artisan serve --host=0.0.0.0 --port=8000
```

This exposes the site over HTTP so another phone, tablet, or computer on the same network can open it at `http://<your-machine-lan-ip>:8000`.

> **Note:** `https://*.test` URLs (Valet/Herd) do not work reliably on other devices. Use `php artisan serve` for local network access.

## Tech Stack

- **Backend:** Laravel, PHP 8.4
- **Frontend:** React, Inertia.js, TypeScript, Tailwind CSS
- **Database:** MySQL (configurable)
- **Testing:** Pest PHP, Laravel Dusk

## Deployment

See [DEPLOYMENT.md](DEPLOYMENT.md) for production deployment instructions.
