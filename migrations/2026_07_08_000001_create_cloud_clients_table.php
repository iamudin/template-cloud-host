<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCloudClientsTable extends Migration
{
    public function up()
    {
        Schema::create('cloud_clients', function (Blueprint $table) {
            $table->id();
            $table->string('domain')->unique();
            $table->string('api_key')->unique();
            $table->string('server_ip')->nullable();
            $table->string('php_version')->nullable();
            $table->string('os')->nullable();
            $table->text('user_agent')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('cloud_clients');
    }
}
