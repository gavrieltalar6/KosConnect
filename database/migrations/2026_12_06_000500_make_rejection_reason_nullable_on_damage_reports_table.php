<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('damage_reports', 'rejection_reason')) {
            if (DB::getDriverName() === 'mysql') {
                DB::statement('ALTER TABLE damage_reports MODIFY COLUMN rejection_reason TEXT NULL');
            } else {
                Schema::table('damage_reports', function (Blueprint $table) {
                    $table->text('rejection_reason')->nullable()->change();
                });
            }
        } else {
            Schema::table('damage_reports', function (Blueprint $table) {
                $table->text('rejection_reason')->nullable()->after('status');
            });
        }
    }

    public function down(): void
    {
        // Tidak mengembalikan ke NOT NULL agar insert laporan baru tetap aman
    }
};

