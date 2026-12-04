@extends('layouts.app')

@section('title', 'المدفوعات')

@section('content')

    <div class="container">

        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">

            <div>

                <p style="color:var(--muted)">
                    سجل مدفوعات اشتراكات المرضى
                </p>
            </div>

            <a href="{{ route('payments.create') }}" class="btn">
                + تسجيل دفعة
            </a>

        </div>

        <div class="card">

            <div style="margin-bottom:20px">

                <input type="text" id="search" class="input" placeholder="بحث بالمريض أو الباقة..."
                    value="{{ request('search') }}">

            </div>

            <div style="margin-bottom:20px">

                <strong>إجمالي المبالغ المحصلة:</strong>

                <span style="font-size:18px;margin-right:8px">
                    {{ number_format($totalPayments, 2) }} ج.م
                </span>

            </div>

            <div class="table-responsive">

                <table class="table">

                    <thead>

                        <tr>
                            <th>#</th>
                            <th>المريض</th>
                            <th>الباقة</th>
                            <th>رقم القسط</th>
                            <th>المبلغ</th>
                            <th>تاريخ الاستحقاق</th>
                            <th>تاريخ الدفع</th>
                            <th>ملاحظات</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($payments as $payment)
                            <tr>

                                <td>
                                    {{ $payment->id }}
                                </td>

                                <td>
                                    {{ $payment->installment->subscription->patient->name }}
                                </td>

                                <td>
                                    {{ $payment->installment->subscription->package->name }}
                                </td>

                                <td>
                                    {{ $payment->installment->installment_number }}
                                </td>

                                <td>
                                    {{ number_format($payment->amount, 2) }}
                                    ج.م
                                </td>

                                <td>
                                    {{ $payment->installment->due_date->format('Y-m-d') }}
                                </td>

                                <td>
                                    {{ $payment->payment_date->format('Y-m-d') }}
                                </td>

                                <td>
                                    {{ $payment->notes ?: '-' }}
                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="8" style="text-align:center">
                                    لا توجد مدفوعات
                                </td>

                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

            <div style="margin-top:20px">
                {{ $payments->links() }}
            </div>

        </div>

    </div>

    <script>
        let debounce;

        document
            .getElementById('search')
            .addEventListener('input', function() {

                clearTimeout(debounce);

                debounce = setTimeout(() => {

                    let url = new URL(window.location.href);

                    if (this.value.trim()) {

                        url.searchParams.set('search', this.value);

                    } else {

                        url.searchParams.delete('search');

                    }

                    url.searchParams.delete('page');

                    window.location.href = url.toString();

                }, 1000);

            });
    </script>

@endsection
