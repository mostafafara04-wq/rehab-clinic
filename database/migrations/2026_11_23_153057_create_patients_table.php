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
        Schema::create('patients', function (Blueprint $table) {
            $table->id();

            $table->string('name')->index();

            $table->string('phone', 20)->index();

            $table->enum('gender', ['male', 'female'])->nullable();

            $table->date('date_of_birth')->nullable();

            $table->text('address')->nullable();

            $table->timestamps();
        });
    }
};
