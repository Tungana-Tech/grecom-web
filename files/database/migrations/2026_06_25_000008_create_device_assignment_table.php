<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('device_assignment', function (Blueprint $table) {
            $table->id();
            $table->string('device_id', 100)->nullable();
            $table->unsignedBigInteger('hive_id');
            $table->date('date_assigned')->nullable();
            $table->dateTime('created')->useCurrent();
            $table->string('status', 20)->default('Active');
            $table->date('last_updated')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('device_assignment');
    }
};
