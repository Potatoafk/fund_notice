<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('fund_allocations', 'saro')) {
            Schema::table('fund_allocations', function (Blueprint $table): void {
                $table->string('saro')->nullable()->after('fund_transaction_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('fund_allocations', 'saro')) {
            Schema::table('fund_allocations', function (Blueprint $table): void {
                $table->dropColumn('saro');
            });
        }
    }
};
