<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('banks', function (Blueprint $table): void {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });

        Schema::create('ncas', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('bank_id')->constrained()->restrictOnDelete();
            $table->string('batch');
            $table->string('nca_number');
            $table->timestamps();
            $table->unique(['bank_id', 'batch', 'nca_number']);
            $table->index(['batch', 'bank_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ncas');
        Schema::dropIfExists('banks');
    }
};
