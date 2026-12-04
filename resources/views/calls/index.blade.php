@extends('layouts.app')

@section('title', 'المكالمات')

@section('content')

    <div class="container">

        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">

            <div>
                <p style="color:var(--muted)">
                    إدارة وتسجيل مكالمات الأشخاص والاستفسارات
                </p>
            </div>

            <div style="display:flex;gap:10px">

                <a href="{{ route('calls.create') }}" class="btn">
                    + تسجيل مكالمة
                </a>

            </div>
        </div>


        <div class="card">

            <div style="margin-bottom:20px">
                <input type="text" id="search" class="input"
                    placeholder="بحث بالاسم أو رقم التليفون أو الإصابة..."
                    value="{{ request('search') }}">
            </div>

            <div class="table-responsive">

                <table class="table">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>الاسم</th>
                            <th>رقم التليفون</th>
                            <th>الإصابة / المشكلة</th>
                            <th>ملخص المكالمة</th>
                            <th>التاريخ</th>
                            <th width="120">الإجراءات</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($calls as $call)
                            <tr>

                                <td>{{ $call->id }}</td>

                                <td>{{ $call->name }}</td>

                                <td>{{ $call->phone }}</td>

                                <td>{{ $call->injury ?: '-' }}</td>

                                <td>{{ $call->summary ?: '-' }}</td>

                                <td>
                                    @php
                                        $displayDate = $call->updated_at && $call->created_at &&
                                            $call->updated_at->gt($call->created_at)
                                                ? $call->updated_at
                                                : $call->created_at;
                                    @endphp

                                    {{ $displayDate ? $displayDate->format('Y/m/d h:i A') : '-' }}
                                </td>

                                <td>

                                    <a href="{{ route('calls.edit', $call) }}" title="تعديل">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form action="{{ route('calls.destroy', $call) }}" method="POST"
                                        style="display:inline-block">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" title="حذف"
                                            onclick="return confirm('هل أنت متأكد من حذف المكالمة؟')">
                                            <i class="bi bi-trash"></i>
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" style="text-align:center">
                                    لا توجد مكالمات مسجلة
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div style="margin-top:20px">
                {{ $calls->links() }}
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

                url.searchParams.delete('page');

                window.location.href = url.toString();

            }, 700);

        });
    </script>

@endsection
