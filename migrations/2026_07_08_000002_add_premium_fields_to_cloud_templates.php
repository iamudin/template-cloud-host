<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPremiumFieldsToCloudTemplates extends Migration
{
    public function up()
    {
        Schema::table('cloud_templates', function (Blueprint $table) {
            $table->string('version')->nullable();
            $table->text('description')->nullable();
            $table->string('author')->nullable();
            $table->boolean('is_premium')->default(false);
            $table->integer('price')->default(0);
        });
    }

    public function down()
    {
        Schema::table('cloud_templates', function (Blueprint $table) {
            $table->dropColumn(['version', 'description', 'author', 'is_premium', 'price']);
        });
    }
}
