<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('farm_assignments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('farm_id')->nullable();
            $table->unsignedBigInteger('farmer_id')->nullable();
            $table->boolean('active')->default(1);
            $table->dateTime('created')->useCurrent();
            $table->date('date_assigned')->nullable();
            $table->unsignedBigInteger('partner_id')->nullable();
            $table->string('updated_at', 40)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('farm_assignments');
    }
};
