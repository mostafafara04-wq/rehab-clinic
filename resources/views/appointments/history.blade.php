@extends('layouts.app')

@section('title', 'سجل المواعيد')

@section('content')

    <div class="container">

        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">

            <div>
                <p style="color:var(--muted)">
                    عرض ومراجعة جميع مواعيد العيادة
                </p>
            </div>

            <a href="{{ route('appointments.index') }}" class="btn">
                <i class="bi bi-arrow-right"></i>
                مواعيد اليوم
            </a>

        </div>

        <div class="card">

            <form method="GET" action="{{ route('appointments.history') }}">

                <div style="display:grid;grid-template-columns:repeat(4, minmax(0, 1fr));gap:12px;margin-bottom:20px">

                    <div>
                        <label>بحث باسم المريض أو التليفون</label>
                        <input type="text" name="search" class="input" value="{{ request('search') }}"
                            placeholder="اسم المريض أو رقم التليفون">
                    </div>

                    <div>
                        <label>من تاريخ</label>
                        <input type="date" name="from" class="input" value="{{ request('from') }}">
                    </div>

                    <div>
                        <label>إلى تاريخ</label>
                        <input type="date" name="to" class="input" value="{{ request('to') }}">
                    </div>

                    <div>
                        <label>حالة الموعد</label>
                        <select name="status" class="input">
                            <option value="">كل الحالات</option>
                            <option value="scheduled" @selected(request('status') == 'scheduled')>
                                مجدول
                            </option>
                            <option value="completed" @selected(request('status') == 'completed')>
                                مكتمل
                            </option>
                            <option value="cancelled" @selected(request('status') == 'cancelled')>
                                ملغي
                            </option>
                        </select>
                    </div>

                </div>

                <div style="display:flex;gap:10px;margin-bottom:20px">

                    <button type="submit" class="btn pri">
                        <i class="bi bi-search"></i>
                        بحث
                    </button>

                    <a href="{{ route('appointments.history') }}" class="btn">
                        إعادة تعيين
                    </a>

                </div>

            </form>

            <div class="table-responsive">

                <table class="table">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>المريض</th>
                            <th>رقم التليفون</th>
                            <th>التاريخ</th>
                            <th>من</th>
                            <th>إلى</th>
                            <th>الحالة</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($appointments as $appointment)
                            <tr>

                                <td>{{ $appointment->id }}</td>

                                <td>{{ $appointment->patient?->name ?? '-' }}</td>

                                <td>{{ $appointment->patient?->phone ?? '-' }}</td>

                                <td>
                                    {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('Y-m-d') }}
                                </td>

                                <td>{{ $appointment->start_time }}</td>

                                <td>{{ $appointment->end_time }}</td>

                                <td>
                                    @if ($appointment->status === 'scheduled')
                                        <span>مجدول</span>
                                    @elseif($appointment->status === 'completed')
                                        <span>مكتمل</span>
                                    @elseif($appointment->status === 'cancelled')
                                        <span>ملغي</span>
                                    @else
                                        <span>{{ $appointment->status }}</span>
                                    @endif
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" style="text-align:center">
                                    لا توجد مواعيد
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

            <div style="margin-top:20px">
                {{ $appointments->links() }}
            </div>

        </div>

    </div>

@endsection
