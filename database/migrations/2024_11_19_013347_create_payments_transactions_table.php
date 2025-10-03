<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentsTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('payments_transactions', function (Blueprint $table) {
            $table->id();  // Primary key for the transaction record
            $table->foreignId('user_id')->constrained()->onDelete('cascade');  // Foreign key to the users table
            $table->foreignId('opportunity_id')->constrained()->onDelete('cascade');  // Foreign key to the opportunities table
            $table->string('order_id')->unique();  // Unique order ID
            $table->string('opportunity_Count');  // Method used for the payment (e.g., 'credit_card', 'paypal', etc.)

            $table->string('amount');  // Amount paid
            $table->enum('status', ['SUCCESS', 'FAILED', 'PENDING'])->default('PENDING');  // Payment status
            $table->string('payment_method');  // Method used for the payment (e.g., 'credit_card', 'paypal', etc.)
            $table->json('payment_info')->nullable();  // Store payment response details in JSON format
            $table->timestamp('paid_at')->nullable();  // Timestamp when payment was completed
            $table->timestamps();  // Created and updated timestamps
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('payments_transactions');
    }
}
