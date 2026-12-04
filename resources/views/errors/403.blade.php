@extends('layouts.app')

@section('title', 'غير مسموح بالدخول')

@section('content')
    <div class="container error-page">

        <div class="card error-card">

            <div class="error-icon">
                <i class="bi bi-shield-lock"></i>
            </div>

            <div class="error-code">403</div>

            <h2>عذرًا، ليس لديك صلاحية للدخول</h2>

            <p>
                لا تملك الصلاحيات المطلوبة للوصول إلى هذه الصفحة.
                إذا كنت تعتقد أن هذا خطأ، يرجى التواصل مع مدير النظام.
            </p>

            <div class="error-divider"></div>

            <div class="error-actions">
                <a href="{{ route('dashboard') }}" class="btn pri">
                    <i class="bi bi-house"></i>
                    العودة للرئيسية
                </a>
            </div>

            <div class="error-footer">
                <i class="bi bi-info-circle"></i>
                رمز الخطأ: 403 — Forbidden
            </div>

        </div>

    </div>
@endsection

@push('styles')
    <style>
        .error-page {
            min-height: 75vh;
            display: flex;
            align-items: center;
            justify-content: center;
            direction: rtl;
        }

        .error-card {
            width: 100%;
            max-width: 560px;
            padding: 45px 30px;
            text-align: center;
            border: 1px solid var(--line);
            border-radius: 16px;
        }

        .error-icon {
            width: 82px;
            height: 82px;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: var(--panel2);
            border: 1px solid var(--line);
            color: var(--muted);
            font-size: 36px;
        }

        .error-code {
            font-size: 76px;
            font-weight: 800;
            line-height: 1.2;
            color: var(--text);
            letter-spacing: 3px;
        }

        .error-card h2 {
            font-size: 21px;
            margin: 12px 0;
            color: var(--text);
        }

        .error-card p {
            max-width: 400px;
            margin: 0 auto;
            color: var(--muted);
            font-size: 14px;
            line-height: 2;
        }

        .error-divider {
            width: 55px;
            height: 2px;
            margin: 25px auto;
            background: var(--line);
        }

        .error-actions {
            display: flex;
            justify-content: center;
        }

        .error-actions .btn {
            padding: 11px 22px;
            border-radius: 9px;
        }

        .error-footer {
            margin-top: 30px;
            padding-top: 18px;
            border-top: 1px solid var(--line);
            color: var(--muted);
            font-size: 12px;
        }

        .error-footer i {
            margin-left: 5px;
        }

        @media (max-width: 576px) {
            .error-card {
                padding: 35px 18px;
            }

            .error-code {
                font-size: 60px;
            }

            .error-card h2 {
                font-size: 18px;
            }
        }
    </style>
@endpush
