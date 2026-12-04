@extends('layouts.app')

@section('title', 'تعديل الاشتراك')

@section('content')

    <div class="container">

        <h2 style="margin-bottom:20px">
            تعديل الاشتراك
        </h2>

        <div class="card">

            <form method="POST" action="{{ route('subscriptions.update', $subscription) }}">

                @csrf
                @method('PUT')

                <label>المريض</label>

                <input type="text" class="input" value="{{ $subscription->patient->name }}" readonly>

                <label>الباقة</label>

                <input type="text" class="input" value="{{ $subscription->package->name }}" readonly>

                <label>قيمة الاشتراك</label>

                <input type="number" step="0.01" class="input" value="{{ $subscription->price }}" readonly>

                <label>تاريخ البداية</label>

                <input type="date" name="start_date" class="input"
                    value="{{ old('start_date', $subscription->start_date->format('Y-m-d')) }}" required>

                <label>تاريخ النهاية</label>

                <input type="date" name="end_date" class="input"
                    value="{{ old('end_date', $subscription->end_date->format('Y-m-d')) }}" required>

                <label>عدد الدفعات</label>

                <input type="number" class="input" value="{{ $subscription->installments_count }}" readonly>

                <label>أيام التجميد المسموح بها</label>

                <input type="number" min="0" name="freeze_days_allowed" class="input"
                    value="{{ old('freeze_days_allowed', $subscription->freeze_days_allowed) }}" required>

                <label>الحالة</label>

                <select name="status" class="input">

                    <option value="active" @selected(old('status', $subscription->status) == 'active')>
                        نشط
                    </option>

                    <option value="frozen" @selected(old('status', $subscription->status) == 'frozen')>
                        مجمد
                    </option>

                    <option value="completed" @selected(old('status', $subscription->status) == 'completed')>
                        مكتمل
                    </option>

                    <option value="cancelled" @selected(old('status', $subscription->status) == 'cancelled')>
                        ملغي
                    </option>

                    <option value="refunded" @selected(old('status', $subscription->status) == 'refunded')>
                        مسترجع
                    </option>

                </select>

                <label>ملاحظات</label>

                <textarea name="notes" rows="4" class="input">{{ old('notes', $subscription->notes) }}</textarea>

                <button type="submit" class="btn" style="margin-top:20px">
                    حفظ التعديلات
                </button>

            </form>

        </div>

    </div>

@endsection
