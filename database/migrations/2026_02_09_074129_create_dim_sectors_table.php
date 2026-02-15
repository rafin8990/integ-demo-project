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
        Schema::create('dim_sectors', function (Blueprint $table) {
            $table->id();
            $table->string('sector_name');
            $table->boolean('cyclical_flag')->default(false);
            $table->string('regulatory_risk_weight');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dim_sectors');
    }
};
