<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('locations', function (Blueprint $table) {
            foreach (['provinces', 'municipalities', 'barangays'] as $tableName) {
                Schema::table($tableName, function (Blueprint $table): void {
                    $table->foreignId('bank_branch_id')->nullable()->constrained()->restrictOnDelete();
                });
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('locations', function (Blueprint $table) {
            foreach (['provinces', 'municipalities', 'barangays'] as $tableName) {
                if (DB::table($tableName)->whereNotNull('bank_branch_id')->exists()) {
                    throw new RuntimeException('Cannot remove bank branch links while locations use them.');
                }
            }

            foreach (['barangays', 'municipalities', 'provinces'] as $tableName) {
                Schema::table($tableName, function (Blueprint $table): void {
                    $table->dropConstrainedForeignId('bank_branch_id');
                });
            }
        });
    }
};
