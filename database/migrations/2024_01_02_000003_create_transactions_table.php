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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id('trans_id');
            $table->unsignedBigInteger('client_id');
            $table->unsignedBigInteger('property_id');
            $table->enum('transaction_type', ['Sale', 'Rental']);
            $table->decimal('amount', 15, 2);
            $table->date('transaction_date');
            $table->enum('payment_status', ['Paid', 'Pending'])->default('Pending');
            $table->text('notes')->nullable();
            $table->timestamps();

            // Foreign Keys
            $table->foreign('client_id')
                  ->references('client_id')
                  ->on('clients')
                  ->onDelete('cascade');

            $table->foreign('property_id')
                  ->references('property_id')
                  ->on('properties')
                  ->onDelete('cascade');

            // Indexes
            $table->index('transaction_type');
            $table->index('transaction_date');
            $table->index('payment_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
