
# MotoHub Malta

MotoHub Malta is a motorcycle dealership web application developed
using Laravel 10, MySQL and Bootstrap.

The application provides a public motorcycle catalogue and a
management interface for maintaining dealership inventory,
customer enquiries and test ride bookings.

## Technologies Used

- Laravel 10
- PHP
- MySQL
- Eloquent ORM
- Blade
- Bootstrap 5
- Vite
- Git and GitHub

## Features

### Public Website

- Motorcycle catalogue
- Motorcycle details
- Filtering, sorting and pagination
- Motorcycle comparison
- Customer enquiries
- Test ride bookings

### Management Interface

- Management dashboard
- Motorcycle CRUD
- Manufacturer CRUD
- Category CRUD
- Motorcycle image management
- Licence category assignments
- Customer enquiry management
- Test ride booking management

## Independent Enhancement

The motorcycle comparison system uses Laravel sessions to allow
visitors to compare up to three motorcycles without requiring
authentication.

Motorcycle specifications are retrieved dynamically from the
database, ensuring that the displayed information reflects the
current inventory.

## Security and Validation

- Client-side validation
- Server-side Form Request validation
- CSRF protection
- Escaped Blade output
- Eloquent parameter binding
- Mass assignment protection
- File upload validation
- Rate limiting
- Database transactions
- Booking conflict prevention

## Project Structure

- docs/ - MVC and database design documentation
- laravel10proj/ - Laravel application

## Installation

1. Clone the repository.
2. Navigate into laravel10proj.
3. Run composer install.
4. Run npm install.
5. Create a .env file from .env.example.
6. Run php artisan key:generate.
7. Create a new MySQL database and configure the .env file.
8. Run php artisan migrate --seed.
9. Run php artisan storage:link.
10. Run php artisan serve.
11. In a separate terminal, run npm run dev.

## Authentication

Authentication has intentionally not been implemented, in
accordance with the assessment requirements.

The management interface is intended for local development
and demonstration only.

## Research

- Laravel 10 HTTP Sessions:
  https://laravel.com/docs/10.x/session
