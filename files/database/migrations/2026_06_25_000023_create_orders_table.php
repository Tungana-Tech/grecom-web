<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('name', 200)->nullable();
            $table->string('email', 200)->nullable();
            $table->string('phone', 100)->nullable();
            $table->text('address')->nullable();
            $table->string('payment_method', 100)->nullable();
            $table->float('total')->default(0);
            $table->string('status', 100)->nullable();
            $table->string('order_no', 200)->nullable();
            $table->dateTime('created')->useCurrent();
            $table->unsignedBigInteger('province_id')->nullable();
            $table->unsignedBigInteger('city')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
