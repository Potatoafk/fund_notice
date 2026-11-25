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
        Schema::create('fund_allocation', function (Blueprint $table) {
            $table->id();
            $table->foreignId('receiving_transaction_id')
                ->constrained()
                ->restrictOnDelete();
            $table->foreignId('allocation_level_id')
                ->constrained()
                ->restrictOnDelete();
            $table->foreignId('bank_id')
                ->constrained()
                ->restrictOnDelete();
            $table->decimal('total_given_amount', 15, 2);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fund_allocation');
    }
};
