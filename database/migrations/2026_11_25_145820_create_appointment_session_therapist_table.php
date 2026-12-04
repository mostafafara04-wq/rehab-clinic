<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointment_session_therapist', function (Blueprint $table) {
            $table->id();

            $table->foreignId('appointment_session_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('therapist_id')
                ->constrained()
                ->restrictOnDelete();

            $table->timestamps();

            $table->unique(
                ['appointment_session_id', 'therapist_id'],
                'appt_sess_therapist_unique'
            );

            $table->index('therapist_id', 'appt_sess_therapist_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointment_session_therapist');
    }
};
