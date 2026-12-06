<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('tenants', 'due_day')) {
            if (DB::getDriverName() === 'mysql') {
                DB::statement('ALTER TABLE tenants MODIFY COLUMN due_day TINYINT NULL');
            } else {
                Schema::table('tenants', function (Blueprint $table) {
                    $table->tinyInteger('due_day')->nullable()->change();
                });
            }
        }
    }

    public function down(): void
    {
        // Tidak mengembalikan ke NOT NULL agar data dengan due_day NULL tetap aman
    }
};
