<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hive_assignment', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('hive_id');
            $table->unsignedBigInteger('farm_id');
            $table->date('date_assigned')->nullable();
            $table->string('status', 20)->nullable();
            $table->dateTime('created')->useCurrent();
            $table->string('updated_at', 50)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hive_assignment');
    }
};
