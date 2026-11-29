<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('room_transfer_requests', function (Blueprint $table) {
            $table->text('rejection_reason')->nullable()->after('reason');
            $table->date('move_date')->nullable()->after('rejection_reason');
        });
    }

    public function down(): void
    {
        Schema::table('room_transfer_requests', function (Blueprint $table) {
            $table->dropColumn(['rejection_reason', 'move_date']);
        });
    }
};
