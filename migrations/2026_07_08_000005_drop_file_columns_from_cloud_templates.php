<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropFileColumnsFromCloudTemplates extends Migration
{
    public function up()
    {
        Schema::table('cloud_templates', function (Blueprint $table) {
            $table->dropColumn(['thumbnail_path', 'zip_path', 'screenshots']);
        });
    }

    public function down()
    {
        Schema::table('cloud_templates', function (Blueprint $table) {
            $table->string('thumbnail_path')->nullable();
            $table->string('zip_path')->nullable();
            $table->json('screenshots')->nullable();
        });
    }
}
