@extends('layouts.app')

@section('content')

    <div class="container">

        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
            <div>
            @section('title', 'الاخصائيين')
            <p style="color:var(--muted)">
                إدارة الأخصائيين بالعيادة
            </p>
        </div>

        <a href="{{ route('therapists.create') }}" class="btn">
            + إضافة أخصائي
        </a>
    </div>


    <div class="card">

        <div style="margin-bottom:20px">
            <input type="text" id="search" class="input" placeholder="بحث بالاسم أو الهاتف أو التخصص..."
                value="{{ request('search') }}">
        </div>

        <div class="table-responsive">

            <table class="table">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>الاسم</th>
                        <th>الهاتف</th>
                        <th>التخصص</th>
                        <th>النسبة</th>
                        <th>الحالة</th>
                        <th width="120">الإجراءات</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($therapists as $therapist)
                        <tr>

                            <td>
                            <td>{{ $therapist->id }}</td>

                            <td>{{ $therapist->name }}</td>

                            <td>{{ $therapist->phone ?: '-' }}</td>

                            <td>{{ $therapist->speciality ?: '-' }}</td>

                            <td>{{ $therapist->commission_percentage }}%</td>

                            <td>
                                @if ($therapist->is_active)
                                    <span
                                        style="
                                        background:#dcfce7;
                                        color:#166534;
                                        padding:4px 10px;
                                        border-radius:20px;
                                        font-size:12px;
                                    ">
                                        نشط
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
                                        غير نشط
                                    </span>
                                @endif
                            </td>

                            <td>

                                <a href="{{ route('therapists.edit', $therapist) }}" title="تعديل">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <form action="{{ route('therapists.destroy', $therapist) }}" method="POST"
                                    style="display:inline-block">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" title="حذف"
                                        onclick="return confirm('هل أنت متأكد من حذف الأخصائي؟')">
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" style="text-align:center;padding:20px">
                                لا يوجد أخصائيون مسجلون
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

        <div style="margin-top:20px">
            {{ $therapists->links() }}
        </div>

    </div>

</div>

<script>
    let debounce;

    document.getElementById('search').addEventListener('input', function() {

        clearTimeout(debounce);

        debounce = setTimeout(() => {

            const url = new URL(window.location.href);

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
