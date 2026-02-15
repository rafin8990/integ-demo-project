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
        Schema::create('dim_loans', function (Blueprint $table) {
            $table->id();
            $table->string('loan_id');
            $table->string('borrower_id');
            $table->string('sector');
            $table->string('sanctioned_amount');
            $table->string('interest_rate');
            $table->string('tenure_months');
            $table->boolean('secured_flag')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dim_loans');
    }
};
