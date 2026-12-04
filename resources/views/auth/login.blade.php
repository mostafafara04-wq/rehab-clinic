@extends('layouts.guest')

@section('content')
    <div class="login">
        <div class="card">
            <img src="{{ asset('assets/images/logo.svg') }}" alt="logo">
            <h2 style="margin-top:10px">{{ config('app.name') }}</h2>
            <p style="color:var(--muted);font-size:13px">نظام إدارة عيادة العلاج الطبيعي</p>

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <label for="email">البريد الإلكتروني</label>
                <input class="input" id="email" type="email" name="email" value="{{ old('email') }}" required
                    autofocus>
                @error('email')
                    <div class="err">{{ $message }}</div>
                @enderror

                <label for="password">كلمة المرور</label>
                <input class="input" id="password" type="password" name="password" required>
                @error('password')
                    <div class="err">{{ $message }}</div>
                @enderror

                <button class="btn" type="submit">تسجيل الدخول</button>

                <a href="{{ route('register') }}" class="btn"
                    style="display:block;text-align:center;margin-top:10px;background:#6c757d;">
                    إنشاء حساب جديد
                </a>
            </form>
        </div>
    </div>
@endsection
