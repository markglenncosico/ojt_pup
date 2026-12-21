-- Supervisor "pending queue" query. Run before/after to compare plans.
EXPLAIN (ANALYZE, BUFFERS)
SELECT * FROM attendance_logs WHERE status='pending' AND trainee_id IN (1,2);
-- Expect: Index Scan / Bitmap Index Scan on attendance_logs_status_trainee_id_index
-- instead of Seq Scan once the table is large (use SET enable_seqscan=off to demo on small data).
-- Compare: DROP INDEX attendance_logs_status_trainee_id_index; re-run; then php artisan migrate:fresh --seed
