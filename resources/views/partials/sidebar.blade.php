{{-- الأزرار هنا للعرض فقط. الحماية الفعلية على الراوت والـ Policies. --}}
<aside class="side" id="side">

    <div class="brand">
        <img src="{{ asset('assets/images/logo.svg') }}" alt="logo">
        <div>
            {{ config('app.name') }}
            <small>العلاج الطبيعي</small>
        </div>
    </div>

    <nav class="nav">

        {{-- الرئيسية --}}
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'on' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                stroke-linejoin="round">
                <path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7h-6v7H4a1 1 0 0 1-1-1z" />
            </svg>
            الرئيسية
        </a>

        {{-- المرضى --}}
        @can('patients.view')
            <a href="{{ route('patients.index') }}" class="{{ request()->routeIs('patients.*') ? 'on' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                    stroke-linejoin="round">
                    <circle cx="9" cy="8" r="4" />
                    <path d="M2 21v-1a7 7 0 0 1 14 0v1M17 4.5a4 4 0 0 1 0 7.5M19 15a5 5 0 0 1 3 4.5V21" />
                </svg>
                المرضى
            </a>
        @endcan
        @can('calls.view')
            <a href="{{ route('calls.index') }}" class="{{ request()->routeIs('calls.*') ? 'on' : '' }}">
                <i class="bi bi-telephone"></i>
                <span>المكالمات</span>
            </a>
        @endcan

        {{-- الأخصائيين --}}
        @can('therapists.view')
            <a href="{{ route('therapists.index') }}" class="{{ request()->routeIs('therapists.*') ? 'on' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                    stroke-linejoin="round">
                    <path d="M12 3a4 4 0 1 0 0 8 4 4 0 0 0 0-8Z" />
                    <path d="M4 21v-2a8 8 0 0 1 16 0v2M12 14v4M10 16h4" />
                </svg>
                الأخصائيين
            </a>
        @endcan

        {{-- المنتجات --}}
        @can('products.view')
            <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'on' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                    stroke-linejoin="round">
                    <path d="m3 7 9-4 9 4-9 4z" />
                    <path d="M3 7v10l9 4 9-4V7M12 11v10" />
                    <path d="m7.5 5 9 4" />
                </svg>
                المنتجات
            </a>
        @endcan

        {{-- أنواع الجلسات --}}
        @can('session-types.view')
            <a href="{{ route('session-types.index') }}" class="{{ request()->routeIs('session-types.*') ? 'on' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                    stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9" />
                    <path d="M12 7v5l3 2M8 3.5 6.5 2M16 3.5 17.5 2" />
                </svg>
                أنواع الجلسات
            </a>
        @endcan

        {{-- الباقات --}}
        @can('packages.view')
            <a href="{{ route('packages.index') }}" class="{{ request()->routeIs('packages.*') ? 'on' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                    stroke-linejoin="round">
                    <rect x="3" y="6" width="18" height="15" rx="2" />
                    <path d="M3 10h18M12 6V3M8 3h8M9 15h6" />
                </svg>
                الباقات
            </a>
        @endcan

        {{-- الاشتراكات --}}
        @can('subscriptions.view')
            <a href="{{ route('subscriptions.index') }}" class="{{ request()->routeIs('subscriptions.*') ? 'on' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                    stroke-linejoin="round">
                    <path d="M4 5h16v16H4zM8 3v4M16 3v4M4 10h16" />
                    <path d="m9 15 2 2 4-4" />
                </svg>
                الاشتراكات
            </a>
        @endcan

        {{-- المواعيد --}}
        @can('appointments.view')
            <a href="{{ route('appointments.index') }}" class="{{ request()->routeIs('appointments.*') ? 'on' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                    stroke-linejoin="round">
                    <rect x="3" y="5" width="18" height="16" rx="2" />
                    <path d="M16 3v4M8 3v4M3 10h18M8 14h3M8 17h2" />
                </svg>
                المواعيد
            </a>
        @endcan

        {{-- الدفعات --}}
        @can('payments.view')
            <a href="{{ route('payments.index') }}" class="{{ request()->routeIs('payments.*') ? 'on' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                    stroke-linejoin="round">
                    <rect x="2" y="5" width="20" height="14" rx="2" />
                    <path d="M2 10h20M12 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4ZM6 15h1" />
                </svg>
                المدفوعات
            </a>
        @endcan

        {{-- المصروفات --}}
        @can('expenses.view')
            <a href="{{ route('expenses.index') }}" class="{{ request()->routeIs('expenses.*') ? 'on' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                    stroke-linejoin="round">
                    <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                </svg>
                المصروفات
            </a>
        @endcan

        {{-- عمولات الأخصائيين --}}
        @can('therapist-commissions.view')
            <a href="{{ route('therapist-commissions.index') }}"
                class="{{ request()->routeIs('therapist-commissions.*') ? 'on' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                    stroke-linejoin="round">
                    <circle cx="12" cy="8" r="4" />
                    <path d="M5 21v-2a7 7 0 0 1 14 0v2M16 3.5a4 4 0 0 1 0 9" />
                </svg>
                عمولات الأخصائيين
            </a>
        @endcan

        {{-- الخزنة --}}
        @can('cashbox.view')
            <a href="{{ route('cashbox.index') }}" class="{{ request()->routeIs('cashbox.*') ? 'on' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                    stroke-linejoin="round">
                    <rect x="3" y="5" width="18" height="16" rx="2" />
                    <path d="M3 10h18M12 10v11M8 15h1M16 15h1M9 5V3h6v2" />
                </svg>
                الخزنة
            </a>
        @endcan

        {{-- التقارير --}}
        @can('reports.view')
            <a href="{{ route('reports.index') }}" class="{{ request()->routeIs('reports.*') ? 'on' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                    stroke-linejoin="round">
                    <path d="M4 3h12l4 4v14H4z" />
                    <path d="M16 3v5h4M8 17v-3M12 17V9M16 17v-5" />
                </svg>
                التقارير
            </a>
        @endcan

        {{-- الصلاحيات --}}
        @can('roles.view')
            <a href="{{ route('roles.index') }}" class="{{ request()->routeIs('roles.*') ? 'on' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                    stroke-linejoin="round">
                    <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z" />
                    <path d="m9 12 2 2 4-4" />
                </svg>
                الصلاحيات
            </a>
        @endcan

        {{-- المستخدمين --}}
        @can('users.view')
            <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'on' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                    stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                    <circle cx="9" cy="7" r="4" />
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
                </svg>
                المستخدمين
            </a>
        @endcan

    </nav>

    <div class="user">
        <div class="av">{{ mb_substr(auth()->user()->name ?? 'م', 0, 1) }}</div>

        <div>
            {{ auth()->user()->name ?? 'المدير' }}<br>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">تسجيل الخروج</button>
            </form>
        </div>
    </div>

    <style>
        .side {
            display: flex;
            flex-direction: column;
            height: 100vh;
            height: 100dvh;
            overflow: hidden;
        }

        .side .nav {
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            overflow-x: hidden;
            padding-bottom: 12px;
        }

        .side .user {
            flex-shrink: 0;
            margin-top: auto;
            position: relative;
            z-index: 2;
            background: var(--panel);
            padding: 12px;
        }
    </style>
</aside>
