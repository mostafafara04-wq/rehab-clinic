@extends('layouts.app')

@section('title', 'لوحة التحكم')

@section('content')
<div class="container">

    <div class="card" style="margin-bottom: 24px;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
            <div>
                <h2 style="margin: 0 0 6px;">لوحة التحكم</h2>
                <p style="margin: 0; color: var(--muted);">
                    ملخص سريع عن حالة العيادة
                </p>
            </div>

            <div style="color: var(--muted); font-size: 14px;">
                {{ now()->translatedFormat('l، d F Y') }}
            </div>
        </div>
    </div>

    {{-- الإحصائيات --}}
    @if(
        auth()->user()->can('appointments.view') ||
        auth()->user()->can('patients.view') ||
        auth()->user()->can('subscriptions.view') ||
        auth()->user()->can('products.shortages.view')
    )
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 16px; margin-bottom: 24px;">

            @can('appointments.view')
                <div class="card">
                    <div style="color: var(--muted); font-size: 14px; margin-bottom: 12px;">
                        مواعيد اليوم
                    </div>
                    <div style="font-size: 30px; font-weight: 700;">
                        {{ $stats['todayAppointments'] ?? 0 }}
                    </div>
                    <div style="color: var(--muted); font-size: 13px; margin-top: 8px;">
                        إجمالي المواعيد المسجلة اليوم
                    </div>
                </div>
            @endcan

            @can('patients.view')
                <div class="card">
                    <div style="color: var(--muted); font-size: 14px; margin-bottom: 12px;">
                        إجمالي المرضى
                    </div>
                    <div style="font-size: 30px; font-weight: 700;">
                        {{ number_format($stats['patientsCount'] ?? 0) }}
                    </div>
                    <div style="color: var(--muted); font-size: 13px; margin-top: 8px;">
                        عدد المرضى المسجلين
                    </div>
                </div>
            @endcan

            @can('subscriptions.view')
                <div class="card">
                    <div style="color: var(--muted); font-size: 14px; margin-bottom: 12px;">
                        الاشتراكات
                    </div>
                    <div style="font-size: 30px; font-weight: 700;">
                        {{ number_format($stats['subscriptionsCount'] ?? 0) }}
                    </div>
                    <div style="color: var(--muted); font-size: 13px; margin-top: 8px;">
                        إجمالي الاشتراكات المسجلة
                    </div>
                </div>
            @endcan

            @can('products.shortages.view')
                <div class="card">
                    <div style="color: var(--muted); font-size: 14px; margin-bottom: 12px;">
                        المنتجات الناقصة
                    </div>
                    <div style="font-size: 30px; font-weight: 700;">
                        {{ number_format($stats['shortagesCount'] ?? 0) }}
                    </div>
                    <div style="color: var(--muted); font-size: 13px; margin-top: 8px;">
                        المنتجات التي كميتها أقل من 3
                    </div>
                </div>
            @endcan

        </div>
    @endif

    {{-- مواعيد اليوم --}}
    @can('appointments.view')
        <div class="card" style="margin-bottom: 24px;">

            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 18px;">
                <div>
                    <h3 style="margin: 0;">مواعيد اليوم</h3>
                    <p style="color: var(--muted); font-size: 13px; margin: 5px 0 0;">
                        المواعيد المسجلة لهذا اليوم
                    </p>
                </div>

                <a href="{{ route('appointments.index') }}" class="btn pri">
                    عرض كل المواعيد
                </a>
            </div>

            @if(($stats['todayAppointmentsList'] ?? collect())->isNotEmpty())
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>المريض</th>
                                <th>التاريخ</th>
                                <th>الوقت</th>
                                <th>الحالة</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($stats['todayAppointmentsList'] as $appointment)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        {{ $appointment->patient->name ?? '—' }}
                                    </td>

                                    <td>
                                        {{ $appointment->appointment_date }}
                                    </td>

                                    <td>
                                        {{ $appointment->start_time ?? '—' }}
                                    </td>

                                    <td>
                                        {{ $appointment->status ?? '—' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div style="text-align: center; padding: 30px 10px; color: var(--muted);">
                    <i class="bi bi-calendar-check" style="font-size: 30px;"></i>
                    <p style="margin: 10px 0 0;">لا توجد مواعيد مسجلة اليوم</p>
                </div>
            @endif

        </div>
    @endcan

    {{-- المنتجات الناقصة --}}
    @can('products.shortages.view')
        <div class="card">

            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 18px;">
                <div>
                    <h3 style="margin: 0;">تنبيهات المخزون</h3>
                    <p style="color: var(--muted); font-size: 13px; margin: 5px 0 0;">
                        المنتجات التي تحتاج إلى إعادة توفير
                    </p>
                </div>

                <a href="{{ route('products.shortages') }}" class="btn">
                    عرض النواقص
                </a>
            </div>

            @if(($stats['shortages'] ?? collect())->isNotEmpty())
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>اسم المنتج</th>
                                <th>الكمية المتبقية</th>
                                <th>الوحدة</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($stats['shortages'] as $product)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $product->name }}</td>
                                    <td>{{ number_format($product->quantity, 2) }}</td>
                                    <td>{{ $product->unit }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div style="text-align: center; padding: 30px 10px; color: var(--muted);">
                    <i class="bi bi-box-seam" style="font-size: 30px;"></i>
                    <p style="margin: 10px 0 0;">لا توجد منتجات ناقصة حاليًا</p>
                </div>
            @endif

        </div>
    @endcan

</div>
@endsection