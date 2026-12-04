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
        Schema::create('subscriptions', function (Blueprint $table) {

            $table->id();

            $table->foreignId('patient_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('package_id')
                ->constrained()
                ->restrictOnDelete();

            $table->decimal('price', 10, 2);

            $table->date('start_date');

            $table->date('end_date');

            $table->unsignedInteger('installments_count')
                ->default(1);

            $table->unsignedInteger('freeze_days_allowed')
                ->default(0);

            $table->enum('status', [
                'active',
                'frozen',
                'completed',
                'cancelled',
                'refunded'
            ])->default('active');

            $table->text('notes')
                ->nullable();

            $table->timestamps();

        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
