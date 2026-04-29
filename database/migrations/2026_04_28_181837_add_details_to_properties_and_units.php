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
        Schema::table('properties', function (Blueprint $table) {
            $table->integer('floors')->default(1)->after('type');
        });

        Schema::table('units', function (Blueprint $table) {
            $table->decimal('marla', 8, 2)->nullable()->after('sqft');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->dropColumn('floors');
        });

        Schema::table('units', function (Blueprint $table) {
            $table->dropColumn('marla');
        });
    }
};
