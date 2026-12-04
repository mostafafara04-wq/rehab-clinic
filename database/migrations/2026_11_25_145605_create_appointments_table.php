<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('patient_id')
                ->constrained()
                ->restrictOnDelete();

            $table->date('appointment_date')->index();

            $table->time('start_time');
            $table->time('end_time');

            $table->enum('status', [
                'scheduled',
                'completed',
                'cancelled',
            ])->default('scheduled')->index();

            $table->decimal('individual_total', 10, 2)->default(0);
            $table->decimal('discount', 10, 2)->default(0);
            $table->decimal('final_total', 10, 2)->default(0);

            $table->text('notes')->nullable();

            $table->timestamp('cancelled_at')->nullable();

            $table->timestamps();

            $table->index([
                'appointment_date',
                'start_time',
                'end_time',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
