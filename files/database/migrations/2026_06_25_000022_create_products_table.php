<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->text('name')->nullable();
            $table->text('image')->nullable();
            $table->text('description')->nullable();
            $table->float('price')->default(0);
            $table->dateTime('created')->useCurrent();
            $table->unsignedBigInteger('province_id')->nullable();
            $table->unsignedBigInteger('city_id')->nullable();
            $table->text('address')->nullable();
            $table->string('status', 50)->nullable();
            $table->string('cooperative_id', 50)->nullable();
            $table->string('location', 200)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
