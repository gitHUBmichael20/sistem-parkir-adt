<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('parking_tickets', function (Blueprint $table) {
            $table->string('payment_method', 20)->nullable()->after('status'); // qris, cash, etc.
            $table->string('midtrans_order_id', 100)->nullable()->unique()->after('payment_method');
            $table->string('midtrans_transaction_id', 100)->nullable()->after('midtrans_order_id');
            $table->enum('payment_status', ['pending', 'settlement', 'expire', 'cancel', 'deny'])->nullable()->after('midtrans_transaction_id');
        });
    }

    public function down(): void
    {
        Schema::table('parking_tickets', function (Blueprint $table) {
            $table->dropColumn(['payment_method', 'midtrans_order_id', 'midtrans_transaction_id', 'payment_status']);
        });
    }
};
