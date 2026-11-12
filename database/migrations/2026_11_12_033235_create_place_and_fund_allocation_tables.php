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
        if (! Schema::hasTable('provinces')) {
            Schema::create('provinces', function (Blueprint $table) {
                $table->id();
                $table->string('name')->unique();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('municipalities')) {
            Schema::create('municipalities', function (Blueprint $table) {
                $table->id();
                $table->foreignId('province_id')->constrained()->restrictOnDelete();
                $table->string('name');
                $table->timestamps();
                $table->unique(['province_id', 'name']);
            });
        }

        if (! Schema::hasTable('barangays')) {
            Schema::create('barangays', function (Blueprint $table) {
                $table->id();
                $table->foreignId('municipality_id')->constrained()->restrictOnDelete();
                $table->string('name');
                $table->timestamps();
                $table->unique(['municipality_id', 'name']);
            });
        }

        if (! Schema::hasTable('fund_allocations')) {
            Schema::create('fund_allocations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('fund_transaction_id')->constrained()->cascadeOnDelete();
                $table->string('allocation_level');
                $table->foreignId('province_id')->nullable()->constrained()->restrictOnDelete();
                $table->foreignId('municipality_id')->nullable()->constrained()->restrictOnDelete();
                $table->foreignId('barangay_id')->nullable()->constrained()->restrictOnDelete();
                $table->timestamps();
                $table->unique(['fund_transaction_id', 'province_id']);
                $table->unique(['fund_transaction_id', 'municipality_id']);
                $table->unique(['fund_transaction_id', 'barangay_id']);
            });
        } elseif (! Schema::hasColumn('fund_allocations', 'allocation_level')) {
            Schema::table('fund_allocations', function (Blueprint $table) {
                $table->string('allocation_level')->default('province');
            });
        }

        if (! Schema::hasTable('allocation_projects')) {
            Schema::create('allocation_projects', function (Blueprint $table) {
                $table->id();
                $table->foreignId('fund_allocation_id')->constrained()->cascadeOnDelete();
                $table->string('name');
                $table->decimal('amount', 15, 2);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('allocation_projects');
        Schema::dropIfExists('fund_allocations');
        Schema::dropIfExists('barangays');
        Schema::dropIfExists('municipalities');
        Schema::dropIfExists('provinces');
    }
};
