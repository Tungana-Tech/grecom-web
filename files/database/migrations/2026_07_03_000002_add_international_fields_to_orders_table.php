<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // NULL = domestic (DRC). Non-null = international country id
            $table->unsignedBigInteger('country_id')->nullable()->after('city');
            // Free-text city for international orders
            $table->string('intl_city', 200)->nullable()->after('country_id');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['country_id', 'intl_city']);
        });
    }
};
