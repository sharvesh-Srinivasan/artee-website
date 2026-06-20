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
        Schema::table('orders', function (Blueprint $table) {
            $table->string('square_payment_id')->nullable()->after('payment_method');
            $table->string('square_order_id')->nullable()->after('square_payment_id');
            $table->string('receipt_url')->nullable()->after('square_order_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['square_payment_id', 'square_order_id', 'receipt_url']);
        });
    }
};
