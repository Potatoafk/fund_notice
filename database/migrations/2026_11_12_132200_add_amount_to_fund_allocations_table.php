<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('fund_allocations', 'amount')) {
            Schema::table('fund_allocations', function (Blueprint $table): void {
                $table->decimal('amount', 15, 2)->after('barangay_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('fund_allocations', 'amount')) {
            Schema::table('fund_allocations', function (Blueprint $table): void {
                $table->dropColumn('amount');
            });
        }
    }
};
