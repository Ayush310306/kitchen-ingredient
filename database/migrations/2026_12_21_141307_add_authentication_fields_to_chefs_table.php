<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('chefs', function (Blueprint $table) {
            $table->string('email')->nullable()->unique();
            $table->string('password')->nullable();
            $table->rememberToken();
        });
    }

    public function down(): void
    {
        Schema::table('chefs', function (Blueprint $table) {
            $table->dropUnique(['email']);
            $table->dropColumn([
                'email',
                'password',
                'remember_token'
            ]);
        });
    }
};
