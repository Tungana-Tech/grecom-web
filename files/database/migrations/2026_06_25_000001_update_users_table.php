<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['email_verified_at', 'remember_token']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('created_at', 'created');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->text('user_hash')->nullable()->after('password');
            $table->string('phone', 30)->nullable()->after('email');
            $table->string('city', 100)->nullable()->after('phone');
            $table->string('address', 200)->nullable()->after('city');
            $table->integer('role')->default(0)->after('address');
            $table->string('gender', 20)->nullable()->after('role');
            $table->string('dob', 150)->nullable()->after('gender');
            $table->string('national_id', 30)->nullable()->after('dob');
            $table->text('photo')->nullable()->after('national_id');
            $table->date('last_login_date')->nullable()->after('photo');
            $table->boolean('active')->default(0)->after('last_login_date');
            $table->string('api_token', 200)->nullable()->unique()->after('active');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'user_hash', 'phone', 'city', 'address', 'role',
                'gender', 'dob', 'national_id', 'photo',
                'last_login_date', 'active', 'api_token',
            ]);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('created', 'created_at');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
        });
    }
};
