#!/usr/bin/env bash
# usage: TARGET_URL="postgresql://.../ojt_restore_test" ./restore.sh backups/file.dump
set -euo pipefail
pg_restore --clean --if-exists --no-owner -d "$TARGET_URL" "$1"
psql "$TARGET_URL" -c "SELECT (SELECT count(*) FROM users) users,(SELECT count(*) FROM attendance_logs) logs;"
echo "Restore proven: compare these counts with the source DB."
