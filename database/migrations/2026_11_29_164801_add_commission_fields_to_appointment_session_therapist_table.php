<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointment_session_therapist', function (Blueprint $table) {
            $table->decimal('commission_percentage', 5, 2)->default(0);
            $table->decimal('commission_amount', 10, 2)->default(0);

            $table->foreignId('commission_payout_id')
                ->nullable()
                ->constrained('therapist_commission_payouts')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('appointment_session_therapist', function (Blueprint $table) {
            $table->dropConstrainedForeignId('commission_payout_id');
            $table->dropColumn([
                'commission_percentage',
                'commission_amount',
            ]);
        });
    }
};
