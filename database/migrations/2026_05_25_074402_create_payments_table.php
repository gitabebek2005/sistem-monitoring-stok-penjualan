<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained()->onDelete('cascade');
            $table->string('payment_type'); // credit_card, bank_transfer, e_wallet, qris
            $table->string('payment_method')->nullable(); // specific method like bca_va, mandiri_bill, etc
            $table->decimal('amount', 15, 2);
            $table->string('status')->default('pending'); // pending, paid, failed, expired, cancelled
            $table->string('transaction_id')->nullable(); // Midtrans transaction ID
            $table->string('order_id')->nullable(); // Midtrans order ID
            $table->string('payment_code')->nullable(); // VA number, etc
            $table->string('payment_url')->nullable(); // Payment redirect URL
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('expired_at')->nullable();
            $table->json('raw_response')->nullable(); // Store raw response from Midtrans
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('payments');
    }
}
