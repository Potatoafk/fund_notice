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
        Schema::table('municipalities', function (Blueprint $table) {
            $table->foreignId('province_id')
                ->nullable()
                ->index()
                ->constrained()
                ->restrictOnDelete();
        });

        Schema::table('barangays', function (Blueprint $table) {
            $table->foreignId('municipality_id')
                ->nullable()
                ->index()
                ->constrained()
                ->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('barangays', function (Blueprint $table) {
            $table->dropIndex(['municipality_id']);
            $table->dropConstrainedForeignId('municipality_id');
        });

        Schema::table('municipalities', function (Blueprint $table) {
            $table->dropIndex(['province_id']);
            $table->dropConstrainedForeignId('province_id');
        });
    }
};
