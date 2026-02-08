# PHP MVC Starter Template

A minimal PHP MVC starter using plain PHP, PDO, sessions, and route-level middleware.

## Requirements

- PHP 8.1+ with PDO MySQL extension
- MySQL 8+ (or compatible)
- Apache with mod_rewrite or PHP built-in server

## Project Structure

- `public/index.php`: single entry point
- `app/Core`: app bootstrap, router, base controller, database, view renderer
- `app/Controllers`: request handlers
- `app/Models`: database access
- `app/Middleware`: route guards
- `app/Helpers`: URL/session helpers
- `database/schema.sql`: schema + admin seed user

## Configuration

1. Update DB credentials in `config/database.php`.
2. `config/config.php` computes `base_url` dynamically from `SCRIPT_NAME` and strips `/public/index.php`.

## Database Setup

1. Create a database (example: `mvc_template`).
2. Import `database/schema.sql`.
3. Verify the admin seed user exists.

Default credentials:

- Email: `admin@example.com`
- Password: `Admin123!`

Change this password immediately after first login.

## Run Locally

### Option A: PHP built-in server

```bash
php -S localhost:8000 -t public
```

Open `http://localhost:8000`.

### Option B: Apache (XAMPP)

1. Point your virtual host/document root to the `public/` folder.
2. Ensure Apache `mod_rewrite` is enabled.
3. Access your app URL.

## Routes

- `GET /` -> redirects to `/dashboard`
- `GET /login` -> login form
- `POST /login` -> authenticate
- `GET /logout` or `POST /logout` -> logout
- `GET /dashboard` -> protected by auth middleware

## Base URL and Subfolder Deployments

Helpers always build links relative to computed base URL:

- `url('/path')`
- `asset('css/app.css')`
- `redirect('/login')`

This avoids hardcoded folder names and supports subfolder deployments.

## Security Notes

- Sessions use secure cookie options (`HttpOnly`, `SameSite=Lax`, `Secure` on HTTPS).
- Session ID is regenerated after successful login.
- Passwords use `password_hash()` and `password_verify()`.
- DB calls use prepared statements.

## Add a New Controller + Route

1. Create controller in `app/Controllers` extending `App\Core\Controller`.
2. Add action methods.
3. Register routes in `app/Core/App.php` via `$this->router->get()` or `$this->router->post()`.
4. Add a view under `app/Views` and render with `$this->view('folder/view', [...])`.
