@extends('layouts.app')


@section('content')

    <div class="container">

        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">

            <div>
            @section('title', 'أنواع الجلسات')

            <p style="color:var(--muted)">
                إدارة أنواع الجلسات وأسعارها ومدتها
            </p>
        </div>

        <a href="{{ route('session-types.create') }}" class="btn">
            + إضافة نوع جلسة
        </a>

    </div>

    @if (session('error'))
        <div class="err" role="alert">
            {{ session('error') }}
        </div>
    @endif


    <div class="card">

        <div style="margin-bottom:20px">
            <input type="text" id="search" class="input" placeholder="بحث باسم الجلسة..."
                value="{{ request('search') }}">
        </div>

        <div class="table-responsive">

            <table class="table">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>اسم الجلسة</th>
                        <th>المدة</th>
                        <th>السعر</th>
                        <th>الحالة</th>
                        <th width="120">الإجراءات</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($sessionTypes as $sessionType)
                        <tr>

                            <td>{{ $sessionType->id }}</td>

                            <td>{{ $sessionType->name }}</td>

                            <td>
                                {{ $sessionType->duration }}
                                دقيقة
                            </td>

                            <td>
                                {{ number_format($sessionType->price, 2) }}
                                ج.م
                            </td>

                            <td>
                                @if ($sessionType->is_active)
                                    <span
                                        style="
                                        background:#dcfce7;
                                        color:#166534;
                                        padding:4px 10px;
                                        border-radius:20px;
                                        font-size:12px;
                                    ">
                                        نشطة
                                    </span>
                                @else
                                    <span
                                        style="
                                        background:#fee2e2;
                                        color:#991b1b;
                                        padding:4px 10px;
                                        border-radius:20px;
                                        font-size:12px;
                                    ">
                                        غير نشطة
                                    </span>
                                @endif
                            </td>
                            <td>

                                <a href="{{ route('session-types.show', $sessionType) }}" title="عرض"
                                    style="margin-left:10px;text-decoration:none;">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <a href="{{ route('session-types.edit', $sessionType) }}" title="تعديل"
                                    style="margin-left:10px;text-decoration:none;">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <form action="{{ route('session-types.destroy', $sessionType) }}" method="POST"
                                    style="display:inline-block">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" title="حذف" onclick="return confirm('حذف نوع الجلسة؟')"
                                        style="border:none;background:none;cursor:pointer;padding:0;">
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" style="text-align:center">
                                لا توجد أنواع جلسات
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

        <div style="margin-top:20px">
            {{ $sessionTypes->links() }}
        </div>

    </div>

</div>

<script>
    let debounce;

    document.getElementById('search').addEventListener('input', function() {

        clearTimeout(debounce);

        debounce = setTimeout(() => {

            let url = new URL(window.location.href);

            if (this.value.trim() !== '') {
                url.searchParams.set('search', this.value);
            } else {
                url.searchParams.delete('search');
            }

            window.location.href = url.toString();

        }, 1000);

    });
</script>

@endsection
