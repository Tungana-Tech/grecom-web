<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_settings', function (Blueprint $table) {
            $table->id();
            $table->float('farmer_price_per_kg')->default(0);
            $table->dateTime('created')->useCurrent();
            $table->string('currency', 50)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_settings');
    }
};
