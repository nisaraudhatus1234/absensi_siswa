<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void {
        DB::statement("ALTER TABLE kehadiran MODIFY COLUMN status ENUM('Hadir', 'Izin', 'Sakit', 'Alpa', 'Terlambat') NOT NULL DEFAULT 'Hadir'");
    }

    public function down(): void {
        DB::statement("ALTER TABLE kehadiran MODIFY COLUMN status ENUM('Hadir', 'Izin', 'Sakit', 'Alpa') NOT NULL DEFAULT 'Hadir'");
    }
};