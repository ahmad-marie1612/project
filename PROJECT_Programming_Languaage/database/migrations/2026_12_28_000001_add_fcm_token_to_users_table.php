<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('users', 'user_token') && ! Schema::hasColumn('users', 'fcm_token')) {
            Schema::table('users', function (Blueprint $table) {
                $table->renameColumn('user_token', 'fcm_token');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'fcm_token') && ! Schema::hasColumn('users', 'user_token')) {
            Schema::table('users', function (Blueprint $table) {
                $table->renameColumn('fcm_token', 'user_token');
            });
        }
    }
};
