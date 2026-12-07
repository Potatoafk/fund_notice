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
            $table->date('saro_date')->nullable();
            $table->date('nca_date')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('receiving_transactions', function (Blueprint $table) {
            $table->dropColumn(['saro_date', 'nca_date']);
        });
    }
};
