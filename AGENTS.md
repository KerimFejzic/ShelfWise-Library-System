# ShelfWise — AI Coding Rules

## Project
ShelfWise is a responsive library management single-page application for IT 2001 Web Programming (2026/27).

## Stack
Frontend: plain HTML, CSS, JavaScript; optional Bootstrap later. Backend: PHP 8.2+, FlightPHP REST, MySQL using PDO; JWT authentication planned for Milestone 4.

## Architecture
- Keep frontend in `frontend/` and backend in `backend/`; never mix PHP with frontend HTML.
- Backend layers: `routes` accepts HTTP and returns JSON; `services` applies rules; `dao` is the only place for PDO SQL.
- All queries use PDO prepared statements, not string-concatenated user data.
- Frontend uses `fetch()` to call REST endpoints when APIs are implemented; Milestone 1 uses explicitly labeled sample data only.
- Use clear, small, readable functions; prefer topics demonstrated in Labs 01–03, and explain any additions.
- No unnecessary frameworks, build systems, databases or advanced patterns.
- Do not commit secrets, real user data, logs, or vendor packages.

## Naming
- DB tables: plural snake_case (`books`, `loans`).
- JS functions/variables: camelCase. CSS classes: kebab-case.
- PHP classes: PascalCase (`BookDao`, `BookService`).

## Milestones
M1 is planning and static SPA only. M2 adds schema and DAO. M3 adds services/routes/OpenAPI/external API. M4 adds authentication/middleware/logging and connects UI. M5 adds validation and deployment.

## AI review
Explain any proposed changes in simple terms and log AI usage in `docs/AI_LOG.md`. Never pretend untested features work.

## Milestone 3 additions
- Services under `backend/services/` perform validation/business logic only; never put SQL in routes or services.
- FlightPHP routes under `backend/routes/` return JSON.
- Swagger docs under `backend/public/v1/docs/` must describe real endpoints and statuses.
- Milestone 3 routes are local-only because JWT and role protections are reserved for later milestones.
- Use Composer (`flightphp/core` ^3.19, `zircote/swagger-php` ^6.12); vendor must stay untracked.


## Milestone 4 working rules
- Authentication and roles are verified server-side in backend/middleware; never trust role or user_id from frontend requests.
- Only frontend/js/rest-client.js talks directly to the API; views remain plain HTML.
- Every entity has a separate frontend/js/pages/*-page.js entrypoint.
- Do not commit backend/config/config.php, vendor/ or logs/*.log.
- Don't claim full end-to-end testing without running XAMPP, MariaDB and real browser checks.
