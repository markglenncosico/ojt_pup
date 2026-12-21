<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// Database function + trigger: sets attendance_logs.hours automatically whenever time_out is saved.
return new class extends Migration {
    public function up(): void {
        DB::unprepared("
        CREATE OR REPLACE FUNCTION compute_hours() RETURNS trigger AS \$\$
        BEGIN
          IF NEW.time_out IS NOT NULL THEN
            NEW.hours := ROUND(EXTRACT(EPOCH FROM (NEW.time_out - NEW.time_in))/3600.0, 2);
          END IF; RETURN NEW;
        END \$\$ LANGUAGE plpgsql;
        CREATE TRIGGER trg_compute_hours BEFORE INSERT OR UPDATE ON attendance_logs
        FOR EACH ROW EXECUTE FUNCTION compute_hours();");
    }
    public function down(): void {
        DB::unprepared('DROP TRIGGER IF EXISTS trg_compute_hours ON attendance_logs; DROP FUNCTION IF EXISTS compute_hours();');
    }
};
