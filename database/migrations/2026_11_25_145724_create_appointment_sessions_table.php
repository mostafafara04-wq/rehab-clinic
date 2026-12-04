<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointment_sessions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('appointment_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('session_type_id')
                ->constrained()
                ->restrictOnDelete();

            // مصدر الجلسة: اشتراك أو جلسة فردية
            $table->foreignId('subscription_id')
                ->nullable()
                ->constrained()
                ->restrictOnDelete();

            // نسخة من بيانات الجلسة وقت الحجز
            $table->string('session_name');
            $table->unsignedInteger('duration');
            $table->decimal('price', 10, 2);

            // بيانات الخصم للجلسات الفردية فقط
            $table->decimal('discount', 10, 2)->default(0);

            // ترتيب الجلسة داخل الموعد
            $table->unsignedInteger('sort_order')->default(1);

            // وقت الجلسة الفعلي داخل الموعد
            $table->time('start_time');
            $table->time('end_time');

            // حالة الجلسة مستقلة عن حالة الموعد
            $table->enum('status', [
                'scheduled',
                'completed',
                'cancelled',
            ])->default('scheduled');

            // هل تم خصم الجلسة من الاشتراك؟
            $table->boolean('is_deducted')->default(false);

            // بيانات العمولة التاريخية (للريكفري فقط)
            $table->decimal('commission_percentage', 5, 2)->default(0);
            $table->decimal('commission_amount', 10, 2)->default(0);

            $table->timestamps();

            $table->index(['appointment_id', 'sort_order']);
            $table->index(['subscription_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointment_sessions');
    }
};
