@extends('layouts.app')

@section('title', 'تفاصيل المصروف')

@section('content')

    <div class="container">

        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">

            <div>
                <p style="color:var(--muted)">
                    تفاصيل المصروف المسجل
                </p>
            </div>
        </div>

        <div class="card">

            <p>
                <strong>اسم المصروف:</strong>
                {{ $expense->title }}
            </p>

            <p>
                <strong>التصنيف:</strong>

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
            </p>

            <p>
                <strong>المبلغ:</strong>
                {{ number_format($expense->amount, 2) }} جنيه
            </p>

            <p>
                <strong>التاريخ:</strong>
                {{ $expense->expense_date->format('Y-m-d') }}
            </p>

            <p>
                <strong>سجل بواسطة:</strong>
                {{ $expense->user->name ?? 'غير معروف' }}
            </p>

            <p>
                <strong>الملاحظات:</strong>
                {{ $expense->notes ?: 'لا توجد ملاحظات' }}
            </p>

            <a href="{{ route('expenses.index', $expense) }}" class="btn pri">
                رجوع
            </a>

        </div>


    @endsection
