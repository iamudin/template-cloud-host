<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('cloud_installs')) {
            Schema::create('cloud_installs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('cloud_client_id')->constrained('cloud_clients')->onDelete('cascade');
                $table->foreignUuid('cloud_template_id')->constrained('cloud_templates')->onDelete('cascade');
                $table->string('version')->nullable();
                $table->string('kind')->default('baru'); // baru, update, ulang
                $table->string('ip', 45)->nullable();
                $table->timestamps();
                $table->index('created_at');
            });
        }

        if (!Schema::hasColumn('cloud_clients', 'last_seen_at')) {
            Schema::table('cloud_clients', function (Blueprint $table) {
                $table->timestamp('last_seen_at')->nullable();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('cloud_installs');
        if (Schema::hasColumn('cloud_clients', 'last_seen_at')) {
            Schema::table('cloud_clients', function (Blueprint $table) {
                $table->dropColumn('last_seen_at');
            });
        }
    }
};
