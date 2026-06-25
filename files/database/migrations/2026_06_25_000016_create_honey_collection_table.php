<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('honey_collection', function (Blueprint $table) {
            $table->id();
            $table->date('date_collected');
            $table->unsignedBigInteger('farm_id')->nullable();
            $table->float('qty')->default(0);
            $table->text('comment')->nullable();
            $table->string('batch_id', 200)->nullable();
            $table->unsignedBigInteger('recorded_by')->nullable();
            $table->dateTime('created')->useCurrent();
            $table->boolean('farmer_approved')->default(1);
            $table->text('extraction_method')->nullable();
            $table->text('equipments_used')->nullable();
            $table->unsignedBigInteger('farmer_id')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('honey_collection');
    }
};
