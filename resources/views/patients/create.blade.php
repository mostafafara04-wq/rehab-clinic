@extends('layouts.app')

@section('content')
    <div class="container">

        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
        @section('title', 'إضافة مريض جديد')

        <a href="{{ route('patients.index') }}" class="btn">
            رجوع
        </a>
    </div>

    <div class="card">

        <form method="POST" action="{{ route('patients.store') }}">
            @csrf

            <label>اسم المريض</label>
            <input type="text" name="name" class="input" value="{{ old('name') }}" required>

            @error('name')
                <div class="err">{{ $message }}</div>
            @enderror

            <label>رقم الهاتف</label>
            <input type="text" name="phone" class="input" value="{{ old('phone') }}" required>

            @error('phone')
                <div class="err">{{ $message }}</div>
            @enderror

            <label>النوع</label>
            <select name="gender" class="input">
                <option value="">اختر النوع</option>
                <option value="male">ذكر</option>
                <option value="female">أنثى</option>
            </select>

            <label>تاريخ الميلاد</label>
            <input type="date" name="date_of_birth" class="input" value="{{ old('date_of_birth') }}">

            <label>العنوان</label>
            <textarea name="address" class="input" rows="3">{{ old('address') }}</textarea>

            <button type="submit" class="btn" style="margin-top:20px">
                حفظ المريض
            </button>

        </form>

    </div>

</div>
@endsection
