-- ============================================================================
-- verify_rls.sql  -  PROOF for the defense. Run as the admin role:
--   psql "$ADMIN_URL" -f database/sql/verify_rls.sql
-- ============================================================================

-- 1. Is RLS enabled on every table?  (expect: rls_enabled = t for all app tables)
SELECT c.relname AS table_name, c.relrowsecurity AS rls_enabled
FROM pg_class c WHERE c.relnamespace = 'public'::regnamespace AND c.relkind = 'r' ORDER BY 1;

-- 2. The policies that exist (expect: app_all + ro_select on each table)
SELECT tablename, policyname, roles, cmd FROM pg_policies WHERE schemaname = 'public' ORDER BY 1, 2;

-- 3. The read-only role can READ ...
SET ROLE ojt_readonly;
SELECT count(*) AS users_visible_to_readonly FROM users;

-- 4. ... but cannot WRITE.   Expect: ERROR:  permission denied for table users
DELETE FROM users;
RESET ROLE;

-- 5. The app role can read and write (rolled back, nothing is changed).
BEGIN;
SET LOCAL ROLE ojt_app;
SELECT count(*) AS users_visible_to_app FROM users;
UPDATE companies SET address = address WHERE false;
ROLLBACK;
