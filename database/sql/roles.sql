-- Run as the postgres admin. Two roles, different privileges.
CREATE ROLE ojt_app      LOGIN PASSWORD 'change_me_app';   -- Laravel uses this: read/write
CREATE ROLE ojt_readonly LOGIN PASSWORD 'change_me_ro';    -- reporting/backup: read only
GRANT USAGE ON SCHEMA public TO ojt_app, ojt_readonly;
GRANT SELECT,INSERT,UPDATE,DELETE ON ALL TABLES IN SCHEMA public TO ojt_app;
GRANT USAGE,SELECT ON ALL SEQUENCES IN SCHEMA public TO ojt_app;
GRANT SELECT ON ALL TABLES IN SCHEMA public TO ojt_readonly;
-- Proof: connect as ojt_readonly, then  DELETE FROM users;  -> ERROR: permission denied
