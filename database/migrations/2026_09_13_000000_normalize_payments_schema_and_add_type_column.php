<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('payments', 'type')) {
            Schema::table('payments', function (Blueprint $table) {
                $table->string('type', 30)->default('other')->after('amount');
            });
        }

        // 1. Normalize status column values to canonical lowercase
        DB::table('payments')
            ->whereIn('status', ['Received', 'Paid', 'paid'])
            ->update(['status' => 'received']);

        DB::table('payments')
            ->whereIn('status', ['Pending'])
            ->update(['status' => 'pending']);

        DB::table('payments')
            ->whereIn('status', ['Failed'])
            ->update(['status' => 'failed']);

        DB::table('payments')
            ->whereIn('status', ['Cancelled', 'Canceled'])
            ->update(['status' => 'cancelled']);

        // 2. Backfill payment type
        // A. Sales payments
        DB::table('payments')
            ->whereNotNull('sale_id')
            ->update(['type' => 'sale']);

        // B. Lease payments
        DB::table('payments')
            ->whereNull('sale_id')
            ->whereNotNull('lease_id')
            ->update(['type' => 'lease']);

        // C. Derive from property type if neither sale_id nor lease_id is set
        $rentPropertyIds = DB::table('properties')->where('type', 'Rent')->pluck('id');
        if ($rentPropertyIds->isNotEmpty()) {
            DB::table('payments')
                ->whereNull('sale_id')
                ->whereNull('lease_id')
                ->whereIn('property_id', $rentPropertyIds)
                ->update(['type' => 'rent']);
        }

        $leasePropertyIds = DB::table('properties')->where('type', 'Lease')->pluck('id');
        if ($leasePropertyIds->isNotEmpty()) {
            DB::table('payments')
                ->whereNull('sale_id')
                ->whereNull('lease_id')
                ->whereIn('property_id', $leasePropertyIds)
                ->update(['type' => 'lease']);
        }

        $salePropertyIds = DB::table('properties')->whereIn('type', ['Buy', 'Sale'])->pluck('id');
        if ($salePropertyIds->isNotEmpty()) {
            DB::table('payments')
                ->whereNull('sale_id')
                ->whereNull('lease_id')
                ->whereIn('property_id', $salePropertyIds)
                ->update(['type' => 'sale']);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('payments', 'type')) {
            Schema::table('payments', function (Blueprint $table) {
                $table->dropColumn('type');
            });
        }
    }
};
