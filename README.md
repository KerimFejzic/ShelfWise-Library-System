# ShelfWise — Library Management System

IT 2001 Web Programming · Milestone 4 working package.

A responsive SPA for books, categories, users, loans, reservations and fines, with PHP 8.2+, FlightPHP, PDO/MariaDB, JWT authentication, role-aware UI, Swagger, request/error logs and an Open Library lookup.

## Run locally

See [Milestone 4 setup guide](docs/MILESTONE4_GUIDE.md). The short version:

1. Start MariaDB. Import `database/shelfwise.sql` if needed.
2. `cd backend && composer install`.
3. Copy `backend/config/config.example.php` to ignored `backend/config/config.php`; set database settings and a long random `jwt_secret`.
4. Set the demo administrator password using `backend/scripts/set_admin_password.php` (CLI only), or use your own admin account. Register a member from the frontend.
5. From the project root run `php -S 127.0.0.1:8000 server.php`; open http://127.0.0.1:8000/.
6. Swagger: http://127.0.0.1:8000/public/v1/docs/index.html

## Roles

* **Admin:** full CRUD on six entities, including members, books and fines.
* **Member:** browse books/categories, view own loans/fines/reservations, create own reservations and cancel own pending reservations.

Sample account identities are `admin@shelfwise.test` (admin) and `member@shelfwise.test` (member). The sample SQL stores **placeholder hashes, not valid passwords**, so set your own admin password with the CLI tool and register a new member for real sign-in. Never publish actual passwords or JWT secrets.

## Database entities and relationships

* `categories` 1—N `books`
* `users` 1—N `loans`; `books` 1—N `loans`
* `users` 1—N `reservations`; `books` 1—N `reservations`
* `loans` 1—0/1 `fines`

## External API

The Books view includes a live Open Library lookup by ISBN, displaying title, publication date, publisher and cover. The backend handles timeouts, invalid input and third-party failures with an error response and logs failures.

## Security and logging

JWT Bearer token required on protected endpoints, with 401 for unauthenticated and 403 for forbidden actions. Backend controls role and ownership; client-side view hiding is not security. Logs: `backend/logs/info.log`, `backend/logs/error.log` (ignored by Git). All secrets go in ignored `backend/config/config.php`.

## Deployment

The production URL will be added for Milestone 5; **not deployed yet**.

## AI use

See `AGENTS.md` and `docs/AI_LOG.md` for AI assistance disclosure.
