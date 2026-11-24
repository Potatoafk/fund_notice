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
        Schema::create('receiving_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fund_number_id')
                ->constrained()
                ->restrictOnDelete();
            $table->foreignId('release_id')
                ->constrained()
                ->restrictOnDelete();
            $table->foreignId('release_type_id')
                ->nullable()
                ->constrained('release_types')
                ->restrictOnDelete();
            $table->decimal('total_amount', 15, 2);
            $table->foreignId('bank_id')
                ->constrained()
                ->restrictOnDelete();
            $table->date('transaction_date');
            $table->enum('status', ['Pending', 'Processed'])->default('Pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('receiving_transactions');
    }
};
