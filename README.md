# OJT TrackMaster — Laravel + Supabase PostgreSQL
## Run
```
composer install   (only if vendor/ is missing)
# edit .env  -> DB_HOST / DB_USERNAME / DB_PASSWORD from Supabase > Connect > Session pooler
php artisan config:clear
php artisan migrate:fresh --seed
php artisan serve
```
Seed logins (password `password`): superadmin@ojt.test · coordinator@ojt.test · supervisor@ojt.test · student@ojt.test
The Superadmin (developer) account comes from `SUPERADMIN_EMAIL` / `SUPERADMIN_PASSWORD` in `.env` (seeded), or run `php artisan ojt:create-superadmin` at any time.

## Flow
Superadmin creates the Coordinator → Coordinator adds companies → Superadmin creates Supervisors → Students register, pick a company, then only that company's supervisors appear.
Login has a Student / Supervisor / Coordinator selector; the Superadmin is recognised by the email itself. Each role lands on its own dashboard. Only students can register.

## ERD
```mermaid
erDiagram
 users ||--o| trainees : "student profile"
 users ||--o| supervisor_profiles : "supervisor profile"
 users ||--o| coordinator_profiles : "coordinator profile"
 companies ||--o{ trainees : hosts
 companies ||--o{ supervisor_profiles : employs
 users ||--o{ trainees : "supervises (supervisor_id)"
 users ||--o{ companies : "created_by"
 trainees ||--o{ attendance_logs : has
 trainees ||--o{ reports : submits
```
## Rubric map (defense notes)
- MVC flow: routes/web.php → RoleMiddleware → Controller → Eloquent Model → Blade view.
- Migrations/Eloquent: one migration file per table (plus one for the trigger), `migrate:fresh --seed` runs clean; relations in app/Models.
- Validation & mass assignment: Form Requests (`RegisterRequest`, `CompanyRequest`) + `$fillable` whitelists. CRUD: attendance, reports, companies.
- Auth & roles: login-by-role, 3 registration flows, `RoleMiddleware` route protection (403 on wrong role).
- Normalization (3NF): identity in `users`; role data in profile tables; company is its own entity; FKs use RESTRICT so companies with users can't be deleted.
- Index/EXPLAIN/trigger: `database/sql/explain.sql`, composite index `(status, trainee_id)`, trigger `compute_hours`.
- Roles/privileges + RLS: `roles.sql`, `rls.sql`. Backup/restore: `backup.sh`, `restore.sh`.
- Efficient queries: `withSum`, `withCount`, eager loading (no N+1).
- Profile editing: ProfileController + ProfileRequest (role-specific fields, optional password change with current-password check).
- Profile (picture, nickname, bio, role details) and Settings (name, email, password) are separate pages. Avatars are saved in `storage/app/public/avatars`; run `php artisan storage:link` once.
- Bell icon = notifications built from live data (`app/Support/Notifications.php`). Reports are daily (`report_date`), one per trainee per day. Profile photos of any size are resized in the browser before upload.
- Notifications have read/unread state (`notification_reads` table, `NotificationController`): unread = highlighted with a blue dot and counted on the bell; click one or use *Mark all as read*.
- UI theme: PUP maroon and gold. The logo and background photos are in `public/images/`; colors are defined in `resources/views/partials/head.blade.php`.

## Tests, environments and database operations (added)
- **PHPUnit:** `tests/Unit` + `tests/Feature` (auth, registration, company CRUD, attendance, reports, accounts, DB integrity, uploads, security). Setup: `createdb ojt_test`, copy `.env.testing.example` → `.env.testing`, run `php artisan test`. Tests never touch Supabase (guard in `tests/TestCase.php`).
- **Environments:** `.env.local.example`, `.env.staging.example`, `.env.production.example`, `.env.testing.example`. `config/database.php` now reads the PostgreSQL settings from `.env` (nothing hardcoded).
- **Database (database/sql):** `roles.sql`, `rls_complete.sql` (RLS on all tables), `verify_rls.sql`, `storage.sql` (Supabase bucket + policies), `backup.sh|ps1`, `restore.sh|ps1`, `verify_restore.sh|ps1`.
- **Docs:** `DEPLOYMENT.md` (environments, deployment, backup/restore steps) and `DEFENSE_NOTES.md` (talking points and likely questions).
