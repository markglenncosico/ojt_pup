# Deployment, environments, database operations

## 1. Environments
| Environment | Database | Config file | `APP_DEBUG` |
|---|---|---|---|
| Development (dev) | local PostgreSQL `ojt_local` | `.env` (from `.env.local.example`) | true |
| Testing | local PostgreSQL `ojt_test` | `.env.testing` (from `.env.testing.example`) | true |
| Staging | separate Supabase project | `.env.staging` (from `.env.staging.example`) | false |
| Production | Supabase project | `.env` / server variables (from `.env.production.example`) | **false** |

* `config/database.php` reads **every** connection value from `.env`. Nothing is hardcoded, so the same code runs on local PostgreSQL and on Supabase; only `.env` changes (`DB_HOST`, `DB_USERNAME`, `DB_PASSWORD`, `DB_SSLMODE`).
* Laravel picks the file by environment: `php artisan migrate --env=staging` loads `.env.staging`; PHPUnit sets `APP_ENV=testing` and loads `.env.testing`.
* Supabase: use the **Session pooler** string (port 5432). The transaction pooler (6543) does not support Laravel's prepared statements.
* `DB_SSLMODE=require` for Supabase, `prefer` for local.

## 2. Same migrations everywhere
```
php artisan migrate                 # dev/staging: apply new migrations
php artisan migrate:fresh --seed    # dev/testing ONLY: drops everything, reseeds
php artisan migrate --force         # production: --force is required, never use migrate:fresh
php artisan migrate:status          # shows which migrations ran on that environment
```
The trigger migration is PostgreSQL-specific (PL/pgSQL), which is why local and production are both PostgreSQL and tests run on PostgreSQL (not SQLite).

## 3. Production checklist
1. `APP_ENV=production`, `APP_DEBUG=false`, a **new** `APP_KEY` (`php artisan key:generate --show`).
2. Rotate any password that was ever shared or committed; set a strong `SUPERADMIN_PASSWORD` (or run `php artisan ojt:create-superadmin`).
3. `composer install --no-dev --optimize-autoloader`
4. `php artisan migrate --force`, then `php artisan config:cache route:cache view:cache`, and `php artisan storage:link`.
5. Database hardening: run `roles.sql` → `rls_complete.sql` (as admin), then make Laravel connect as `ojt_app` (CRUD only, no DDL).
6. HTTPS only: `SESSION_SECURE_COOKIE=true`, `SESSION_ENCRYPT=true`.
7. Remove the CDN Tailwind script for a real release (build with Vite) — the CDN build is meant for development.

## 4. RLS and roles (database/sql)
| File | What it does |
|---|---|
| `roles.sql` | creates `ojt_app` (CRUD) and `ojt_readonly` (SELECT only) |
| `rls_complete.sql` | RLS ON for all tables; policy `app_all` for `ojt_app`, `ro_select` for `ojt_readonly`; closes Supabase `anon`/`authenticated`; works on Supabase and local |
| `verify_rls.sql` | proof: RLS flags, policy list, read-only role gets `permission denied` on DELETE |
| `rls.sql` | the first version (2 tables only) — superseded by `rls_complete.sql` |

Run order: migrate → `roles.sql` → `rls_complete.sql` → `verify_rls.sql`.
Note: roles with `BYPASSRLS` (`postgres`, the Supabase owner) ignore RLS. RLS therefore protects the Supabase REST API, and protects the app itself only when Laravel connects as `ojt_app`.

## 5. Storage
* **Now:** profile pictures are saved on the Laravel `public` disk → `storage/app/public/avatars` (served by `storage:link`). Validation: `image|mimes:jpg,jpeg,png,webp|max:10240`.
* **Supabase option:** `storage.sql` creates the `avatars` bucket (10 MB limit, image MIME types only) and a read-only public policy; uploads would be server-side only (no insert policy for `anon`/`authenticated`). Using the bucket from Laravel needs an S3 disk (`league/flysystem-aws-s3-v3`) — not enabled in the current code.

## 6. Backup and restore (proven, not assumed)
```
# 1) backup (bash)                      DB_URL="postgresql://user:pass@host:5432/postgres" ./database/sql/backup.sh
#    backup (Windows PowerShell)        .\database\sql\backup.ps1 -DbUrl "postgresql://..."
# 2) create an EMPTY test database       createdb -U postgres ojt_restore_test
# 3) restore into the test database      TARGET_URL="postgresql://postgres:pw@localhost:5432/ojt_restore_test" ./database/sql/restore.sh backups/ojt_YYYYMMDD_HHMMSS.dump
#    (Windows)                           .\database\sql\restore.ps1 -TargetUrl "..." -DumpFile backups\ojt_....dump
# 4) PROOF: compare every table          SOURCE_URL="..." TARGET_URL="..." ./database/sql/verify_restore.sh      (or verify_restore.ps1)
```
Expected last line: `RESTORE VERIFIED: every table matches.` Keep that terminal output (screenshot) as evidence for the defense.
* The dump contains schema + data + the trigger function + the `migrations` table, so a restored database is immediately usable.
* `pg_dump` must be the same major version as the server or newer (Supabase runs PostgreSQL 17).
* Uploaded avatars live on disk, not in the database: back up `storage/app/public/avatars` too.
* Never restore straight over production; restore to a test database, verify, then decide.

## 7. Running the tests
```
createdb -U postgres ojt_test
copy .env.testing.example .env.testing      # then put your local postgres password inside
php artisan test                            # or: vendor\bin\phpunit
```
`tests/TestCase.php` refuses to run unless the database name ends in `_test` and the host is not Supabase, because `RefreshDatabase` drops all tables.
