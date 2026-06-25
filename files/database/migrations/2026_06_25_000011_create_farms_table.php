<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('farms', function (Blueprint $table) {
            $table->id();
            $table->string('name', 200)->nullable();
            $table->string('size', 100)->nullable();
            $table->string('city', 200)->nullable();
            $table->string('address', 200)->nullable();
            $table->string('latitude', 100)->nullable();
            $table->string('longitude', 100)->nullable();
            $table->dateTime('created')->useCurrent();
            $table->unsignedBigInteger('province_id')->nullable();
            $table->string('updated_at', 50)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('farms');
    }
};
