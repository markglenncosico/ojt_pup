# Windows version of verify_restore.sh.
# usage: .\database\sql\verify_restore.ps1 -SourceUrl "postgresql://.../postgres" -TargetUrl "postgresql://.../ojt_restore_test"
param([Parameter(Mandatory = $true)][string]$SourceUrl, [Parameter(Mandatory = $true)][string]$TargetUrl)
$q = @"
SELECT 'users',count(*) FROM users UNION ALL SELECT 'companies',count(*) FROM companies
UNION ALL SELECT 'coordinator_profiles',count(*) FROM coordinator_profiles
UNION ALL SELECT 'supervisor_profiles',count(*) FROM supervisor_profiles
UNION ALL SELECT 'trainees',count(*) FROM trainees
UNION ALL SELECT 'attendance_logs',count(*) FROM attendance_logs
UNION ALL SELECT 'reports',count(*) FROM reports
UNION ALL SELECT 'notification_reads',count(*) FROM notification_reads
UNION ALL SELECT 'attendance_hours_sum',COALESCE(sum(hours),0) FROM attendance_logs
UNION ALL SELECT 'migrations',count(*) FROM migrations ORDER BY 1;
"@
$src = (psql $SourceUrl -At -c $q) -join "`n"
$dst = (psql $TargetUrl -At -c $q) -join "`n"
Write-Host "--- source ---`n$src`n--- restored ---`n$dst"
if ($src -eq $dst) { Write-Host "RESTORE VERIFIED: every table matches." -ForegroundColor Green }
else { Write-Host "MISMATCH between source and restored database." -ForegroundColor Red; exit 1 }
