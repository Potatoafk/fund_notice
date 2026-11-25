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
        Schema::table('fund_allocation', function (Blueprint $table) {
            $table->index('receiving_transaction_id');
        });
        Schema::table('allotted_places', function (Blueprint $table) {
            $table->index('fund_allocation_id');
        });
        Schema::table('allocation_projects', function (Blueprint $table) {
            $table->index('allotted_place_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('allocation_projects', function (Blueprint $table) {
            $table->dropIndex(['allotted_place_id']);
        });
        Schema::table('allotted_places', function (Blueprint $table) {
            $table->dropIndex(['fund_allocation_id']);
        });
        Schema::table('fund_allocation', function (Blueprint $table) {
            $table->dropIndex(['receiving_transaction_id']);
        });
    }
};
