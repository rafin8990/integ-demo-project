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
        Schema::create('fact_protfolios', function (Blueprint $table) {
            $table->id();
            $table->date('snapshot_date');
            $table->string('sector');
            $table->integer('total_outstanding')->default(0);
            $table->integer('number_of_loans')->nullable();
            $table->decimal('npl_ratio', 15, 2)->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fact_protfolios');
    }
};
