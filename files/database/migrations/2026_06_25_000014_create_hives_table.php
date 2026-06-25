<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hives', function (Blueprint $table) {
            $table->id();
            $table->string('name', 200)->nullable();
            $table->string('category', 100)->nullable();
            $table->date('date_installed')->nullable();
            $table->string('status', 20)->nullable();
            $table->string('latitude', 100)->nullable();
            $table->string('longitude', 100)->nullable();
            $table->dateTime('created')->useCurrent();
            $table->string('updated_at', 50)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hives');
    }
};
