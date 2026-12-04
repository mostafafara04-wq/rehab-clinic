@extends('layouts.app')

@section('title', 'عرض الاشتراك')

@section('content')

    <div class="container">

        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">

            <h2>
                اشتراك {{ $subscription->patient->name }}
            </h2>

            <div>

                <a href="{{ route('subscriptions.edit', $subscription) }}" class="btn">
                    تعديل
                </a>

                <a href="{{ route('subscriptions.index') }}" class="btn">
                    رجوع
                </a>

            </div>

        </div>

        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="card">

            <table class="table">

                <tbody>

                    <tr>
                        <th width="250">المريض</th>
                        <td>{{ $subscription->patient->name }}</td>
                    </tr>

                    <tr>
                        <th>الباقة</th>
                        <td>{{ $subscription->package->name }}</td>
                    </tr>

                    <tr>
                        <th>قيمة الاشتراك</th>
                        <td>
                            {{ number_format($subscription->price, 2) }}
                            ج.م
                        </td>
                    </tr>

                    <tr>
                        <th>تاريخ البداية</th>
                        <td>{{ $subscription->start_date->format('Y-m-d') }}</td>
                    </tr>

                    <tr>
                        <th>تاريخ النهاية</th>
                        <td>{{ $subscription->end_date->format('Y-m-d') }}</td>
                    </tr>

                    <tr>
                        <th>عدد الدفعات</th>
                        <td>{{ $subscription->installments_count }}</td>
                    </tr>

                    <tr>
                        <th>أيام التجميد المسموح بها</th>
                        <td>{{ $subscription->freeze_days_allowed }}</td>
                    </tr>

                    <tr>
                        <th>الحالة</th>
                        <td>{{ $subscription->status }}</td>
                    </tr>

                    <tr>
                        <th>ملاحظات</th>
                        <td>{{ $subscription->notes ?: '-' }}</td>
                    </tr>

                </tbody>

            </table>

        </div>
        <div class="card" style="margin-top:20px">

            <h3>أقساط الاشتراك</h3>

            <table class="table">

                <thead>
                    <tr>
                        <th>رقم القسط</th>
                        <th>المبلغ</th>
                        <th>تاريخ الاستحقاق</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($subscription->installments as $installment)
                        <tr>
                            <td>{{ $installment->installment_number }}</td>

                            <td>
                                {{ number_format($installment->amount, 2) }}
                                ج.م
                            </td>

                            <td>
                                {{ $installment->due_date->format('Y-m-d') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" style="text-align:center">
                                لا توجد أقساط مسجلة
                            </td>
                        </tr>
                    @endforelse

                </tbody>

                @if ($subscription->installments->isNotEmpty())
                    <tfoot>
                        <tr>
                            <th>الإجمالي</th>
                            <th>
                                {{ number_format($subscription->installments->sum('amount'), 2) }}
                                ج.م
                            </th>
                            <th></th>
                        </tr>
                    </tfoot>
                @endif

            </table>

        </div>
        <div class="card" style="margin-top:20px">

            <h3>
                الجلسات المتاحة بالمشترك
            </h3>

            <table class="table">

                <thead>
                    <tr>
                        <th>الجلسة</th>
                        <th>الإجمالي</th>
                        <th>المستخدم</th>
                        <th>المتبقي</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach ($subscription->sessionTypes as $session)
                        <tr>

                            <td>{{ $session->name }}</td>

                            <td>
                                {{ $session->pivot->total_quantity }}
                            </td>

                            <td>
                                {{ $session->pivot->used_quantity }}
                            </td>

                            <td>
                                {{ $session->pivot->remaining_quantity }}
                            </td>

                        </tr>
                    @endforeach

                </tbody>

            </table>

        </div>

        <div class="card" style="margin-top:20px">

            <div style="display:flex;justify-content:space-between;align-items:center">

                <h3>التجميدات</h3>

                <div>
                    المستخدم:

                    {{ $subscription->freezes->sum('days') }}

                    /

                    {{ $subscription->freezes->sum('days') + $subscription->freeze_days_allowed }}

                    يوم
                </div>

            </div>
            @if ($errors->has('start_date') || $errors->has('end_date'))
                <div class="alert-danger" style="margin-bottom:15px">
                    @foreach ($errors->get('start_date') as $error)
                        <div>{{ $error }}</div>
                    @endforeach

                    @foreach ($errors->get('end_date') as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif
            <form method="POST" action="{{ route('subscription-freezes.store', $subscription) }}">

                @csrf

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:15px">

                    <div>

                        <label>من</label>

                        <input type="date" name="start_date" class="input" required>

                    </div>

                    <div>

                        <label>إلى</label>

                        <input type="date" name="end_date" class="input" required>

                    </div>

                </div>

                <label>سبب التجميد</label>

                <textarea name="notes" rows="2" class="input"></textarea>

                <button type="submit" class="btn" style="margin-top:15px">
                    إضافة تجميد
                </button>

            </form>

            <hr style="margin:20px 0">

            <table class="table">

                <thead>

                    <tr>
                        <th>من</th>
                        <th>إلى</th>
                        <th>الأيام</th>
                        <th>السبب</th>
                        <th></th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($subscription->freezes as $freeze)
                        <tr>

                            <td>{{ $freeze->start_date }}</td>

                            <td>{{ $freeze->end_date }}</td>

                            <td>{{ $freeze->days }}</td>

                            <td>{{ $freeze->notes ?: '-' }}</td>

                            <td>

                                <form action="{{ route('subscription-freezes.destroy', $freeze) }}" method="POST"
                                    style="display:inline-block">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="action-btn" onclick="return confirm('حذف التجميد؟')">
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5" style="text-align:center">
                                لا توجد تجميدات
                            </td>

                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="card" style="margin-top:20px">

            <h3>
                الاسترجاعات
            </h3>
            @if ($errors->refund->any())
                <div class="alert-danger" style="margin-bottom:15px">
                    @foreach ($errors->refund->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif
            <form method="POST" action="{{ route('subscription-refunds.store', $subscription) }}">

                @csrf
                <input type="hidden" name="idempotency_key" value="{{ old('idempotency_key', (string) \Illuminate\Support\Str::uuid()) }}">

                <label>
                    قيمة الاسترجاع
                </label>

                <input type="number" step="0.01" min="0.01" name="amount" class="input" required>

                <label>
                    تاريخ الاسترجاع
                </label>

                <input type="date" name="refund_date" class="input" value="{{ now()->format('Y-m-d') }}" required>

                <label>
                    سبب الاسترجاع
                </label>

                <textarea name="reason" rows="2" class="input"></textarea>

                <button type="submit" class="btn" style="margin-top:15px">
                    إضافة استرجاع
                </button>

            </form>

            <hr style="margin:20px 0">

            <table class="table">

                <thead>

                    <tr>
                        <th>المبلغ</th>
                        <th>التاريخ</th>
                        <th>السبب</th>
                        <th></th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($subscription->refunds as $refund)
                        <tr>

                            <td>
                                {{ number_format($refund->amount, 2) }}
                                ج.م
                            </td>

                            <td>
                                {{ $refund->refund_date }}
                            </td>

                            <td>
                                {{ $refund->reason ?: '-' }}
                            </td>

                            <td>

                                <form action="{{ route('subscription-refunds.destroy', $refund) }}" method="POST"
                                    style="display:inline-block">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="action-btn" onclick="return confirm('حذف الاسترجاع؟')">
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="4" style="text-align:center">
                                لا توجد استرجاعات
                            </td>

                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

@endsection
