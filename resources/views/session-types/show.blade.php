@extends('layouts.app')

@section('title', $sessionType->name)

@section('content')

    <div class="container">

        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">

            <div>
                <h2>{{ $sessionType->name }}</h2>
                <p style="color:var(--muted)">
                    تفاصيل نوع الجلسة
                </p>
            </div>

            <a href="{{ route('session-types.index') }}" class="btn">
                رجوع
            </a>

        </div>

        <div class="card">

            <table class="table">

                <tbody>

                    <tr>
                        <th width="250">اسم الجلسة</th>
                        <td>{{ $sessionType->name }}</td>
                    </tr>
                    <tr>
                        <th width="250">تصنيف الجلسة</th>
                        <td>{{ $sessionType->category }}</td>
                    </tr>

                    <tr>
                        <th>مدة الجلسة</th>
                        <td>
                            {{ $sessionType->duration }}
                            دقيقة
                        </td>
                    </tr>

                    <tr>
                        <th>سعر الجلسة</th>
                        <td>
                            {{ number_format($sessionType->price, 2) }}
                            ج.م
                        </td>
                    </tr>

                </tbody>

            </table>

        </div>

        <div class="card" style="margin-top:20px">

            <h3 style="margin-bottom:20px">
                المنتجات المستخدمة
            </h3>

            <table class="table">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>المنتج</th>
                        <th>الوحدة</th>
                        <th>الكمية المستخدمة</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($sessionType->products as $product)
                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>
                                {{ $product->name }}
                            </td>

                            <td>
                                {{ $product->unit }}
                            </td>

                            <td>
                                {{ $product->pivot->quantity }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" style="text-align:center">
                                لا توجد منتجات مرتبطة بهذه الجلسة
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

@endsection
