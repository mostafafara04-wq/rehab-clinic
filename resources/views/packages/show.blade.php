@extends('layouts.app')

@section('title', $package->name)

@section('content')

<div class="container">

    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">

        <h2>{{ $package->name }}</h2>

        <a
            href="{{ route('packages.index') }}"
            class="btn"
        >
            رجوع
        </a>

    </div>

    <div class="card">

        <table class="table">

            <tbody>

                <tr>
                    <th width="250">
                        اسم الباقة
                    </th>
                    <td>{{ $package->name }}</td>
                </tr>

                <tr>
                    <th>السعر</th>
                    <td>
                        {{ number_format($package->price,2) }}
                        ج.م
                    </td>
                </tr>

                <tr>
                    <th>ملاحظات</th>

                    <td>
                        {{ $package->notes ?: '-' }}
                    </td>

                </tr>

            </tbody>

        </table>

    </div>

    <div class="card" style="margin-top:20px">

        <h3>
            الجلسات داخل الباقة
        </h3>

        <table class="table">

            <thead>

                <tr>
                    <th>#</th>
                    <th>الجلسة</th>
                    <th>العدد</th>
                </tr>

            </thead>

            <tbody>

            @forelse($package->sessionTypes as $sessionType)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $sessionType->name }}</td>

                    <td>{{ $sessionType->pivot->quantity }}</td>

                </tr>

            @empty

                <tr>
                    <td colspan="3" style="text-align:center">
                        لا توجد جلسات
                    </td>
                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection
