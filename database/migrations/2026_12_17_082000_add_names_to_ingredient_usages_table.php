<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::table('ingredient_usages', function (Blueprint $table) {
        $table->string('chef_name')->after('chef_id');
        $table->string('ingredient_name')->after('ingredient_id');
    });
}

public function down(): void
{
    Schema::table('ingredient_usages', function (Blueprint $table) {
        $table->dropColumn(['chef_name', 'ingredient_name']);
    });
}
};
