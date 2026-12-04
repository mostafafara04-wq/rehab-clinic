@extends('layouts.app')

@section('title', 'تعديل أخصائي')

@section('content')

    <div class="container">

        <h2 style="margin-bottom:20px">
            تعديل بيانات الأخصائي
        </h2>

        <div class="card">

            <form method="POST" action="{{ route('therapists.update', $therapist) }}">
                @csrf
                @method('PUT')

                <label>الاسم</label>
                <input type="text" name="name" class="input" value="{{ old('name', $therapist->name) }}" required>

                @error('name')
                    <div class="err">{{ $message }}</div>
                @enderror

                <label>رقم الهاتف</label>
                <input type="text" name="phone" class="input" value="{{ old('phone', $therapist->phone) }}">

                <label>التخصص</label>
                <input type="text" name="speciality" class="input"
                    value="{{ old('speciality', $therapist->speciality) }}">

                <label>نسبة الأخصائي (%)</label>
                <input type="number" name="commission_percentage" class="input" min="0" max="100"
                    step="0.01" value="{{ old('commission_percentage', $therapist->commission_percentage) }}" required>

                @error('commission_percentage')
                    <div class="err">{{ $message }}</div>
                @enderror

                <div style="margin:15px 0">
                    <label>
                        <input type="checkbox" name="is_active" value="1" {{ $therapist->is_active ? 'checked' : '' }}>
                        نشط
                    </label>
                </div>

                <button class="btn" type="submit">
                    حفظ التعديلات
                </button>

            </form>

        </div>

    </div>

@endsection
