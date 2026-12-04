@extends('layouts.app')

@section('content')

    <div class="container">

        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">

            <div>
            @section('title', 'المصاريف')

            <p style="color:var(--muted)">
                إدارة ومتابعة مصروفات العيادة
            </p>
        </div>

        <a href="{{ route('expenses.create') }}" class="btn">
            + إضافة مصروف
        </a>

    </div>

    @if (session('error'))
        <div class="err" role="alert">
            {{ session('error') }}
        </div>
    @endif

    @if (session('success'))
        <div class="success" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">

        <div style="margin-bottom:20px">
            <input type="text" id="search" class="input" placeholder="بحث باسم المصروف..."
                value="{{ request('search') }}">
        </div>

   

        <div class="table-responsive">

            <table class="table">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>اسم المصروف</th>
                        <th>التصنيف</th>
                        <th>المبلغ</th>
                        <th>التاريخ</th>
                        <th>أضيف بواسطة</th>
                        <th width="120">الإجراءات</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($expenses as $expense)
                        <tr>

                            <td>{{ $expense->id }}</td>

                            <td>{{ $expense->title }}</td>

                            <td>
                                @switch($expense->category)
                                    @case('rent')
                                        إيجار
                                    @break

                                    @case('electricity')
                                        كهرباء
                                    @break

                                    @case('water')
                                        مياه
                                    @break

                                    @case('salaries')
                                        مرتبات
                                    @break

                                    @case('miscellaneous')
                                        نثريات
                                    @break

                                    @case('products')
                                        منتجات
                                    @break
                                @endswitch
                            </td>

                            <td>
                                {{ number_format($expense->amount, 2) }} ج.م
                            </td>

                            <td>
                                {{ $expense->expense_date->format('Y-m-d') }}
                            </td>

                            <td>
                                {{ $expense->user?->name ?? 'غير معروف' }}
                            </td>

                            <td>

                                <a href="{{ route('expenses.show', $expense) }}" title="عرض"
                                    style="margin-left:10px;text-decoration:none;">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <a href="{{ route('expenses.edit', $expense) }}" title="تعديل"
                                    style="margin-left:10px;text-decoration:none;">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <form action="{{ route('expenses.destroy', $expense) }}" method="POST"
                                    style="display:inline-block">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" title="حذف"
                                        onclick="return confirm('هل أنت متأكد من حذف المصروف؟')"
                                        style="border:none;background:none;cursor:pointer;padding:0;">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>

                            </td>

                        </tr>

                        @empty

                            <tr>
                                <td colspan="7" style="text-align:center">
                                    لا توجد مصروفات
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

            <div style="margin-top:20px">
                {{ $expenses->links() }}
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
