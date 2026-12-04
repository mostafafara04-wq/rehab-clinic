<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('session_types', function (Blueprint $table) {
            $table->enum('category', [
                'recovery',
                'rehabilitation',
                'physical_therapy',
            ])->default('physical_therapy')->after('name');
        });
    }

    public function down(): void
    {
        Schema::table('session_types', function (Blueprint $table) {
            $table->dropColumn('category');
        });
    }
};
