<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE damage_reports MODIFY COLUMN status ENUM('open', 'in_progress', 'resolved', 'cancelled', 'rejected') DEFAULT 'open'");
        } elseif (DB::getDriverName() === 'sqlite') {
            Schema::table('damage_reports', function (Blueprint $table) {
                $table->string('status')->default('open')->change();
            });
        }

        if (! Schema::hasColumn('damage_reports', 'rejection_reason')) {
            Schema::table('damage_reports', function (Blueprint $table) {
                $table->text('rejection_reason')->nullable()->after('status');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('damage_reports', 'rejection_reason')) {
            Schema::table('damage_reports', function (Blueprint $table) {
                $table->dropColumn('rejection_reason');
            });
        }

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE damage_reports MODIFY COLUMN status ENUM('open', 'in_progress', 'resolved', 'cancelled') DEFAULT 'open'");
        }
    }
};
