<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('devices', function (Blueprint $table) {
            $table->id();
            $table->string('name', 200)->nullable();
            $table->string('device_id', 200)->nullable();
            $table->string('status', 20)->default('Active');
            $table->dateTime('created')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('devices');
    }
};
