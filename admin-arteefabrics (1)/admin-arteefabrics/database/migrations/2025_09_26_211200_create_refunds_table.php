<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('refunds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained()->onDelete('cascade'); // kis transaction ka refund hai
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null'); // kis user ne initiate kiya
            $table->decimal('amount', 10, 2); // kitna refund hua
            $table->string('refund_method')->nullable(); // card, wallet, etc.
            $table->string('refund_status')->default('pending'); // pending, completed, failed
            $table->string('refund_reference')->nullable(); // square refund reference id
            $table->json('response')->nullable(); // gateway ka pura response
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('refunds');
    }
};
