# FreshBite

FreshBite is a multilingual restaurant marketplace built with Laravel. It includes a public storefront, client cart and checkout, restaurant-owner management, and an administrator back office.

## Features

- Restaurant and menu browsing with search
- English, French, and Arabic interfaces
- Client accounts, addresses, carts, orders, and profiles
- Restaurant-owner menus, categories, restaurants, and orders
- Administrator approvals, user management, and platform-wide resources
- Laravel Fortify authentication, TOTP, and passkeys
- Cash-on-delivery checkout

## Technology

- PHP 8.3+ and Laravel 13
- SQLite by default
- Blade templates
- Tailwind CSS and Vite
- PHPUnit

## Requirements

- PHP 8.3 or newer
- Composer
- Node.js and npm
- SQLite, or another database supported by Laravel

## Installation

```bash
composer install
npm install

cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan storage:link
npm run build
```

Configure the database and application settings in `.env` before running migrations. The default environment configuration uses SQLite.

## Running locally

```bash
php artisan serve
npm run dev
```

Open the local URL printed by `php artisan serve`.

## Initial administrator

Create the first administrator interactively:

```bash
php artisan app:create-administrator
```

To create it from environment variables:

```bash
# Set ADMIN_NAME, ADMIN_EMAIL, and ADMIN_PASSWORD in .env
php artisan db:seed --class=Database\\Seeders\\AdminSeeder --no-interaction
```

## Demo data

```bash
php artisan db:seed --class=Database\\Seeders\\DemoDataSeeder --no-interaction
```

The demo seeder creates restaurants, accounts, addresses, menu items, and orders. Newly created demo passwords are printed to the terminal.

## Testing

```bash
php artisan test
```