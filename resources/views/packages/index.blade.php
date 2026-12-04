@extends('layouts.app')

@section('title', 'الباقات')

@section('content')

    <div class="container">

        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">

            <div>
                <p style="color:var(--muted)">
                    إدارة الباقات العلاجية
                </p>
            </div>

            <a href="{{ route('packages.create') }}" class="btn">
                + إضافة باقة
            </a>

        </div>

        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="err" role="alert">
                {{ session('error') }}
            </div>
        @endif

        <div class="card">

            <div style="margin-bottom:20px">
                <input type="text" id="search" class="input" placeholder="بحث باسم الباقة..."
                    value="{{ request('search') }}">
            </div>

            <div class="table-responsive">

                <table class="table">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>اسم الباقة</th>
                            <th>السعر</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($packages as $package)
                            <tr>

                                <td>{{ $package->id }}</td>

                                <td>{{ $package->name }}</td>

                                <td>
                                    {{ number_format($package->price, 2) }}
                                    ج.م
                                </td>

                                <td>

                                    <a href="{{ route('packages.show', $package) }}" title="عرض" class="action-icon">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <a href="{{ route('packages.edit', $package) }}" title="تعديل" class="action-icon">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form action="{{ route('packages.destroy', $package) }}" method="POST"
                                        style="display:inline-block">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="action-btn" title="حذف"
                                            onclick="return confirm('حذف الباقة؟')">
                                            <i class="bi bi-trash"></i>
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" style="text-align:center">
                                    لا توجد باقات
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

            <div style="margin-top:20px">
                {{ $packages->links() }}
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
