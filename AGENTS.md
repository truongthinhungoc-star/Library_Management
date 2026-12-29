# Project Guide

## Overview

This is a PHP 8.1+ library management application. It uses Composer PSR-4 autoloading, a small custom router, PDO for database access, and PHP templates under `app/views`. There is no application framework.

## Structure

- `public/index.php` is the web entry point and route table.
- `core/` contains routing, session middleware, and the PDO connection.
- `app/controllers/` contains request handlers.
- `app/models/` contains database access classes.
- `app/views/` contains PHP templates.
- `public/assets/` contains browser assets.

## Conventions

- Use namespaces `App\\Controllers`, `App\\Models`, and `Core` to match the Composer autoload map.
- Keep SQL in model classes and use prepared statements.
- Escape dynamic template output with the `$e` helper supplied by controllers.
- Authentication uses `$_SESSION['user_id']`; start sessions through `Core\\Middleware::startSession()` and use its auth/guest guards and redirect helper.
- Forms that change state should use POST and validate the session CSRF token.
- Preserve the current Vietnamese UI text and UTF-8 encoding when editing user-facing text.
- Keep changes focused and avoid committing local secrets or generated `vendor/` files.

## Local development

Run the app from the repository root with:

```sh
php -S localhost:8000 -t public public/index.php
```

The database connection is currently configured in `core/Database.php` for a local MySQL database named `library_management_system`.
