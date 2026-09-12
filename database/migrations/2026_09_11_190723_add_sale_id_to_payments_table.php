<?php

use App\Models\Payment;
use App\Models\Sale;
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
            $table->foreignId('sale_id')->nullable()->after('property_id')->constrained('sales')->nullOnDelete();
        });

        // Backfill existing sales into payments so historical sales appear in Payment History
        $sales = Sale::with('property')->get();
        foreach ($sales as $sale) {
            $existingPayment = Payment::where('sale_id', $sale->id)->first();
            if (! $existingPayment) {
                Payment::create([
                    'sale_id' => $sale->id,
                    'property_id' => $sale->property_id,
                    'received_by' => $sale->manager_id,
                    'payer_name' => $sale->buyer_name,
                    'amount' => $sale->final_sale_price,
                    'payment_date' => $sale->sale_date,
                    'method' => 'Bank Transfer',
                    'status' => 'Received',
                    'transaction_id' => 'RCPT-'.date('Ymd', strtotime($sale->sale_date)).'-'.sprintf('%05d', $sale->id),
                    'notes' => 'Property Sale Settlement: '.($sale->property->name ?? 'Real Estate Asset'),
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['sale_id']);
            $table->dropColumn(['sale_id']);
        });
    }
};
