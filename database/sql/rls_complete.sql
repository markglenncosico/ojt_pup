-- ============================================================================
-- rls_complete.sql  -  Row Level Security for EVERY application table.
-- Run as the admin role (postgres) AFTER `php artisan migrate` and AFTER roles.sql.
-- Safe to run again (idempotent). Works on Supabase AND on plain local PostgreSQL.
--
-- Why this file exists: rls.sql only wrote policies for 2 tables, and it fails on
-- local PostgreSQL because the Supabase roles anon / authenticated do not exist there.
--
-- Design:
--   * RLS is ON for every table, so Supabase's public REST API (anon / authenticated keys) gets NOTHING.
--   * ojt_app      (used by Laravel)      : full CRUD through the policy "app_all".
--   * ojt_readonly (reporting / backup)   : SELECT only through the policy "ro_select".
--   * Roles with BYPASSRLS (postgres, the Supabase owner role) ignore RLS - that is why Laravel
--     should connect as ojt_app in production if you want the policies to apply to the app itself.
-- ============================================================================
DO $$
DECLARE
  t text;
  tables text[] := ARRAY['users','companies','coordinator_profiles','supervisor_profiles',
                         'trainees','attendance_logs','reports','notification_reads','migrations'];
BEGIN
  IF NOT EXISTS (SELECT 1 FROM pg_roles WHERE rolname = 'ojt_app')
     OR NOT EXISTS (SELECT 1 FROM pg_roles WHERE rolname = 'ojt_readonly') THEN
    RAISE EXCEPTION 'Run roles.sql first: roles ojt_app / ojt_readonly do not exist.';
  END IF;

  FOREACH t IN ARRAY tables LOOP
    CONTINUE WHEN to_regclass(format('public.%I', t)) IS NULL;      -- table not migrated yet

    EXECUTE format('ALTER TABLE public.%I ENABLE ROW LEVEL SECURITY', t);

    -- Supabase only: close the REST API. Skipped automatically on local PostgreSQL.
    IF EXISTS (SELECT 1 FROM pg_roles WHERE rolname = 'anon') THEN
      EXECUTE format('REVOKE ALL ON public.%I FROM anon', t);
    END IF;
    IF EXISTS (SELECT 1 FROM pg_roles WHERE rolname = 'authenticated') THEN
      EXECUTE format('REVOKE ALL ON public.%I FROM authenticated', t);
    END IF;

    -- Remove old policy names (rls.sql used app_all / app_all_users), then recreate cleanly.
    EXECUTE format('DROP POLICY IF EXISTS app_all       ON public.%I', t);
    EXECUTE format('DROP POLICY IF EXISTS app_all_users ON public.%I', t);
    EXECUTE format('DROP POLICY IF EXISTS ro_select     ON public.%I', t);

    EXECUTE format('CREATE POLICY app_all   ON public.%I FOR ALL    TO ojt_app      USING (true) WITH CHECK (true)', t);
    EXECUTE format('CREATE POLICY ro_select ON public.%I FOR SELECT TO ojt_readonly USING (true)', t);

    -- Privileges (RLS filters rows; GRANT decides which commands are allowed at all).
    EXECUTE format('GRANT SELECT, INSERT, UPDATE, DELETE ON public.%I TO ojt_app', t);
    EXECUTE format('GRANT SELECT ON public.%I TO ojt_readonly', t);
  END LOOP;
END $$;

GRANT USAGE, SELECT ON ALL SEQUENCES IN SCHEMA public TO ojt_app;
