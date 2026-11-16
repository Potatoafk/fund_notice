<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('fund_transactions', function (Blueprint $table): void {
            $table->string('saro')->nullable()->after('fund_number');
        });
    }

    public function down(): void
    {
        Schema::table('fund_transactions', function (Blueprint $table): void {
            $table->dropColumn('saro');
        });
    }
};
