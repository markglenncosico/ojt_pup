#!/usr/bin/env bash
# usage: DB_URL="postgresql://user:pass@host:5432/postgres" ./backup.sh
set -euo pipefail
mkdir -p backups; F="backups/ojt_$(date +%Y%m%d_%H%M%S).dump"
pg_dump "$DB_URL" --no-owner --no-privileges --schema=public -Fc -f "$F" && echo "Backup OK: $F"
