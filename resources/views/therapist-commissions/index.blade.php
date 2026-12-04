@extends('layouts.app')

@section('title', 'عمولات الأخصائيين')

@section('content')
    <div class="container">

        @if (session('success'))
            <div class="alert-success" style="margin-bottom:15px">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert-danger" style="margin-bottom:15px">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="card" style="margin-bottom:20px">
            <form method="GET" action="{{ route('therapist-commissions.index') }}">
                <label for="therapist_id">الأخصائي</label>

                <select id="therapist_id" name="therapist_id" class="input" required>
                    <option value="">اختر الأخصائي</option>

                    @foreach ($therapists as $item)
                        <option value="{{ $item->id }}" @selected($therapist?->id === $item->id)>
                            {{ $item->name }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="btn" style="margin-top:12px">
                    عرض العمولات
                </button>
            </form>
        </div>

        @if ($therapist)

            {{-- ملخص العمولات --}}
            <div class="card" style="margin-bottom:20px">
                <h3 style="margin-bottom:15px">ملخص {{ $therapist->name }}</h3>

                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:15px">

                    <div>
                        <p style="color:var(--muted)">إجمالي الجلسات المكتملة</p>
                        <h3>{{ $sessionCount }}</h3>
                    </div>

                    <div>
                        <p style="color:var(--muted)">العمولات المستحقة</p>
                        <h3>{{ number_format($dueAmount, 2) }} ج.م</h3>
                    </div>

                    <div>
                        <p style="color:var(--muted)">العمولات المصروفة</p>
                        <h3>{{ number_format($paidAmount, 2) }} ج.م</h3>
                    </div>

                    <div>
                        <p style="color:var(--muted)">صافي المستحق حاليًا</p>
                        <h3>{{ number_format($dueAmount, 2) }} ج.م</h3>
                    </div>

                </div>

                <form method="POST" action="{{ route('therapist-commissions.store', $therapist) }}"
                    style="margin-top:18px">

                    @csrf

                    <div
                        style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:12px;align-items:end">

                        <div>
                            <label>تاريخ الصرف</label>

                            <input type="date" name="payout_date" class="input"
                                value="{{ old('payout_date', now()->format('Y-m-d')) }}" required>
                        </div>

                        <div>
                            <label>ملاحظات</label>

                            <input type="text" name="notes" class="input" value="{{ old('notes') }}">
                        </div>

                        <button type="submit" class="btn" @disabled($dueAmount <= 0)>
                            صرف المستحقات
                            ({{ number_format($dueAmount, 2) }} ج.م)
                        </button>

                    </div>
                </form>
            </div>

            {{-- الجلسات المكتملة --}}
            <div class="card" style="margin-bottom:20px">
                <h3 style="margin-bottom:15px">الجلسات المكتملة</h3>

                <div class="table-responsive">
                    <table class="table">

                        <thead>
                            <tr>
                                <th>المريض</th>
                                <th>تاريخ التنفيذ</th>
                                <th>نوع الجلسة</th>
                                <th>سعر الجلسة</th>
                                <th>النسبة</th>
                                <th>العمولة</th>
                                <th>الحالة</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($sessions as $session)
                                <tr>
                                    <td>{{ $session->appointment->patient->name }}</td>
                                    <td>{{ $session->updated_at->format('Y-m-d') }}</td>
                                    <td>{{ $session->sessionType->name }}</td>
                                    <td>{{ number_format($session->sessionType->price, 2) }} ج.م</td>
                                    <td>{{ number_format($session->commission_percentage, 2) }}%</td>
                                    <td>{{ number_format($session->commission_amount, 2) }} ج.م</td>
                                    <td>{{ $session->commission_payout_id ? 'تم صرفها' : 'مستحقة' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" style="text-align:center">
                                        لا توجد جلسات مكتملة
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                {{ $sessions->links() }}
            </div>

            {{-- سجل عمليات الصرف --}}
            <div class="card">

                <h3 style="margin-bottom:15px">سجل عمليات الصرف</h3>

                {{ $payouts->links() }}

                @forelse ($payouts as $payout)
                    <div style="border-bottom:1px solid #ddd;padding:12px 0">

                        <strong>{{ $payout->payout_date->format('Y-m-d') }}</strong>

                        <span style="margin-inline:10px">
                            {{ number_format($payout->amount, 2) }} ج.م
                        </span>

                        @if ($payout->notes)
                            <span style="color:var(--muted)">
                                {{ $payout->notes }}
                            </span>
                        @endif

                        <div class="table-responsive" style="margin-top:10px">

                            <table class="table">

                                <thead>
                                    <tr>
                                        <th>المريض</th>
                                        <th>تاريخ الجلسة</th>
                                        <th>نوع الجلسة</th>
                                        <th>العمولة</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse ($payout->sessions as $session)
                                        <tr>
                                            <td>{{ $session->appointment->patient->name }}</td>
                                            <td>{{ $session->updated_at->format('Y-m-d') }}</td>
                                            <td>{{ $session->sessionType->name }}</td>
                                            <td>{{ number_format($session->commission_amount, 2) }} ج.م</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" style="text-align:center">
                                                لا توجد جلسات مرتبطة بعملية الصرف.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>

                            </table>

                        </div>

                        {{ $payout->sessions->links() }}

                    </div>
                @empty
                    <p>لا توجد عمليات صرف سابقة لهذا الأخصائي.</p>
                @endforelse

            </div>

        @endif

    </div>
@endsection
