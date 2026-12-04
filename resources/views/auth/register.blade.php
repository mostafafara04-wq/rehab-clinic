@extends('layouts.guest')

@section('content')
    <div class="login">
        <div class="card">

            <img src="{{ asset('assets/images/logo.svg') }}" alt="logo">

            <h2 style="margin-top:10px">{{ config('app.name') }}</h2>

            <p style="color:var(--muted);font-size:13px">
                إنشاء حساب جديد
            </p>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <label for="name">الاسم</label>
                <input class="input" id="name" type="text" name="name" value="{{ old('name') }}" required
                    autofocus>
                @error('name')
                    <div class="err">{{ $message }}</div>
                @enderror

                <label for="email">البريد الإلكتروني</label>
                <input class="input" id="email" type="email" name="email" value="{{ old('email') }}" required>
                @error('email')
                    <div class="err">{{ $message }}</div>
                @enderror

                <label for="password">كلمة المرور</label>
                <input class="input" id="password" type="password" name="password" required>
                @error('password')
                    <div class="err">{{ $message }}</div>
                @enderror

                <label for="password_confirmation">تأكيد كلمة المرور</label>
                <input class="input" id="password_confirmation" type="password" name="password_confirmation" required>
                @error('password_confirmation')
                    <div class="err">{{ $message }}</div>
                @enderror

                <button class="btn" type="submit">
                    إنشاء الحساب
                </button>

                <div style="text-align:center;margin-top:15px">
                    <a href="{{ route('login') }}" style="color:var(--primary);text-decoration:none">
                        لديك حساب بالفعل؟ تسجيل الدخول
                    </a>
                </div>

            </form>

        </div>
    </div>
@endsection
