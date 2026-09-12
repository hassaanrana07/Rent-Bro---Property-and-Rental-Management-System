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
        Schema::table('payments', function (Blueprint $table) {
            $table->foreignId('property_id')->nullable()->after('id')->constrained()->onDelete('set null');
            $table->foreignId('received_by')->nullable()->after('property_id')->constrained('users')->onDelete('set null');
            $table->string('payer_name')->nullable()->after('received_by');
            $table->text('notes')->nullable()->after('transaction_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['property_id']);
            $table->dropForeign(['received_by']);
            $table->dropColumn(['property_id', 'received_by', 'payer_name', 'notes']);
        });
    }
};
