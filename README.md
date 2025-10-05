# Pregnacncy_Project (Backend)

Professional backend for the Pregnacncy_Project — a Laravel-based API and admin backend that manages blogs, posts, baby lists, doctors, users, and role/permission data used by the associated frontend or mobile apps.

This repository contains the server-side code (Laravel 10.x compatible) including models, controllers, migrations, seeders and API routes.

## Table of contents

- About
- Key features
- Tech stack
- Quick start (development)
- Environment and configuration
- Database, migrations & seeders
- Authentication & authorization
- API overview
- Models & important relationships
- Testing
- Deployment notes
- Contribution
- License

## About

This backend provides RESTful endpoints for managing content used by the Pregnacncy_Project: blogs and blog categories, posts, baby lists (resources for expectant parents), doctor records, and administrative users with role/permission support. It is structured to be consumed by a frontend SPA or mobile client and includes seeds for initial data, factories for testing, and a permission system seeded at install.

## Key features

- CRUD endpoints for Blogs, Blog Categories, Posts, Baby Lists, Doctors, Admins and Users
- Role & permission management (seeded)
- API routes separated under `routes/api.php` and `routes/web.php` where applicable
- Database migrations and seeders to bootstrap development
- Factories for easy test data generation

## Tech stack

- PHP 8.1+ (project follows the Laravel 10+ recommended PHP version)
- Laravel 10.x
- SQLite (default for local dev in this repo), configurable to MySQL/Postgres
- PHPUnit for automated tests
- Vite for front-end asset building (present but not required for API-only usage)

## Quick start (development)

1. Clone the repository

2. Install PHP dependencies using Composer

```bash
composer install
```

3. Copy `.env.example` to `.env` and set your environment values (DB connection, APP_KEY, MAIL, etc.)

4. Generate application key

```bash
php artisan key:generate
```

5. Configure the database. This project includes a `database/database.sqlite` file for quick local use. If you prefer, set `DB_CONNECTION` to `sqlite` and point `DB_DATABASE` to the sqlite file location in `.env`.

6. Run migrations and seeders

```bash
php artisan migrate --seed
```

7. Start the local server

```bash
php artisan serve
```

The API will be available at http://127.0.0.1:8000 by default.

## Environment and configuration

- Copy `.env.example` -> `.env`
- Important `.env` keys:
	- `APP_ENV`, `APP_DEBUG`, `APP_URL`
	- `DB_CONNECTION`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
	- `MAIL_*` for email sending

If you are using SQLite locally, ensure the `database` directory is writable and the `.sqlite` file exists (see `database/database.sqlite`). For MySQL or Postgres, create the database and provide the credentials in `.env`.

## Database, migrations & seeders

This project contains multiple migrations under `database/migrations/` for users, admins, doctors, blogs, posts, roles & permissions and baby lists.

- Run migrations: `php artisan migrate`
- Seed initial data: `php artisan db:seed` (or `--seed` along with migrate)

Seeders included (examples):
- `DatabaseSeeder.php`
- `PermissionSeeder.php`
- `RolePermissionSeeder.php`
- `RolesTableSeeder.php`
- `SuperAdminSeeder.php`

These seeders create initial roles, permissions and a super admin account for local development.

## Authentication & authorization

Authentication uses Laravel's built-in mechanisms (session or token-based APIs depending on project configuration). The project includes Admin and User models (`app/Models/Admin.php`, `app/Models/User.php`) and integrates a role/permission system (see `config/permission.php` and seeders).

If your frontend uses token-based auth (sanctum or passport), enable and configure the chosen package and update middleware for API routes.

## API overview

Routes are defined under `routes/api.php` and `routes/web.php`. Core resource endpoints include:

- `GET /api/blogs` — list blogs
- `GET /api/blogs/{id}` — show a blog
- `POST /api/blogs` — create a blog (auth)
- `PUT/PATCH /api/blogs/{id}` — update a blog (auth)
- `DELETE /api/blogs/{id}` — delete a blog (auth)

- `GET /api/posts` — list posts
- `GET /api/posts/{id}` — show a post
- `POST /api/posts` — create a post (auth)

- `GET /api/baby-lists` — list baby resources
- `POST /api/baby-lists` — create baby list entry (auth)

- `GET /api/doctors` — list doctors
- `POST /api/doctors` — create doctor (auth)

Authentication-protected endpoints require valid credentials and roles/permissions. Exact routes and request/response shapes are implemented in the controllers under `app/Http/Controllers/` (e.g., `BlogController`, `PostController`, `BabyListController`, `DoctorController`).

For a complete and interactive API reference, consider adding Laravel API resources or using a tool like Postman / Insomnia and exporting collections (there is a `collection` folder with example collections included).

## Models & important relationships

Key models (files present in `app/Models`):

- `User.php` — application users
- `Admin.php` — admin users
- `Superadmin.php` — super admin
- `Doctor.php` — doctor records
- `Blog.php` — blog entries
- `BlogCategory.php` — blog categories
- `Post.php` — generic posts
- `BabyList.php` — baby list resources

Relationships: blogs have categories; posts belong to blogs; users and admins have role/permission relationships seeded via the permission package.

## Tests

Unit and feature tests are located under `tests/Unit` and `tests/Feature`. Run tests with:

```bash
./vendor/bin/phpunit
```

Or using Composer script (if configured):

```bash
composer test
```

Add factories in `database/factories` to generate test data quickly.

## Deployment notes

- Ensure `APP_ENV=production` and `APP_DEBUG=false` in `.env` on production.
- Use a production-ready database (MySQL/Postgres) and configure `DB_*` env values.
- Set up queue workers, scheduler (cron), and supervisor for long-running processes if used.
- Use `php artisan config:cache`, `route:cache`, and `view:cache` for performance optimization.
- Keep `storage` and `bootstrap/cache` writable by the webserver user.

## Contribution

Contributions are welcome. To contribute:

1. Fork the repository
2. Create a feature branch (git checkout -b feature/your-feature)
3. Run tests and linters locally
4. Open a Pull Request with a clear description of changes

Follow the repository's coding standards. When adding new endpoints, include tests and update API documentation/collection files.

## License

This project follows the same license as Laravel's default project. Include the appropriate license file in the repo (MIT) or consult project owner for licensing details.

---

If you'd like, I can also:
- generate a Postman collection from your routes,
- add example curl requests for key endpoints,
- or update the README with step-by-step deploy scripts for a particular host (Forge, DigitalOcean, etc.).

Please let me know which of those you'd like next.

## Postman collection

A ready-to-import Postman collection was generated for API v1 and saved to:

```
collection/Pregnacncy_Project.postman_collection.json
```

How to use it:

1. Open Postman, click "Import", then drag-and-drop the JSON file above or paste its contents.
2. Set the `base_url` environment/global variable to your local server (default: `http://127.0.0.1:8000`).
3. Register a user or use an existing account and call `POST /api/v1/login` to receive a bearer token.
4. Copy the returned token into the `token` variable in the collection or add an `Authorization: Bearer <token>` header to protected requests.

If you prefer, I can also generate an OpenAPI (Swagger) spec from the routes and controllers to provide interactive documentation.
