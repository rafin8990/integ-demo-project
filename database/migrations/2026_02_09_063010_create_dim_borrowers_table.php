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
        Schema::create('dim_borrowers', function (Blueprint $table) {
            $table->id();
            $table->string('borrower_id');
            $table->string('borrower_type');
            $table->string('annual_income');
            $table->string('internal_rating');
            $table->string('country');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dim_borrowers');
    }
};
