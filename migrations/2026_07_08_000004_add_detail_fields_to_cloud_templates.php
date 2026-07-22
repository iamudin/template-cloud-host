<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDetailFieldsToCloudTemplates extends Migration
{
    public function up()
    {
        Schema::table('cloud_templates', function (Blueprint $table) {
            $table->string('demo_url')->nullable();
            $table->json('screenshots')->nullable();
        });
    }

    public function down()
    {
        Schema::table('cloud_templates', function (Blueprint $table) {
            $table->dropColumn(['demo_url', 'screenshots']);
        });
    }
}
