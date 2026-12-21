# Defense notes — OJT TrackMaster

## A. Web Development

**Request flow (example: student clocks in).**
Browser form `POST /attendance` (with `@csrf`) → `routes/web.php` → `auth` middleware → `RoleMiddleware:student` (403 otherwise) → `AttendanceController@store` → `AttendanceLog::firstOrCreate` (Eloquent) → PostgreSQL (unique `trainee_id + log_date`, trigger fills `hours` on clock-out) → redirect back with flash `ok` → `student.blade.php` re-rendered by `DashboardController`.
Front end = Blade templates + small inline JS (no Livewire, no SPA). Reason: simple, server-rendered, secure by default (Blade escapes output).

**Validation and mass assignment.** Form Requests (`RegisterRequest`, `CompanyRequest`, `StaffAccountRequest`, `ProfileRequest`, `SettingsRequest`) + `$fillable` whitelist on every model. `role` is hardcoded to `student` in `register()`, and `hours` is not fillable (only the trigger writes it). Tests: `RegistrationTest::test_mass_assignment_cannot_promote_a_new_user`, `AttendanceTest::test_hours_cannot_be_set_by_mass_assignment`.

**CRUD on two core entities.** Company (create / read on dashboard / update / delete with guard) — `CompanyCrudTest`. AttendanceLog (clock-in = create, dashboard = read, clock-out + review = update, delete own pending) — `AttendanceTest`. Reports are a third entity (`ReportTest`).

**PHPUnit.** `tests/Unit` (fillable/casts/middleware, no DB queries) and `tests/Feature` (HTTP + database). Run: `php artisan test`. Tests use their own PostgreSQL database `ojt_test`, protected by a guard in `tests/TestCase.php`.

**API.** None — server-rendered app, all routes are web routes. (Say this plainly; the checklist says "if any".)

**File upload.** Profile picture: `image|mimes:jpg,jpeg,png,webp|max:10240`, stored with `store('avatars','public')`, old file deleted on replace. Tests: `ProfileUploadTest`.

**Security.**
* CSRF: `ValidateCsrfToken` in the web group + `@csrf` in all 18 forms (`SecurityTest` scans every view).
* XSS: Blade `{{ }}` escapes; there is no `{!! !!}` anywhere (`SecurityTest::test_user_supplied_text_is_escaped_in_blade`).
* SQL injection: Eloquent / query builder use bound parameters; plus tests that inject `' OR 1=1 --` and `DROP TABLE`.
* Auth + roles: login by role, `session()->regenerate()`, bcrypt, `current_password` to change password, `RoleMiddleware`, ownership checks (`supervisor_id === auth()->id()`), open-redirect guard in `NotificationController`.

## B. Database
* **RLS:** `rls_complete.sql` — RLS on every table; `app_all` (ojt_app, full CRUD) and `ro_select` (ojt_readonly). Proof: `verify_rls.sql`.
* **Storage:** local disk `storage/app/public/avatars` now; `storage.sql` defines the Supabase bucket and policy for production.
* **Connections:** one `pgsql` connection driven by `.env`; local PostgreSQL for dev/test, Supabase session pooler (SSL required) for production.
* **Environments / migrations:** `.env.local.example`, `.env.staging.example`, `.env.production.example`, `.env.testing.example`; same migrations everywhere (`migrate` vs `migrate --force`).
* **Backup / restore:** `backup.sh|ps1`, `restore.sh|ps1`, `verify_restore.sh|ps1` (table-by-table comparison = proof).

## C. Questions to prepare for
1. Why profile tables instead of one wide `users` table? (3NF; each role has different columns.)
2. Why a DB trigger for `hours` instead of PHP? (Single source of truth; works for any client; cannot be forged by mass assignment.)
3. Why inline `abort_unless` ownership checks and not Policies? (Small app, two rules; Policies are the next step.) `User::$fillable` contains `role` — why is that safe? (Only trusted code paths set it: `register()` hardcodes `student`, `AccountController` validates `in:coordinator,supervisor`.)
4. Two students clock in at the same moment? (unique index + `firstOrCreate`.)
5. Why does RLS not affect Laravel when it connects as `postgres`? (BYPASSRLS — connect as `ojt_app` to enforce.)
6. What would you improve? Login throttling (`throttle:5,1`), Policies, guard against clocking out twice, Vite build instead of CDN Tailwind, S3 disk for avatars, an API.

## D. Live-change practice ("What if…")
* Add a `phone` column to trainees: new migration → `$fillable` → `RegisterRequest`/`ProfileRequest` rule → Blade field → test.
* Change `required_hours` default: migration default + model + test.
* New rule "supervisor cannot approve a log older than 7 days": check in `AttendanceController@review` + test.
