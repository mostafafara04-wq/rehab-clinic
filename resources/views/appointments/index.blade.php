@extends('layouts.app')

@section('title', 'المواعيد')

@section('content')

    <div class="container">

        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">

            <div>
                <p style="color:var(--muted)">
                    إدارة ومتابعة مواعيد المرضى والجلسات
                </p>
            </div>

            <div style="display:flex;gap:10px;align-items:center">

                <a href="{{ route('appointments.history') }}" class="btn">
                    <i class="bi bi-clock-history"></i>
                    سجل المواعيد
                </a>

                <a href="{{ route('appointments.create') }}" class="btn">
                    + إضافة موعد
                </a>

            </div>

        </div>

        @if (session('error'))
            <div class="err" role="alert">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="err" role="alert">
                {{ $errors->first() }}
            </div>
        @endif



        <div class="card">

            <div class="table-responsive">

                <table class="table">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>المريض</th>
                            <th>التاريخ</th>
                            <th>وقت البداية</th>
                            <th>وقت النهاية</th>
                            <th>الإجمالي النهائي</th>
                            <th>عدد الجلسات</th>
                            <th>الحالة</th>
                            <th width="180">الإجراءات</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($appointments as $appointment)
                            @php
                                $appointmentDateTime = \Carbon\Carbon::parse(
                                    $appointment->appointment_date->format('Y-m-d') . ' ' . $appointment->start_time,
                                );
                                $canComplete = \Illuminate\Support\Carbon::now()->greaterThanOrEqualTo(
                                    $appointmentDateTime,
                                );
                            @endphp
                            <tr>

                                <td>{{ $appointment->id }}</td>

                                <td>
                                    {{ $appointment->patient->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $appointment->appointment_date?->format('Y-m-d') ?? '-' }}
                                </td>

                                <td>
                                    {{ $appointment->start_time }}
                                </td>

                                <td>
                                    {{ $appointment->end_time }}
                                </td>
                                <td>
                                    {{ number_format((float) $appointment->final_total, 2) }}
                                </td>
                                <td>
                                    {{ $appointment->sessions->count() }}
                                </td>

                                <td>
                                    @if ($appointment->status === 'scheduled')
                                        <span
                                            style="background:#dbeafe;color:#1e40af;padding:4px 10px;border-radius:20px;font-size:12px;">
                                            مجدول
                                        </span>
                                    @elseif ($appointment->status === 'completed')
                                        <span
                                            style="background:#dcfce7;color:#166534;padding:4px 10px;border-radius:20px;font-size:12px;">
                                            مكتمل
                                        </span>
                                    @else
                                        <span
                                            style="background:#fee2e2;color:#991b1b;padding:4px 10px;border-radius:20px;font-size:12px;">
                                            ملغي
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div style="display:flex;align-items:center;gap:12px;white-space:nowrap;">

                                        <a href="{{ route('appointments.show', $appointment) }}" title="عرض"
                                            style="color:var(--muted);text-decoration:none;">
                                            <i class="bi bi-eye"></i>
                                        </a>

                                        @if ($appointment->status === 'scheduled')
                                            <a href="{{ route('appointments.edit', $appointment) }}" title="تعديل"
                                                style="color:#2563eb;text-decoration:none;">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>

                                            @if ($canComplete)
                                                <form action="{{ route('appointments.complete', $appointment) }}"
                                                    method="POST" style="display:inline-flex;margin:0;">
                                                    @csrf

                                                    <button type="submit" title="تنفيذ الموعد"
                                                        onclick="return confirm('هل تريد تنفيذ جميع جلسات هذا الموعد؟ سيتم خصم الجلسات واستهلاك المنتجات.')"
                                                        style="border:none;background:none;cursor:pointer;padding:0;color:#16a34a;">
                                                        <i class="bi bi-check-circle-fill"></i>
                                                    </button>
                                                </form>
                                            @endif

                                            <form action="{{ route('appointments.cancel', $appointment) }}" method="POST"
                                                style="display:inline-flex;margin:0;">
                                                @csrf

                                                <input type="hidden" name="deduct_sessions" value="1">

                                                <button type="submit" title="إلغاء مع خصم"
                                                    onclick="return confirm('هل تريد إلغاء الموعد بالكامل مع خصم الجلسات من الاشتراكات؟')"
                                                    style="border:none;background:none;cursor:pointer;padding:0;color:#ea580c;">
                                                    <i class="bi bi-calendar-x"></i>
                                                </button>
                                            </form>

                                            <form action="{{ route('appointments.cancel', $appointment) }}" method="POST"
                                                style="display:inline-flex;margin:0;">
                                                @csrf

                                                <input type="hidden" name="deduct_sessions" value="0">

                                                <button type="submit" title="إلغاء بدون خصم"
                                                    onclick="return confirm('هل تريد إلغاء الموعد بالكامل بدون خصم الجلسات؟')"
                                                    style="border:none;background:none;cursor:pointer;padding:0;color:#dc2626;">
                                                    <i class="bi bi-slash-circle"></i>
                                                </button>
                                            </form>
                                        @endif

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" style="text-align:center">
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
