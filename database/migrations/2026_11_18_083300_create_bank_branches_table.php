<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bank_branches', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('bank_id')->constrained()->restrictOnDelete();
            $table->foreignId('municipality_id')->nullable()->constrained()->restrictOnDelete();
            $table->string('name');
            $table->string('code')->nullable();
            $table->text('address')->nullable();
            $table->timestamps();
            $table->unique(['bank_id', 'name']);
            $table->index(['bank_id', 'municipality_id']);
        });

        Schema::table('fund_transactions', function (Blueprint $table): void {
            $table->foreignId('bank_id')->nullable()->after('release_type_id')->constrained()->restrictOnDelete();
            $table->foreignId('bank_branch_id')->nullable()->after('bank_id')->constrained('bank_branches')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('fund_transactions', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('bank_branch_id');
            $table->dropConstrainedForeignId('bank_id');
        });

        Schema::dropIfExists('bank_branches');
    }
};
