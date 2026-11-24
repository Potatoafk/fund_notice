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
        if (Schema::hasColumn('municipalities', 'province_id')) {
            Schema::table('municipalities', function (Blueprint $table) {
                $table->dropUnique(['province_id', 'municipality_name']);
                $table->dropForeign(['province_id']);
                $table->dropColumn('province_id');
            });
        }

        if (Schema::hasColumn('barangays', 'municipality_id')) {
            Schema::table('barangays', function (Blueprint $table) {
                $table->dropUnique(['municipality_id', 'barangay_name']);
                $table->dropForeign(['municipality_id']);
                $table->dropColumn('municipality_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('municipalities', function (Blueprint $table) {
            $table->foreignId('province_id')
                ->nullable()
                ->after('allocation_level_id')
                ->constrained()
                ->cascadeOnDelete();
        });

        Schema::table('barangays', function (Blueprint $table) {
            $table->foreignId('municipality_id')
                ->nullable()
                ->after('allocation_level_id')
                ->constrained()
                ->cascadeOnDelete();
        });
    }
};
