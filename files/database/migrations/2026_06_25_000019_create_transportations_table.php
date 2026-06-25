<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transportations', function (Blueprint $table) {
            $table->id();
            $table->string('reference_number', 200)->nullable();
            $table->date('dispatch_date')->nullable();
            $table->string('source_type', 100)->nullable();
            $table->unsignedBigInteger('destination_center_id')->nullable();
            $table->unsignedBigInteger('transporter_id')->nullable();
            $table->unsignedBigInteger('collection_id')->nullable();
            $table->float('qty_sent')->default(0);
            $table->string('collection_batch_id', 200)->nullable();
            $table->unsignedBigInteger('source_farm_id')->nullable();
            $table->unsignedBigInteger('source_center_id')->nullable();
            $table->string('status', 40)->nullable();
            $table->dateTime('created')->useCurrent();
            $table->float('qty_received')->default(0);
            $table->date('date_received')->nullable();
            $table->text('comment')->nullable();
            $table->date('last_updated')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transportations');
    }
};
