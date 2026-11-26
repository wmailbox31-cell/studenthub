# StudentHub

Laravel 13 student records management app using PHP 8.3+, PostgreSQL (Neon), Blade, Tailwind CSS, Sanctum and Docker for Render. Authentication is implemented with Laravel's session guard and password hashing; Breeze is included as a development dependency for optional scaffolding, but this starter does not depend on generated Breeze files.

## Features
- Public home/about pages and cookie-persisted light/dark theme.
- Registration, login, logout, session regeneration and CSRF protection.
- Admin and standard-user roles. New registrations are standard users.
- Admin student CRUD, photo uploads, soft-delete, restore and permanent delete.
- Course management; one course has many students.
- Search by student name, email, registration number, course and course filter.
- Paginated records and dashboard statistics.
- Public read API at `/api/students`; Sanctum-token protected write API.
- Demo seed data and admin account.
- Render Docker deployment and Neon PostgreSQL configuration.

## Requirements
- PHP 8.3+
- Composer 2
- Node.js 20+
- PostgreSQL locally (optional if using Neon during development)

## Install locally
```bash
cp .env.example .env
composer install
php artisan key:generate
```

Set `.env` database settings. For Neon, copy the pooled connection string from Neon Console > Connect and set:
```env
DB_CONNECTION=pgsql
DB_URL="postgresql://USER:PASSWORD@HOST-pooler.REGION.aws.neon.tech/DBNAME?sslmode=require"
```
Keep the Neon password private; never commit `.env`.

Then:
```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```
Open http://127.0.0.1:8000

## Demo admin
Seeded from `STUDENTHUB_ADMIN_EMAIL` and `STUDENTHUB_ADMIN_PASSWORD` in `.env`.
Defaults for local development:
- Email: `admin@studenthub.test`
- Password: `ChangeMe123!`

Change these immediately in production. Do not use the default production password.

To promote an existing account to admin:
```bash
php artisan tinker
```
```php
App\Models\User::where('email', 'staff@example.com')->update(['role' => 'admin']);
```

## API
Public:
```http
GET /api/students
GET /api/students?q=Mary&course_id=1&per_page=20
GET /api/students/1
```

Create a Sanctum token for an administrator from the application environment:
```bash
php artisan tinker
```
```php
$user = App\\Models\\User::where('email', 'admin@your-domain.com')->firstOrFail();
$token = $user->createToken('Integration')->plainTextToken;
echo $token;
```
Copy the token securely. The token is used as:
```http
Authorization: Bearer YOUR_TOKEN
Accept: application/json
```
Protected write endpoints:
```http
POST /api/students
PUT /api/students/{id}
PATCH /api/students/{id}
DELETE /api/students/{id}
```
Only issue API tokens to trusted staff. Public API reads expose student personal information; deploy only where this disclosure is legally and institutionally approved. Consider adding API scopes/field minimization before real student data is used.

## Render + Neon deployment
1. Push this project to a GitHub repository.
2. Create a Neon project and database. In Neon Console choose **Connect**, enable connection pooling, and copy the pooled PostgreSQL URL. Keep `sslmode=require`.
3. In Render, create a Blueprint from the GitHub repository, or create a Docker Web Service using this repository's `Dockerfile`.
4. Set these Render environment variables:
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_KEY` = output of `php artisan key:generate --show` (generate locally)
   - `APP_URL=https://YOUR-SERVICE.onrender.com`
   - `DB_CONNECTION=pgsql`
   - `DB_URL` = Neon pooled connection string
   - `STUDENTHUB_ADMIN_EMAIL` = your admin email
   - `STUDENTHUB_ADMIN_PASSWORD` = a long unique password
   - `LOG_CHANNEL=stderr`
   - `SESSION_DRIVER=file`
   - `CACHE_STORE=file`
   - `QUEUE_CONNECTION=sync`
   - `FILESYSTEM_DISK=public`
5. Deploy. The container startup script runs migrations and optimization before Apache starts.
6. Register or sign in using the seeded admin account.

Generate the key locally:
```bash
php artisan key:generate --show
```

### Uploaded photos
Render's default container filesystem is ephemeral. This starter stores photos on the local `public` disk for development. For production, configure S3-compatible object storage (recommended) or attach a paid Render persistent disk mounted at `/var/www/html/storage/app/public`. If using a persistent disk, create the storage symlink after mount and retain a single web instance. Do not assume local uploads survive a redeploy without persistent storage.

## Security / production checklist
- Replace the seeded admin password and protect the admin email.
- Keep `APP_DEBUG=false`; never commit `.env` or Neon credentials.
- Use HTTPS; Render terminates TLS and Laravel forces HTTPS in production.
- Restrict API access and public fields before importing real student data.
- Configure S3-compatible storage for horizontally scalable uploads.
- Configure a real SMTP provider for welcome email/password reset workflows.
- Set up scheduled backups/retention in Neon.
- Test migrations against a staging Neon branch before production deploy.

## Important note
This repository is an application source package, not a preinstalled Laravel `vendor/` bundle. Composer downloads Laravel and its PHP dependencies during installation/build. Review the generated dependency lock file after running `composer update` locally.
