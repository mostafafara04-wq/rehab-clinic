@extends('layouts.app')

@section('title', 'تعديل المصروف')

@section('content')

    <div class="container">

        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">

            <div>
                <p style="color:var(--muted)">
                    تعديل بيانات المصروف
                </p>
            </div>
        </div>

        <div class="card">

            <form action="{{ route('expenses.update', $expense) }}" method="POST">

                @csrf
                @method('PUT')

                <label>اسم المصروف</label>

                <input type="text" name="title" class="input" value="{{ old('title', $expense->title) }}" required>

                @error('title')
                    <div class="text-danger">{{ $message }}</div>
                @enderror

                <label>التصنيف</label>

                <select name="category" class="input" required>

                    <option value="">اختر التصنيف</option>

                    <option value="rent" @selected(old('category', $expense->category) == 'rent')>إيجار</option>
                    <option value="electricity" @selected(old('category', $expense->category) == 'electricity')>كهرباء</option>
                    <option value="water" @selected(old('category', $expense->category) == 'water')>مياه</option>
                    <option value="salaries" @selected(old('category', $expense->category) == 'salaries')>مرتبات</option>
                    <option value="miscellaneous" @selected(old('category', $expense->category) == 'miscellaneous')>نثريات</option>
                    <option value="products" @selected(old('category', $expense->category) == 'products')>منتجات</option>

                </select>

                @error('category')
                    <div class="text-danger">{{ $message }}</div>
                @enderror

                <label>المبلغ</label>

                <input type="number" name="amount" class="input" step="0.01" min="0.01"
                    value="{{ old('amount', $expense->amount) }}" required>

                @error('amount')
                    <div class="text-danger">{{ $message }}</div>
                @enderror

                <label>تاريخ المصروف</label>

                <input type="date" name="expense_date" class="input"
                    value="{{ old('expense_date', $expense->expense_date->format('Y-m-d')) }}" required>

                @error('expense_date')
                    <div class="text-danger">{{ $message }}</div>
                @enderror

                <label>ملاحظات</label>

                <textarea name="notes" rows="4" class="input">{{ old('notes', $expense->notes) }}</textarea>

                @error('notes')
                    <div class="text-danger">{{ $message }}</div>
                @enderror

                <button type="submit" class="btn pri" style="margin-top:20px;">
                    حفظ التعديلات
                </button>

            </form>

        </div>


    @endsection
