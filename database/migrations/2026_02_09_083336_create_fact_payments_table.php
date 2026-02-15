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
        Schema::create('fact_payments', function (Blueprint $table) {
            $table->id();
            $table->string('loan_id');
            $table->date('payment_date');
            $table->integer('amount_due')->default(0);
            $table->decimal('amount_paid', 15, 2)->nullable();
            $table->integer('days_past_due')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fact_payments');
    }
};
