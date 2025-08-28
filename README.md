# Note App

A simple Laravel-based note-taking application.

## Features

-   Create, read, update, and delete notes
-   Beautiful UI with custom CSS
-   User authentication (if enabled)

## Getting Started

1. Clone the repository.
2. Install dependencies:
    - `composer install`
    - `npm install && npm run build` (if using Vite/Tailwind)
3. Set up your `.env` file and database.
4. Run migrations: `php artisan migrate`
5. Start the server: `php artisan serve`

## Folder Structure

-   `app/` - Application logic (Controllers, Models)
-   `resources/views/` - Blade templates
-   `public/css/` - CSS files
-   `routes/web.php` - Web routes

