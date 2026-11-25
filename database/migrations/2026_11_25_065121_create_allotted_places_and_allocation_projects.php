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
        Schema::table('fund_allocation', function (Blueprint $table) {
            $table->foreignId('allocation_level_id')->nullable()->change();
        });

        Schema::create('allotted_places', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fund_allocation_id')->constrained('fund_allocation')->restrictOnDelete();
            $table->foreignId('province_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('municipality_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('barangay_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('bank_branch_id')->constrained()->restrictOnDelete();
            $table->decimal('amount', 15, 2);
        });

        Schema::create('allocation_projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('allotted_place_id')->constrained()->restrictOnDelete();
            $table->string('name');
            $table->decimal('amount', 15, 2);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::table('allotted_places')->exists() || DB::table('fund_allocation')->whereNull('allocation_level_id')->exists()) {
            throw new RuntimeException('Cannot roll back allocation details while new allocations exist.');
        }

        Schema::dropIfExists('allocation_projects');
        Schema::dropIfExists('allotted_places');
        Schema::table('fund_allocation', function (Blueprint $table) {
            $table->foreignId('allocation_level_id')->nullable(false)->change();
        });
    }
};
