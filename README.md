# StockPilot

StockPilot is a modern, portfolio-quality Shop Billing & Inventory SaaS built with Laravel 12. It provides an intuitive interface for small businesses to manage their master data, inventory, billing, expenses, and track business performance.

## Features

- **Dashboard:** Real-time metrics for sales, expenses, and stock alerts.
- **Master Data Management:** Easily manage Categories, Brands, and Units.
- **Inventory & Products:** Track product stock levels, view stock logs, and perform manual adjustments safely using pessimistic database locking.
- **People Management:** Manage Customers and Suppliers, tracking their balances and current dues.
- **Sales & Billing:** Fully-featured Point of Sale (POS) interface for creating sales invoices.
- **Expenses:** Track daily business expenses by category.
- **Reports:** Generate Profit & Loss statements to monitor financial health.
- **Shop Settings:** Configure essential shop details, currency, and tax rates.

## Technologies Used

- Laravel 12 (PHP 8.3+)
- MySQL
- Blade Components & Laravel Breeze
- Tailwind CSS
- Alpine.js (for POS reactivity)

## Installation

1. Clone the repository
2. Run `composer install`
3. Run `npm install && npm run build`
4. Copy `.env.example` to `.env` and configure your database settings
5. Run `php artisan key:generate`
6. Run `php artisan migrate:fresh --seed` to run migrations and seed demo data
7. Serve the application using `php artisan serve`

## Demo Credentials

- **Email:** `admin@stockpilot.com`
- **Password:** `password`

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
