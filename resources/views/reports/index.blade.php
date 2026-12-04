@extends('layouts.app')

@section('title', 'التقارير')

@section('content')

    <div class="container">

        {{-- Header --}}
        <div
            style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:20px">

            <div>
                <h2 style="margin:0">التقارير</h2>
                <p style="color:var(--muted);margin:5px 0 0">
                    متابعة الإيرادات والمصروفات وحركة العمل
                </p>
            </div>

        </div>


        {{-- Filters --}}
        <div class="card" style="margin-bottom:20px">

            <form action="{{ route('reports.index') }}" method="GET">

                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:15px;align-items:end">

                    <div>
                        <label style="display:block;margin-bottom:7px">نوع التقرير</label>

                        <select name="type" id="reportType" class="input">

                            <option value="daily" {{ $type === 'daily' ? 'selected' : '' }}>
                                تقرير يومي
                            </option>

                            <option value="weekly" {{ $type === 'weekly' ? 'selected' : '' }}>
                                تقرير أسبوعي
                            </option>

                            <option value="monthly" {{ $type === 'monthly' ? 'selected' : '' }}>
                                تقرير شهري
                            </option>

                        </select>
                    </div>


                    {{-- Daily Filter --}}
                    <div id="dailyFilter" style="{{ $type === 'daily' ? '' : 'display:none' }}">

                        <label style="display:block;margin-bottom:7px">التاريخ</label>

                        <input type="date" name="date" class="input"
                            value="{{ request('date', $type === 'daily' ? $periodLabel : now()->format('Y-m-d')) }}">

                    </div>


                    {{-- Weekly Filter --}}
                    <div id="weeklyFilter" style="{{ $type === 'weekly' ? '' : 'display:none' }}">

                        <div>
                            <label style="display:block;margin-bottom:7px">من تاريخ</label>

                            <input type="date" name="from_date" class="input"
                                value="{{ request('from_date', $type === 'weekly' ? $startDate->format('Y-m-d') : now()->startOfWeek()->format('Y-m-d')) }}">
                        </div>

                        <div style="margin-top:12px">
                            <label style="display:block;margin-bottom:7px">إلى تاريخ</label>

                            <input type="date" name="to_date" class="input"
                                value="{{ request('to_date', $type === 'weekly' ? $endDate->format('Y-m-d') : now()->format('Y-m-d')) }}">
                        </div>

                    </div>


                    {{-- Monthly Filter --}}
                    <div id="monthlyFilter" style="{{ $type === 'monthly' ? '' : 'display:none' }}">

                        <label style="display:block;margin-bottom:7px">الشهر</label>

                        <input type="month" name="month" class="input"
                            value="{{ request('month', $type === 'monthly' ? $periodLabel : now()->format('Y-m')) }}">

                    </div>


                    <div>
                        <label style="display:block;margin-bottom:7px">عدد السجلات</label>

                        <select name="per_page" class="input">

                            @foreach ([10, 25, 50, 100] as $number)
                                <option value="{{ $number }}" {{ $perPage == $number ? 'selected' : '' }}>
                                    {{ $number }}
                                </option>
                            @endforeach

                        </select>
                    </div>


                    <div style="display:flex;gap:8px">

                        <button type="submit" class="btn pri" style="flex:1">
                            <i class="bi bi-search"></i>
                            عرض التقرير
                        </button>

                        <a href="{{ route('reports.index') }}" class="btn">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>

                    </div>

                </div>

            </form>

        </div>


        {{-- Report Period --}}
        <div style="margin-bottom:15px;color:var(--muted)">

            <i class="bi bi-calendar3"></i>

            تقرير
            {{ $type === 'daily' ? 'يوم' : ($type === 'weekly' ? 'فترة' : 'شهر') }}:

            <strong style="color:var(--text)">
                {{ $periodLabel }}
            </strong>

        </div>


        {{-- Financial Summary --}}
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:15px;margin-bottom:20px">

            <div class="card">
                <div style="color:var(--muted);margin-bottom:10px">
                    <i class="bi bi-cash-stack"></i>
                    إجمالي التحصيل
                </div>

                <h3 style="margin:0">
                    {{ number_format($totalPayments, 2) }}
                    <small style="font-size:13px">جنيه</small>
                </h3>
            </div>


            <div class="card">
                <div style="color:var(--muted);margin-bottom:10px">
                    <i class="bi bi-arrow-return-left"></i>
                    إجمالي الاسترجاعات
                </div>

                <h3 style="margin:0">
                    {{ number_format($totalRefunds, 2) }}
                    <small style="font-size:13px">جنيه</small>
                </h3>
            </div>


            <div class="card">
                <div style="color:var(--muted);margin-bottom:10px">
                    <i class="bi bi-receipt"></i>
                    المصروفات العادية
                </div>

                <h3 style="margin:0">
                    {{ number_format($totalExpenses, 2) }}
                    <small style="font-size:13px">جنيه</small>
                </h3>
            </div>


            <div class="card">
                <div style="color:var(--muted);margin-bottom:10px">
                    <i class="bi bi-cash-coin"></i>
                    عمولات الأخصائيين المصروفة
                </div>

                <h3 style="margin:0">
                    {{ number_format($totalCommissionPayouts, 2) }}
                    <small style="font-size:13px">جنيه</small>
                </h3>
            </div>


            <div class="card">
                <div style="color:var(--muted);margin-bottom:10px">
                    <i class="bi bi-receipt"></i>
                    إجمالي المصروفات مع العمولات
                </div>

                <h3 style="margin:0">
                    {{ number_format($totalExpensesWithCommissions, 2) }}
                    <small style="font-size:13px">جنيه</small>
                </h3>
            </div>


            <div class="card">
                <div style="color:var(--muted);margin-bottom:10px">
                    <i class="bi bi-wallet2"></i>
                    صافي حركة الخزنة
                </div>

                <h3 style="margin:0">
                    {{ number_format($netMovement, 2) }}
                    <small style="font-size:13px">جنيه</small>
                </h3>
            </div>

        </div>


        {{-- Appointments Summary --}}
        <div class="card" style="margin-bottom:20px">

            <h3 style="margin:0 0 18px;font-size:17px">
                <i class="bi bi-calendar-check"></i>
                إحصائيات المواعيد والجلسات
            </h3>

            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:15px">

                <div>
                    <div style="color:var(--muted);margin-bottom:7px">
                        عدد المواعيد
                    </div>

                    <h3 style="margin:0">
                        {{ number_format($appointmentsCount) }}
                    </h3>
                </div>


                <div>
                    <div style="color:var(--muted);margin-bottom:7px">
                        المواعيد المنفذة
                    </div>

                    <h3 style="margin:0">
                        {{ number_format($completedAppointments) }}
                    </h3>
                </div>


                <div>
                    <div style="color:var(--muted);margin-bottom:7px">
                        المواعيد الملغاة
                    </div>

                    <h3 style="margin:0">
                        {{ number_format($cancelledAppointments) }}
                    </h3>
                </div>


                <div>
                    <div style="color:var(--muted);margin-bottom:7px">
                        الجلسات المنفذة
                    </div>

                    <h3 style="margin:0">
                        {{ number_format($completedSessions) }}
                    </h3>
                </div>

            </div>

        </div>


        {{-- Monthly Summary --}}
        @if ($type === 'monthly')
            <div class="card" style="margin-bottom:20px">

                <h3 style="margin:0 0 18px;font-size:17px">
                    <i class="bi bi-graph-up"></i>
                    إحصائيات الشهر
                </h3>

                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:15px">

                    <div>
                        <div style="color:var(--muted);margin-bottom:7px">
                            المرضى الجدد
                        </div>

                        <h3 style="margin:0">
                            {{ number_format($newPatients) }}
                        </h3>
                    </div>


                    <div>
                        <div style="color:var(--muted);margin-bottom:7px">
                            الاشتراكات الجديدة
                        </div>

                        <h3 style="margin:0">
                            {{ number_format($newSubscriptions) }}
                        </h3>
                    </div>


                    <div>
                        <div style="color:var(--muted);margin-bottom:7px">
                            قيمة الاشتراكات الجديدة
                        </div>

                        <h3 style="margin:0">
                            {{ number_format($newSubscriptionsValue, 2) }}
                            <small style="font-size:13px">جنيه</small>
                        </h3>
                    </div>

                </div>

            </div>
        @endif


        {{-- Transactions Table --}}
        <div class="card">

            <div
                style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:18px">

                <div>
                    <h3 style="margin:0;font-size:17px">
                        <i class="bi bi-list-ul"></i>
                        حركات الخزنة
                    </h3>

                    <p style="color:var(--muted);margin:5px 0 0;font-size:13px">
                        جميع الحركات المالية خلال الفترة المحددة
                    </p>
                </div>

                <div style="color:var(--muted);font-size:13px">
                    عدد النتائج: {{ $transactions->total() }}
                </div>

            </div>


            <div class="table-responsive">

                <table class="table">

                    <thead>
                        <tr>
                            <th>التاريخ</th>
                            <th>نوع الحركة</th>
                            <th>البيان</th>
                            <th>التفاصيل</th>
                            <th>المبلغ</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($transactions as $transaction)
                            <tr>

                                <td style="white-space:nowrap">
                                    {{ $transaction->date->format('Y-m-d') }}
                                </td>


                                <td>

                                    @if ($transaction->type === 'payment')
                                        <span>
                                            <i class="bi bi-arrow-down-circle"></i>
                                            تحصيل
                                        </span>
                                    @elseif($transaction->type === 'refund')
                                        <span>
                                            <i class="bi bi-arrow-return-left"></i>
                                            استرجاع
                                        </span>
                                    @elseif($transaction->type === 'therapist_commission')
                                        <span>
                                            <i class="bi bi-cash-coin"></i>
                                            عمولة أخصائي
                                        </span>
                                    @else
                                        <span>
                                            <i class="bi bi-receipt"></i>
                                            مصروف
                                        </span>
                                    @endif

                                </td>


                                <td>
                                    {{ $transaction->title }}
                                </td>


                                <td style="color:var(--muted)">
                                    {{ $transaction->details }}
                                </td>


                                <td style="white-space:nowrap;font-weight:600">

                                    {{ $transaction->type === 'payment' ? '+' : '-' }}

                                    {{ number_format($transaction->amount, 2) }}
                                    جنيه

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" style="text-align:center;padding:30px;color:var(--muted)">
                                    <i class="bi bi-inbox" style="font-size:25px;display:block;margin-bottom:8px"></i>
                                    لا توجد حركات مالية خلال هذه الفترة
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- Pagination --}}
            @if ($transactions->hasPages())
                <div style="margin-top:20px">
                    {{ $transactions->links() }}
                </div>
            @endif

        </div>

    </div>


    {{-- Filter Script --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const reportType = document.getElementById('reportType');

            const dailyFilter = document.getElementById('dailyFilter');
            const weeklyFilter = document.getElementById('weeklyFilter');
            const monthlyFilter = document.getElementById('monthlyFilter');

            function toggleFilters() {

                dailyFilter.style.display = 'none';
                weeklyFilter.style.display = 'none';
                monthlyFilter.style.display = 'none';

                if (reportType.value === 'daily') {
                    dailyFilter.style.display = '';
                } else if (reportType.value === 'weekly') {
                    weeklyFilter.style.display = '';
                } else {
                    monthlyFilter.style.display = '';
                }

            }

            reportType.addEventListener('change', toggleFilters);

            toggleFilters();

        });
    </script>

@endsection
