@extends('layouts.app')

@section('title', 'تعديل نوع جلسة')

@section('content')

<div class="container">

    <h2 style="margin-bottom:20px">
        تعديل نوع الجلسة
    </h2>

    <div class="card">

        <form method="POST"
              action="{{ route('session-types.update',$sessionType) }}">

            @csrf
            @method('PUT')

            <label>اسم الجلسة</label>
            <input
                type="text"
                name="name"
                class="input"
                value="{{ old('name',$sessionType->name) }}"
                required
            >

            @error('name')
                <div class="err">{{ $message }}</div>
            @enderror

            <label>تصنيف الجلسة</label>

            <select name="category" class="input" required>

                <option value="">اختر تصنيف الجلسة</option>

                <option value="recovery"
                    {{ old('category', $sessionType->category) == 'recovery' ? 'selected' : '' }}>
                    ريكفري
                </option>

                <option value="rehabilitation"
                    {{ old('category', $sessionType->category) == 'rehabilitation' ? 'selected' : '' }}>
                    تأهيل
                </option>

                <option value="physical_therapy"
                    {{ old('category', $sessionType->category) == 'physical_therapy' ? 'selected' : '' }}>
                    علاج طبيعي
                </option>

            </select>

            @error('category')
                <div class="err">{{ $message }}</div>
            @enderror

            <label>مدة الجلسة (بالدقائق)</label>
            <input
                type="number"
                name="duration"
                min="1"
                class="input"
                value="{{ old('duration',$sessionType->duration) }}"
                required
            >

            @error('duration')
                <div class="err">{{ $message }}</div>
            @enderror

            <label>السعر</label>
            <input
                type="number"
                step="0.01"
                min="0"
                name="price"
                class="input"
                value="{{ old('price',$sessionType->price) }}"
                required
            >

            @error('price')
                <div class="err">{{ $message }}</div>
            @enderror

            <div style="margin:15px 0">
                <label>
                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        {{ old('is_active', $sessionType->is_active) ? 'checked' : '' }}
                    >
                    نشطة
                </label>
            </div>

            <button class="btn" type="submit">
                حفظ التعديلات
            </button>

        </form>

    </div>

</div>

@endsection
