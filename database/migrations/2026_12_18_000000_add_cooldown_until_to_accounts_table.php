<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('accounts') && ! Schema::hasColumn('accounts', 'cooldown_until')) {
            Schema::table('accounts', function (Blueprint $table): void {
                $table->dateTime('cooldown_until')->nullable()->index();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('accounts') && Schema::hasColumn('accounts', 'cooldown_until')) {
            Schema::table('accounts', function (Blueprint $table): void {
                $table->dropColumn('cooldown_until');
            });
        }
    }
};
