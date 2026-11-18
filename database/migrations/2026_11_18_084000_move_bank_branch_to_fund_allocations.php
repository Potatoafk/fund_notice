<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('fund_transactions', 'bank_branch_id')) {
            Schema::table('fund_transactions', function (Blueprint $table): void {
                $table->dropConstrainedForeignId('bank_branch_id');
            });
        }

        if (! Schema::hasColumn('fund_allocations', 'bank_branch_id')) {
            Schema::table('fund_allocations', function (Blueprint $table): void {
                $table->foreignId('bank_branch_id')
                    ->nullable()
                    ->after('bank_id')
                    ->constrained('bank_branches')
                    ->restrictOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('fund_allocations', 'bank_branch_id')) {
            Schema::table('fund_allocations', function (Blueprint $table): void {
                $table->dropConstrainedForeignId('bank_branch_id');
            });
        }

        if (! Schema::hasColumn('fund_transactions', 'bank_branch_id')) {
            Schema::table('fund_transactions', function (Blueprint $table): void {
                $table->foreignId('bank_branch_id')
                    ->nullable()
                    ->after('bank_id')
                    ->constrained('bank_branches')
                    ->restrictOnDelete();
            });
        }
    }
};
