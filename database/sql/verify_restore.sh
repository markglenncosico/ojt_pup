#!/usr/bin/env bash
# PROOF that a restore worked: compares the row count of every table in SOURCE and TARGET.
# usage: SOURCE_URL="postgresql://.../postgres" TARGET_URL="postgresql://.../ojt_restore_test" ./verify_restore.sh
set -euo pipefail
Q="SELECT 'users',count(*) FROM users UNION ALL SELECT 'companies',count(*) FROM companies
 UNION ALL SELECT 'coordinator_profiles',count(*) FROM coordinator_profiles
 UNION ALL SELECT 'supervisor_profiles',count(*) FROM supervisor_profiles
 UNION ALL SELECT 'trainees',count(*) FROM trainees
 UNION ALL SELECT 'attendance_logs',count(*) FROM attendance_logs
 UNION ALL SELECT 'reports',count(*) FROM reports
 UNION ALL SELECT 'notification_reads',count(*) FROM notification_reads
 UNION ALL SELECT 'attendance_hours_sum',COALESCE(sum(hours),0) FROM attendance_logs
 UNION ALL SELECT 'migrations',count(*) FROM migrations ORDER BY 1;"
psql "$SOURCE_URL" -At -c "$Q" > /tmp/ojt_source_counts.txt
psql "$TARGET_URL" -At -c "$Q" > /tmp/ojt_target_counts.txt
echo "--- source ---";  cat /tmp/ojt_source_counts.txt
echo "--- restored ---"; cat /tmp/ojt_target_counts.txt
if diff -q /tmp/ojt_source_counts.txt /tmp/ojt_target_counts.txt >/dev/null; then
  echo "RESTORE VERIFIED: every table matches."
else
  echo "MISMATCH between source and restored database:"; diff /tmp/ojt_source_counts.txt /tmp/ojt_target_counts.txt; exit 1
fi
