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
        Schema::create('release_types', function (Blueprint $table) {
            $table->id();
            $table->foreignId('release_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->string('release_type');
            $table->unique(['release_id', 'release_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('release_types');
    }
};
