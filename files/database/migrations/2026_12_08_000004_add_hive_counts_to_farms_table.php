<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('farms', function (Blueprint $table) {
            $table->unsignedInteger('hive_langstroth')->default(0)->after('size');
            $table->unsignedInteger('hive_ktb')->default(0)->after('hive_langstroth');
            $table->unsignedInteger('hive_log')->default(0)->after('hive_ktb');
            $table->unsignedInteger('total_hives')->default(0)->after('hive_log');
        });
    }

    public function down(): void
    {
        Schema::table('farms', function (Blueprint $table) {
            $table->dropColumn(['hive_langstroth', 'hive_ktb', 'hive_log', 'total_hives']);
        });
    }
};
