# Northstar POS Foundations

Northstar POS is a four-page Laravel application that demonstrates routes, controllers, and Blade views. Customer and user pages use static PHP arrays as temporary data sources, as required by TFA5. It does not need a database for this activity.

## Pages

- `/` - POS welcome page
- `/about` - project and developer information
- `/customers` - five sample customer records
- `/users` - five sample staff accounts

## Requirements

- PHP 8.3 or newer
- Composer

## Run locally

From this project directory, install dependencies and start the Laravel server:

```bash
composer install
php artisan serve
```

Open `http://127.0.0.1:8000/`. To inspect the registered routes, run:

```bash
php artisan route:list
```

## Project structure

```text
routes/web.php                              Four page routes
app/Http/Controllers/PageController.php     Home and About pages
app/Http/Controllers/CustomerController.php Customer sample array
app/Http/Controllers/UserController.php     User sample array
resources/views/layouts/app.blade.php       Shared navigation and page shell
resources/views/pages/                      Home and About Blade views
resources/views/customers/index.blade.php   Customer listing with @foreach
resources/views/users/index.blade.php       User listing with @foreach
public/css/app.css                          Simple responsive styles
```

## Submission

Push the raw project files to a GitHub repository. The assignment's customer and user data are defined in the controllers, so no database export is needed for these static sample records. Deploy the project separately to a PHP host to obtain a public working URL; a localhost URL only works on your computer.
