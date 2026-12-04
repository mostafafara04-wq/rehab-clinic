@extends('layouts.app')

@section('title', 'إضافة أخصائي')

@section('content')

    <div class="container">

        <h2 style="margin-bottom:20px">
            إضافة أخصائي جديد
        </h2>

        <div class="card">

            <form method="POST" action="{{ route('therapists.store') }}">
                @csrf

                <label>الاسم</label>
                <input type="text" name="name" class="input" value="{{ old('name') }}" required>

                @error('name')
                    <div class="err">{{ $message }}</div>
                @enderror

                <label>رقم الهاتف</label>
                <input type="text" name="phone" class="input" value="{{ old('phone') }}">

                <label>التخصص</label>
                <input type="text" name="speciality" class="input" value="{{ old('speciality') }}">

                <label>نسبة الأخصائي (%)</label>
                <input type="number" name="commission_percentage" class="input" min="0" max="100"
                    step="0.01" value="{{ old('commission_percentage', 0) }}" required>

                @error('commission_percentage')
                    <div class="err">{{ $message }}</div>
                @enderror

                <div style="margin:15px 0">
                    <label>
                        <input type="checkbox" name="is_active" value="1" checked>
                        نشط
                    </label>
                </div>

                <button class="btn" type="submit">
                    حفظ
                </button>

            </form>

        </div>

    </div>

@endsection
