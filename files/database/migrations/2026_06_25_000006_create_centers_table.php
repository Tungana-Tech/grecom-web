<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('centers', function (Blueprint $table) {
            $table->id();
            $table->string('name', 200)->nullable();
            $table->string('city', 100)->nullable();
            $table->string('address', 200)->nullable();
            $table->string('center_type', 100)->nullable();
            $table->dateTime('created')->useCurrent();
            $table->unsignedBigInteger('province_id')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('centers');
    }
};
