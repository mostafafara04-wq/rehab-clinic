@extends('layouts.app')

@section('title', 'تفاصيل الموعد')

@section('content')

    <div class="container">

        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">

            <div>
                <p style="color:var(--muted)">
                    تفاصيل الموعد والجلسات المرتبطة به
                </p>
            </div>

            <div style="display:flex;gap:8px;align-items:center">

                @if ($appointment->status === 'scheduled')
                    <a href="{{ route('appointments.edit', $appointment) }}" class="btn">
                        تعديل الموعد
                    </a>
                @endif

                <a href="{{ route('appointments.index') }}" class="btn">
                    رجوع
                </a>

            </div>

        </div>

        @if (session('success'))
            <div class="card" style="margin-bottom:15px;color:#166534;">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="err" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- بيانات الموعد --}}
        <div class="card" style="margin-bottom:20px">

            <h3 style="margin-bottom:20px">بيانات الموعد</h3>

            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:20px">

                <div>
                    <div style="color:var(--muted);margin-bottom:6px">رقم الموعد</div>
                    <strong>#{{ $appointment->id }}</strong>
                </div>

                <div>
                    <div style="color:var(--muted);margin-bottom:6px">المريض</div>
                    <strong>{{ $appointment->patient->name ?? '-' }}</strong>
                </div>

                <div>
                    <div style="color:var(--muted);margin-bottom:6px">تاريخ الموعد</div>
                    <strong>{{ $appointment->appointment_date?->format('Y-m-d') ?? '-' }}</strong>
                </div>

                <div>
                    <div style="color:var(--muted);margin-bottom:6px">وقت البداية</div>
                    <strong>{{ $appointment->start_time }}</strong>
                </div>

                <div>
                    <div style="color:var(--muted);margin-bottom:6px">وقت النهاية</div>
                    <strong>{{ $appointment->end_time }}</strong>
                </div>

                <div>
                    <div style="color:var(--muted);margin-bottom:6px">الحالة</div>

                    @if ($appointment->status === 'scheduled')
                        <span style="background:#dbeafe;color:#1e40af;padding:4px 10px;border-radius:20px;font-size:12px;">
                            مجدول
                        </span>
                    @elseif ($appointment->status === 'completed')
                        <span style="background:#dcfce7;color:#166534;padding:4px 10px;border-radius:20px;font-size:12px;">
                            مكتمل
                        </span>
                    @else
                        <span style="background:#fee2e2;color:#991b1b;padding:4px 10px;border-radius:20px;font-size:12px;">
                            ملغي
                        </span>
                    @endif
                </div>

                @if ($appointment->cancelled_at)
                    <div>
                        <div style="color:var(--muted);margin-bottom:6px">تاريخ الإلغاء</div>
                        <strong>{{ $appointment->cancelled_at->format('Y-m-d H:i') }}</strong>
                    </div>
                @endif

            </div>

            @if ($appointment->notes)
                <div style="margin-top:20px">
                    <div style="color:var(--muted);margin-bottom:6px">ملاحظات</div>
                    <div>{{ $appointment->notes }}</div>
                </div>
            @endif

        </div>

        {{-- الجلسات --}}
        <div class="card" style="margin-bottom:20px">

            <h3 style="margin-bottom:20px">جلسات الموعد</h3>

            <div class="table-responsive">

                <table class="table">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>نوع الجلسة</th>
                            <th>الاشتراك</th>
                            <th>الأخصائيون</th>
                            <th>الوقت</th>
                            <th>المدة</th>
                            <th>السعر</th>
                            <th>الخصم</th>
                            <th>الصافي</th>
                            <th>الحالة</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($appointment->sessions as $session)

                            <tr>

                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    {{ $session->session_name }}
                                </td>

                                <td>
                                    @if ($session->subscription)
                                        #{{ $session->subscription->id }}
                                    @else
                                        جلسة فردية
                                    @endif
                                </td>

                                <td>
                                    @forelse ($session->therapists as $therapist)
                                        <div>{{ $therapist->name }}</div>
                                    @empty
                                        -
                                    @endforelse
                                </td>

                                <td>
                                    {{ $session->start_time }} -
                                    {{ $session->end_time }}
                                </td>

                                <td>
                                    {{ $session->duration }} دقيقة
                                </td>

                                <td>
                                    {{ number_format((float) $session->price, 2) }}
                                </td>

                                <td>
                                    {{ number_format((float) $session->discount, 2) }}
                                </td>

                                <td>
                                    {{ number_format((float) $session->price - (float) $session->discount, 2) }}
                                </td>

                                <td>
                                    @if ($session->status === 'scheduled')
                                        <span style="background:#dbeafe;color:#1e40af;padding:4px 10px;border-radius:20px;font-size:12px;">
                                            مجدولة
                                        </span>
                                    @elseif ($session->status === 'completed')
                                        <span style="background:#dcfce7;color:#166534;padding:4px 10px;border-radius:20px;font-size:12px;">
                                            مكتملة
                                        </span>
                                    @else
                                        <span style="background:#fee2e2;color:#991b1b;padding:4px 10px;border-radius:20px;font-size:12px;">
                                            ملغاة
                                        </span>
                                    @endif
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="10" style="text-align:center">
                                    لا توجد جلسات داخل هذا الموعد
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        {{-- الحسابات --}}
        <div class="card">

            <h3 style="margin-bottom:20px">ملخص الحساب</h3>

            <div style="display:flex;justify-content:space-between;gap:15px;margin-bottom:12px">
                <span style="color:var(--muted)">إجمالي الجلسات الفردية</span>
                <strong>{{ number_format((float) $appointment->individual_total, 2) }}</strong>
            </div>

            <div style="display:flex;justify-content:space-between;gap:15px;margin-bottom:12px">
                <span style="color:var(--muted)">الخصم</span>
                <strong style="color:#dc2626">
                    {{ number_format((float) $appointment->discount, 2) }}
                </strong>
            </div>

            <hr style="border-color:var(--border,#e5e7eb);margin:15px 0">

            <div style="display:flex;justify-content:space-between;gap:15px">
                <strong>الإجمالي النهائي</strong>
                <strong style="font-size:20px;color:#16a34a">
                    {{ number_format((float) $appointment->final_total, 2) }}
                </strong>
            </div>

        </div>

    </div>

@endsection
