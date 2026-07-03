<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Make email nullable so beekeepers without email can be registered
        Schema::table('users', function (Blueprint $table) {
            $table->string('email')->nullable()->change();
        });

        // Add hive type counts to farms (apiaries)
        Schema::table('farms', function (Blueprint $table) {
            $table->unsignedInteger('traditional_hives')->default(0)->after('address');
            $table->unsignedInteger('modern_hives')->default(0)->after('traditional_hives');
            $table->unsignedInteger('connected_hives')->default(0)->after('modern_hives');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('email')->nullable(false)->change();
        });

        Schema::table('farms', function (Blueprint $table) {
            $table->dropColumn(['traditional_hives', 'modern_hives', 'connected_hives']);
        });
    }
};
