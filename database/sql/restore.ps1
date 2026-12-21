# Windows version of restore.sh.   usage:
#   .\database\sql\restore.ps1 -TargetUrl "postgresql://postgres:pw@localhost:5432/ojt_restore_test" -DumpFile backups\ojt_YYYYMMDD_HHMMSS.dump
# ALWAYS restore into a separate test database first - never straight over production.
param([Parameter(Mandatory = $true)][string]$TargetUrl, [Parameter(Mandatory = $true)][string]$DumpFile)
$ErrorActionPreference = "Stop"
pg_restore --clean --if-exists --no-owner -d $TargetUrl $DumpFile
if ($LASTEXITCODE -ne 0) { Write-Warning "pg_restore finished with warnings (normal on --clean for objects that did not exist yet)." }
psql $TargetUrl -c "SELECT (SELECT count(*) FROM users) users, (SELECT count(*) FROM attendance_logs) logs;"
Write-Host "Now run verify_restore.ps1 to compare every table with the source."
