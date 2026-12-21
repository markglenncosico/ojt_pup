-- Row Level Security. Supabase exposes public tables through its REST API, so RLS must be ON.
-- Laravel connects with a direct DB role (not anon/authenticated), so the REST API gets NO access.
DO $$ DECLARE t text; BEGIN
  FOR t IN SELECT unnest(ARRAY['users','companies','coordinator_profiles','supervisor_profiles','trainees','attendance_logs','reports']) LOOP
    EXECUTE format('ALTER TABLE %I ENABLE ROW LEVEL SECURITY', t);
    EXECUTE format('REVOKE ALL ON %I FROM anon, authenticated', t);
  END LOOP; END $$;
-- App role (from roles.sql) keeps full CRUD through an explicit policy:
CREATE POLICY app_all ON attendance_logs FOR ALL TO ojt_app USING (true) WITH CHECK (true);
CREATE POLICY app_all_users ON users FOR ALL TO ojt_app USING (true) WITH CHECK (true);
-- Read-only reporting role may only SELECT:
CREATE POLICY ro_select ON attendance_logs FOR SELECT TO ojt_readonly USING (true);
-- Repeat the same two policies for the other tables, or use FORCE ROW LEVEL SECURITY for stricter setups.
