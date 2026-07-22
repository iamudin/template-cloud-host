<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCloudPurchasesTable extends Migration
{
    public function up()
    {
        Schema::create('cloud_purchases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cloud_client_id')->constrained('cloud_clients')->onDelete('cascade');
            $table->foreignUuid('cloud_template_id')->constrained('cloud_templates')->onDelete('cascade');
            $table->string('status')->default('pending'); // pending, paid, failed, expired
            $table->string('payment_method')->nullable();
            $table->integer('amount')->default(0);
            $table->string('snap_token')->nullable();
            $table->string('order_id')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('cloud_purchases');
    }
}
