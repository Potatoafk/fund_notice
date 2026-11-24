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
        Schema::table('receiving_transactions', function (Blueprint $table) {
            if (! Schema::hasColumn('receiving_transactions', 'batch_number')) {
                $table->string('batch_number')->nullable()->after('id');
            }
            if (! Schema::hasColumn('receiving_transactions', 'saro_number')) {
                $table->string('saro_number')->nullable()->after('release_type_id');
            }
            if (! Schema::hasColumn('receiving_transactions', 'nca_number')) {
                $table->string('nca_number')->nullable()->after('saro_number');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('receiving_transactions', function (Blueprint $table) {
            $columnsToDrop = array_filter(
                ['batch_number', 'saro_number', 'nca_number'],
                fn (string $column) => Schema::hasColumn('receiving_transactions', $column)
            );

            if (! empty($columnsToDrop)) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }
};
