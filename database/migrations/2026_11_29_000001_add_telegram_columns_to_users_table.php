<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'telegram_chat_id')) {
                $table->unsignedBigInteger('telegram_chat_id')->nullable()->unique()->after('is_active');
            }
            if (! Schema::hasColumn('users', 'telegram_link_token')) {
                $table->string('telegram_link_token')->nullable()->unique()->after('telegram_chat_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $columns = [];
            if (Schema::hasColumn('users', 'telegram_link_token')) {
                $columns[] = 'telegram_link_token';
            }
            if (Schema::hasColumn('users', 'telegram_chat_id')) {
                $columns[] = 'telegram_chat_id';
            }
            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
