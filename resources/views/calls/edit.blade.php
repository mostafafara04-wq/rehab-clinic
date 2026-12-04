@extends('layouts.app')

@section('title', 'تعديل المكالمة')

@section('content')

    <div class="container">

        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">

            <div>
                <p style="color:var(--muted)">
                    تعديل بيانات المكالمة
                </p>
            </div>

            <a href="{{ route('calls.index') }}" class="btn">
                <i class="bi bi-arrow-right"></i>
                رجوع
            </a>

        </div>

        <div class="card">

            <form action="{{ route('calls.update', $call) }}" method="POST">
                @csrf
                @method('PUT')

                <div style="display:grid;grid-template-columns:repeat(2, minmax(0, 1fr));gap:20px">

                    <div>
                        <label>اسم الشخص <span style="color:red">*</span></label>
                        <input type="text" name="name" class="input"
                            value="{{ old('name', $call->name) }}" required>
                        @error('name')
                            <div style="color:red;margin-top:5px">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label>رقم التليفون <span style="color:red">*</span></label>
                        <input type="text" name="phone" class="input"
                            value="{{ old('phone', $call->phone) }}" required>
                        @error('phone')
                            <div style="color:red;margin-top:5px">{{ $message }}</div>
                        @enderror
                    </div>

                    <div style="grid-column:1 / -1">
                        <label>الإصابة أو المشكلة</label>
                        <textarea name="injury" class="input" rows="3">{{ old('injury', $call->injury) }}</textarea>
                        @error('injury')
                            <div style="color:red;margin-top:5px">{{ $message }}</div>
                        @enderror
                    </div>

                    <div style="grid-column:1 / -1">
                        <label>ملخص المكالمة</label>
                        <textarea name="summary" class="input" rows="5">{{ old('summary', $call->summary) }}</textarea>
                        @error('summary')
                            <div style="color:red;margin-top:5px">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div style="margin-top:20px;display:flex;gap:10px">

                    <button type="submit" class="btn pri">
                        حفظ التعديلات
                    </button>

                    <a href="{{ route('calls.index') }}" class="btn">
                        إلغاء
                    </a>

                </div>

            </form>

        </div>

    </div>

@endsection