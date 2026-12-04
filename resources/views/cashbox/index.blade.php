@extends('layouts.app')

@section('title', 'الخزنة')

@section('content')

    <div class="container">

        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
            <div>
                <p style="color:var(--muted)">
                    متابعة رصيد العيادة وجميع الحركات المالية
                </p>
            </div>
        </div>

        {{-- ملخص الخزنة --}}
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:15px;margin-bottom:20px">

            <div class="card">
                <p style="color:var(--muted)">الرصيد الحالي</p>
                <h2>{{ number_format($balance, 2) }} ج.م</h2>
            </div>

            <div class="card">
                <p style="color:var(--muted)">تحصيل أقساط الاشتراكات</p>
                <h2>{{ number_format($totalPayments, 2) }} ج.م</h2>
            </div>

            <div class="card">
                <p style="color:var(--muted)">إيرادات الجلسات الفردية</p>
                <h2>{{ number_format($individualSessionRevenue, 2) }} ج.م</h2>
            </div>

            <div class="card">
                <p style="color:var(--muted)">إجمالي الاسترجاعات</p>
                <h2>{{ number_format($totalRefunds, 2) }} ج.م</h2>
            </div>

            <div class="card">
                <p style="color:var(--muted)">إجمالي المصروفات</p>
                <h2>{{ number_format($totalExpenses, 2) }} ج.م</h2>
            </div>

            <div class="card">
                <p style="color:var(--muted)">عمولات الأخصائيين المصروفة</p>
                <h2>{{ number_format($totalCommissionPayouts, 2) }} ج.م</h2>
            </div>

        </div>

        {{-- سجل الحركات --}}
        <div class="card">

            <h3 style="margin-bottom:20px">سجل حركات الخزنة</h3>

            <div class="table-responsive">

                <table class="table">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>نوع الحركة</th>
                            <th>التفاصيل</th>
                            <th>التاريخ</th>
                            <th>المبلغ</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($transactions as $index => $transaction)
                            <tr>

                                <td>{{ $transactions->firstItem() + $index }}</td>

                                <td>
                                    @if (in_array($transaction->type, ['payment', 'individual_session']))
                                        <span>تحصيل</span>
                                    @elseif ($transaction->type === 'refund')
                                        <span>استرجاع</span>
                                    @elseif ($transaction->type === 'therapist_commission')
                                        <span>عمولة أخصائي</span>
                                    @else
                                        <span>مصروف</span>
                                    @endif
                                </td>

                                <td>
                                    {{ $transaction->title }}
                                    <br>
                                    <small style="color:var(--muted)">
                                        {{ $transaction->details }}
                                    </small>
                                </td>

                                <td>
                                    {{ $transaction->date->format('Y-m-d') }}
                                </td>

                                <td>
                                    @if (in_array($transaction->type, ['payment', 'individual_session']))
                                        <span>
                                            + {{ number_format($transaction->amount, 2) }} ج.م
                                        </span>
                                    @else
                                        <span>
                                            - {{ number_format($transaction->amount, 2) }} ج.م
                                        </span>
                                    @endif
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" style="text-align:center">
                                    لا توجد حركات مالية
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div style="margin-top:20px">
                {{ $transactions->links() }}
            </div>

        </div>

    </div>

@endsection
