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
        Schema::create('loan_snapshots', function (Blueprint $table) {
            $table->id();

            $table->date('snapshot_date');
            $table->string('loan_id');
            $table->string('borrower_id');

            $table->string('sector')->nullable();
            $table->string('borrower_type')->nullable();

            $table->decimal('sanctioned_amount', 15, 2)->nullable();
            $table->decimal('outstanding_principal', 15, 2)->nullable();
            $table->decimal('emi_amount', 15, 2)->nullable();

            $table->integer('days_past_due')->default(0);
            $table->integer('max_dpd_12m')->default(0);
            $table->integer('num_missed_payments_6m')->default(0);

            $table->decimal('repayment_ratio', 5, 2)->nullable();
            $table->decimal('utilization_ratio', 5, 2)->nullable();

            $table->boolean('restructuring_flag')->default(false);
            $table->boolean('writeoff_flag')->default(false);

            $table->string('default_class')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loan_snapshots');
    }
};
