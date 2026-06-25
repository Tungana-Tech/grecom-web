<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('location_region', function (Blueprint $table) {
            $table->string('id', 255)->primary();
            $table->string('name', 128);
            $table->string('description', 255)->nullable();
            $table->string('longitude', 255)->nullable();
            $table->string('latitude', 255)->nullable();
            $table->dateTime('createdAt');
            $table->dateTime('updatedAt');
            $table->unsignedBigInteger('province_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('location_region');
    }
};
