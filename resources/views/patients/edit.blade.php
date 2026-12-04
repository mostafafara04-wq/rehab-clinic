@extends('layouts.app')

@section('content')

    <div class="container">

        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
        @section('title', 'تعديل بيانات مريض')

        <a href="{{ route('patients.index') }}" class="btn">
            رجوع
        </a>
    </div>

    <div class="card">

        <form method="POST" action="{{ route('patients.update', $patient) }}">
            @csrf
            @method('PUT')

            <label>اسم المريض</label>
            <input type="text" name="name" class="input" value="{{ old('name', $patient->name) }}" required>

            @error('name')
                <div class="err">{{ $message }}</div>
            @enderror

            <label>رقم الهاتف</label>
            <input type="text" name="phone" class="input" value="{{ old('phone', $patient->phone) }}" required>

            @error('phone')
                <div class="err">{{ $message }}</div>
            @enderror

            <label>النوع</label>
            <select name="gender" class="input">
                <option value="">اختر النوع</option>

                <option value="male" @selected(old('gender', $patient->gender) == 'male')>
                    ذكر
                </option>

                <option value="female" @selected(old('gender', $patient->gender) == 'female')>
                    أنثى
                </option>
            </select>

            <label>تاريخ الميلاد</label>
            <input type="date" name="date_of_birth" class="input"
                value="{{ old('date_of_birth', optional($patient->date_of_birth)->format('Y-m-d')) }}">

            <label>العنوان</label>
            <textarea name="address" class="input" rows="3">{{ old('address', $patient->address) }}</textarea>

            <button type="submit" class="btn" style="margin-top:20px">
                حفظ التعديلات
            </button>

        </form>

    </div>

</div>

@endsection
