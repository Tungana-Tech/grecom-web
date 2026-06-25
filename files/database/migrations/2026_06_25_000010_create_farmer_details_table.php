<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('farmer_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('category', 200)->nullable();
            $table->string('farmer_number', 100)->nullable();
            $table->text('payment_method')->nullable();
            $table->text('payment_reference')->nullable();
            $table->unsignedBigInteger('cluster_id')->nullable();
            $table->unsignedBigInteger('cooperative_id')->nullable();
            $table->unsignedBigInteger('province_id')->nullable();
            $table->string('updated_at', 40)->nullable();
            $table->dateTime('created')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('farmer_details');
    }
};
