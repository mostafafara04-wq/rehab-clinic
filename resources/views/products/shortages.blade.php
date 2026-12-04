@extends('layouts.app')

@section('title', 'نواقص المنتجات')

@section('content')

    <div class="container">

        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">

            <div>
                <h2>نواقص المنتجات</h2>

                <p style="color:var(--muted)">
                    المنتجات التي تقل كميتها عن 3
                </p>
            </div>

            <div style="display:flex;gap:10px">

                <a href="{{ route('products.shortages.preview') }}" class="btn">
                    <i class="bi bi-file-pdf"></i>
                    معاينة PDF
                </a>


                <a href="{{ route('products.index') }}" class="btn">
                    رجوع
                </a>

            </div>

        </div>

        <div class="card">

            <div class="table-responsive">

                <table class="table">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>اسم المنتج</th>
                            <th>الوحدة</th>
                            <th>الكمية المتبقية</th>
                            <th>الحالة</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($products as $product)
                            <tr>

                                <td>{{ $loop->iteration }}</td>

                                <td>{{ $product->name }}</td>

                                <td>{{ $product->unit }}</td>

                                <td>{{ $product->quantity }}</td>

                                <td>
                                    @if ($product->quantity <= 0)
                                        <span style="color:#dc3545">
                                            نفد المخزون
                                        </span>
                                    @else
                                        <span style="color:#d97706">
                                            كمية منخفضة
                                        </span>
                                    @endif
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" style="text-align:center">
                                    لا توجد منتجات ناقصة
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

@endsection
