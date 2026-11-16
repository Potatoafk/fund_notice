<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('fund_allocations', function (Blueprint $table): void {
            $table->foreignId('bank_id')->nullable()->after('fund_transaction_id')->constrained()->restrictOnDelete();
            $table->foreignId('nca_id')->nullable()->after('bank_id')->constrained()->restrictOnDelete();
            $table->index(['fund_transaction_id', 'bank_id']);
        });
    }

    public function down(): void
    {
        Schema::table('fund_allocations', function (Blueprint $table): void {
            $table->dropIndex(['fund_transaction_id', 'bank_id']);
            $table->dropConstrainedForeignId('nca_id');
            $table->dropConstrainedForeignId('bank_id');
        });
    }
};
