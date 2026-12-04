<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('subscription_installments', function (Blueprint $table) {

            $table->id();

            $table->foreignId('subscription_id')
                ->constrained('subscriptions')
                ->cascadeOnDelete();

            $table->unsignedInteger('installment_number');

            $table->decimal('amount', 10, 2);

            $table->date('due_date');

            $table->timestamps();

            $table->unique(
                ['subscription_id', 'installment_number'],
                'sub_installment_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscription_installments');
    }
};
