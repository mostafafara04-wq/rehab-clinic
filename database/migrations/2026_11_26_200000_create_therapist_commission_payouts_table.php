<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('therapist_commission_payouts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('therapist_id')
                ->constrained('therapists')
                ->restrictOnDelete();
            $table->decimal('amount', 10, 2);
            $table->date('payout_date');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::table('appointment_sessions', function (Blueprint $table) {
            $table->foreignId('commission_payout_id')
                ->nullable()
                ->after('commission_amount')
                ->constrained('therapist_commission_payouts')
                ->restrictOnDelete();

            $table->index(['commission_payout_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::table('appointment_sessions', function (Blueprint $table) {
            $table->dropIndex(['commission_payout_id', 'status']);
            $table->dropConstrainedForeignId('commission_payout_id');
        });

        Schema::dropIfExists('therapist_commission_payouts');
    }
};
