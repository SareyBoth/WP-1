# Department Management App

A Laravel 12 application with **Laravel Breeze** (auth) and **AdminLTE 3** for managing departments.

## Features

- **Authentication**: Register, login, password reset, profile (Breeze)
- **Departments CRUD**: Create, list, view, edit, delete departments
- **Dashboard**: Summary counts and quick links

## Tech Stack

- PHP 8.2+, Laravel 12
- Laravel Breeze, AdminLTE 3, Tailwind CSS

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install && npm run build
php artisan serve
```

## Routes

| Route                    | Description              |
| ------------------------ | ------------------------ |
| `/`                      | Welcome (guest)          |
| `/dashboard`             | Dashboard (auth)         |
| `/departments`           | Departments list (auth)  |
| `/departments/create`    | Create department (auth) |
| `/departments/{id}`      | View department (auth)   |
| `/departments/{id}/edit` | Edit department (auth)   |
| `/profile`               | Profile (auth)           |

## Department Fields

- **Name** (required, unique)
- **Code** (required, unique, max 10 chars)
- **Description** (optional)
- **Status** (active / inactive)

## License

MIT.
