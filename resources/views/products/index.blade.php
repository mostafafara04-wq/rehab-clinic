@extends('layouts.app')

@section('title', 'المنتجات')

@section('content')

    <div class="container">

        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">

            <div>
                <p style="color:var(--muted)">
                    إدارة منتجات ومستلزمات العيادة
                </p>
            </div>

            <div style="display:flex;gap:10px">

                <a href="{{ route('products.shortages') }}" class="btn">
                    <i class="bi bi-exclamation-triangle"></i>
                    النواقص
                </a>

                <a href="{{ route('products.create') }}" class="btn">
                    + إضافة منتج
                </a>

            </div>
        </div>

        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="card">

            <div style="margin-bottom:20px">
                <input type="text" id="search" class="input" placeholder="بحث باسم المنتج أو الوحدة..."
                    value="{{ request('search') }}">
            </div>

            <div class="table-responsive">

                <table class="table">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>اسم المنتج</th>
                            <th>الوحدة</th>
                            <th>السعر</th>
                            <th>الكمية</th>
                            <th width="120">الإجراءات</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($products as $product)
                            <tr>

                                <td>{{ $product->id }}</td>

                                <td>{{ $product->name }}</td>

                                <td>{{ $product->unit }}</td>

                                <td>
                                    {{ number_format($product->price, 2) }}
                                    ج.م
                                </td>

                                <td>{{ $product->quantity }}</td>

                                <td>

                                    <a href="{{ route('products.edit', $product) }}" title="تعديل">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form action="{{ route('products.destroy', $product) }}" method="POST"
                                        style="display:inline-block">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" title="حذف"
                                            onclick="return confirm('هل أنت متأكد من حذف المنتج؟')">
                                            <i class="bi bi-trash"></i>
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" style="text-align:center">
                                    لا توجد منتجات
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

            <div style="margin-top:20px">
                {{ $products->links() }}
            </div>

        </div>

    </div>

    <script>
        let debounce;

        document.getElementById('search').addEventListener('input', function() {

            clearTimeout(debounce);

            debounce = setTimeout(() => {

                let url = new URL(window.location.href);

                if (this.value.trim()) {
                    url.searchParams.set('search', this.value);
                } else {
                    url.searchParams.delete('search');
                }

                window.location.href = url.toString();

            }, 1000);

        });
    </script>

@endsection
