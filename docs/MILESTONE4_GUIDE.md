# ShelfWise — Milestone 4 local setup

**Source:** Milestone 3 complete package plus M4 additions. **Not yet verified end-to-end on Windows/XAMPP.**

## Before running

1. Start MySQL from XAMPP (Apache may stay stopped).
2. Inside `backend`, run `composer install` (requires Composer; includes `firebase/php-jwt`).
3. Copy `backend/config/config.example.php` to `backend/config/config.php`. Keep your existing DB credentials and add a **new randomly generated 64-character** `jwt_secret` and `jwt_expiration` (3600). Never commit `config.php`.
4. Import `database/shelfwise.sql` into MariaDB only if you do not already have the ShelfWise schema. The original sample accounts have placeholder hashes; do NOT reimport over real data to reset passwords.
5. From the repository root run `& "C:\xampp\php\php.exe" backend\scripts\set_admin_password.php` and enter your **own password** for `admin@shelfwise.test` (do not share or commit it).
6. From repository root run `& "C:\xampp\php\php.exe" -S 127.0.0.1:8000 server.php`. Open http://127.0.0.1:8000/. The root router serves SPA and API on the same origin to avoid CORS.
7. Register a new **member** from `#register`, then log in. Admin login uses the password you set in step 5.
8. Swagger UI: http://127.0.0.1:8000/public/v1/docs/index.html — use POST `/api/auth/login`, then Authorize (token only).

### Testing / defense

* GET `/api/health` works without login.
* GET `/api/books` without token returns 401.
* Login as member; GET `/api/books` returns 200. POST `/api/books` returns 403.
* Member creates and cancels own reservation; member cannot change another member's reservation.
* Login as admin; create, edit and delete a temporary category from UI.
* In Books, look up ISBN 9780141439518 and verify the returned title, publisher and cover.
* Examine `backend/logs/info.log` and `backend/logs/error.log`; confirm requests and rejected actions are logged, never JWT or passwords.
* Explain request path: button → page JS → RestClient → FlightPHP route → middleware → service → DAO → SQL → JSON → UI.

### GitHub

Run `git status` and check no `backend/config/config.php`, `backend/vendor/`, `backend/logs/*.log` files are staged. Then create `milestone4` branch from `milestone3`, commit only M4 changes, push, and open PR **base: main ← compare: milestone4**. Add the course reviewer `ibu-web-programming2001`. Do not merge unless required.

### Known caveats

* This is an implementation package; PHP syntax and JS syntax were checked locally, but MariaDB and browser integration still require testing on your Windows machine.
* The original Milestone 3 sample users have unusable password placeholders; reset the sample admin as described above, and register a real member.
* This version centralizes AJAX through `RestClient` built on `fetch`, rather than jQuery's `$.ajax`; it still uses asynchronous HTTP/JSON and one page file per view. Change to jQuery if the lab assistant specifically requires it.
* Refreshing the browser retains the token in localStorage until expiration. Frontend role checks improve UX, backend authorization is the security boundary.
