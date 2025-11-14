
# Graphics Design Shop Management System

A comprehensive system to manage graphics design shops, handling customers, orders, workflow, and billing efficiently. Built with Laravel.

## Features

- Customer management
- Order tracking and status updates
- Workflow management for design projects
- Staff/task management
- Billing and invoices

## Technologies

- PHP (Laravel Framework)
- SQL (or your database)
- Composer
- Node.js & NPM (for frontend assets)

## Requirements

- PHP >= 8.x
- Composer
- QL
- Node.js & NPM

## Installation

1. **Clone the repository:**

```bash
git clone https://github.com/SolomonMuturi/Graphics-Management-System.git
cd Graphics-Management-System


Install PHP dependencies via Composer:

composer install


Install frontend dependencies:

npm install
npm run dev


Copy .env file and generate app key:

cp .env.example .env
php artisan key:generate


Set up your database:

Create a database for the project

Update .env with your database credentials:

DB_DATABASE=
DB_USERNAME=
DB_PASSWORD=


Run migrations and seeders:

php artisan migrate --seed


Run the development server:

php artisan serve


Visit http://127.0.0.1:8000 in your browser.


Track expenses
