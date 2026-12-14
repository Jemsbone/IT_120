<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('coffee_shop_admin', 'remember_token')) {
            Schema::table('coffee_shop_admin', function (Blueprint $table) {
                $table->rememberToken();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('coffee_shop_admin', 'remember_token')) {
            Schema::table('coffee_shop_admin', function (Blueprint $table) {
                $table->dropRememberToken();
            });
        }
    }
};
