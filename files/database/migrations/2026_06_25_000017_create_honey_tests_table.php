<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('honey_tests', function (Blueprint $table) {
            $table->id();
            $table->date('date_tested')->nullable();
            $table->unsignedBigInteger('transportation_id')->nullable();
            $table->float('qty')->default(0);
            $table->string('moisture', 20)->nullable();
            $table->string('ph', 20)->nullable();
            $table->string('status', 50)->nullable();
            $table->unsignedBigInteger('recorded_by')->nullable();
            $table->dateTime('created')->useCurrent();
            $table->string('reference_number', 100)->nullable();
            $table->text('hmf')->nullable();
            $table->text('enzymatic_activity')->nullable();
            $table->text('sugar_profile')->nullable();
            $table->text('microbiological_tests')->nullable();
            $table->text('residue_analysis')->nullable();
            $table->string('test_stage', 30)->nullable();
            $table->unsignedBigInteger('collection_id')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('honey_tests');
    }
};
