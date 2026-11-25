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
        Schema::table('municipalities', function (Blueprint $table) {
            $table->string('mayor_name')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::table('municipalities')->whereNull('mayor_name')->exists()) {
            throw new RuntimeException('Cannot require mayor names while municipalities have no mayor name.');
        }

        Schema::table('municipalities', function (Blueprint $table) {
            $table->string('mayor_name')->nullable(false)->change();
        });
    }
};
