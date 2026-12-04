<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('subscription_session_type', function (Blueprint $table) {

            $table->id();

            $table->foreignId('subscription_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('session_type_id')
                ->constrained()
                ->restrictOnDelete();

            $table->unsignedInteger('total_quantity');

            $table->unsignedInteger('used_quantity')
                ->default(0);

            $table->unsignedInteger('remaining_quantity');

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscription_session_type');
    }
};
