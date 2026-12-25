<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('cloud_clients', 'verified_at')) {
            Schema::table('cloud_clients', function (Blueprint $table) {
                $table->timestamp('verified_at')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('cloud_clients', 'verified_at')) {
            Schema::table('cloud_clients', function (Blueprint $table) {
                $table->dropColumn('verified_at');
            });
        }
    }
};
