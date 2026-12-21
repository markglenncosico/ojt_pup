# Windows version of backup.sh.   usage:  .\database\sql\backup.ps1 -DbUrl "postgresql://user:pass@host:5432/postgres"
# Needs pg_dump on PATH (installed with PostgreSQL). Use a pg_dump version >= the server version (Supabase = 17).
param([Parameter(Mandatory = $true)][string]$DbUrl, [string]$OutDir = "backups")
$ErrorActionPreference = "Stop"
New-Item -ItemType Directory -Force -Path $OutDir | Out-Null
$file = Join-Path $OutDir ("ojt_{0}.dump" -f (Get-Date -Format "yyyyMMdd_HHmmss"))
pg_dump $DbUrl --no-owner --no-privileges --schema=public -Fc -f $file
if ($LASTEXITCODE -ne 0) { throw "pg_dump failed" }
Write-Host "Backup OK: $file ($([math]::Round((Get-Item $file).Length / 1KB, 1)) KB)"
