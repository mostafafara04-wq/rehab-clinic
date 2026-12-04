<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') | {{ config('app.name') }}</title>
    <link rel="icon" href="{{ asset('assets/images/logo.svg') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/cairo.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/tom-select/tom-select.css') }}">
    <script src="{{ asset('vendor/tom-select/tom-select.complete.min.js') }}"></script>

    {{-- Select2 --}}
    <link rel="stylesheet" href="{{ asset('assets/css/select2.min.css') }}">

    {{-- jQuery --}}
    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>

    {{-- Select2 JS --}}
    <script src="{{ asset('assets/js/select2.min.js') }}"></script>

    @stack('styles')
</head>



<body>

    @php
        $notifications = collect($notifications ?? []);
        $notificationCount = $notifications->count();
    @endphp

    <div class="app">

        @include('partials.sidebar')

        <main class="main">

            <div class="top">

                <div class="l">

                    <button class="menu" type="button"
                        onclick="document.getElementById('side').classList.toggle('open')">
                        ☰
                    </button>

                    <h1>@yield('title')</h1>

                </div>

                @can('notifications.delete')
                    <div class="notification-wrapper">

                    <button type="button" class="notification-button" id="notificationButton" aria-label="الإشعارات"
                        aria-expanded="false">

                        <i class="bi bi-bell"></i>

                        @if ($notificationCount > 0)
                            <span class="notification-badge">
                                {{ $notificationCount > 99 ? '99+' : $notificationCount }}
                            </span>
                        @endif

                    </button>
                        <div class="notification-dropdown" id="notificationDropdown">

                            <div class="notification-header">
                                <h3>الإشعارات</h3>
                                <span>{{ $notificationCount }} تنبيه</span>
                            </div>

                            <div class="notification-list">

                                @forelse ($notifications as $notification)
                                    <div class="notification-item">

                                        <a href="{{ data_get($notification, 'url', '#') }}" class="notification-link"
                                            style="display:flex;align-items:center;gap:10px;flex:1;min-width:0;text-decoration:none;color:inherit;">

                                            <div class="notification-icon {{ data_get($notification, 'level', 'info') }}">
                                                @if (data_get($notification, 'level') === 'danger')
                                                    <i class="bi bi-exclamation-triangle"></i>
                                                @elseif (data_get($notification, 'level') === 'warning')
                                                    <i class="bi bi-exclamation-circle"></i>
                                                @else
                                                    <i class="bi bi-info-circle"></i>
                                                @endif
                                            </div>

                                            <div class="notification-content">
                                                <strong>{{ data_get($notification, 'title') }}</strong>
                                                <small>{{ data_get($notification, 'message') }}</small>
                                            </div>

                                        </a>

                                        <form action="{{ route('notifications.destroy') }}" method="POST">
                                            @csrf
                                            @method('DELETE')

                                            <input type="hidden" name="key" value="{{ $notification['key'] }}">

                                            <button type="submit" title="حذف الإشعار"
                                                style="border:0;background:transparent;cursor:pointer;padding:8px;color:var(--muted);">

                                                <i class="bi bi-x-lg"></i>

                                            </button>
                                        </form>

                                    </div>

                                @empty

                                    <div class="notification-empty">
                                        <i class="bi bi-check-circle"></i>
                                        لا توجد إشعارات حاليًا
                                    </div>
                                @endforelse

                            </div>

                        </div>
                    </div>
                @endcan

                @yield('actions')

            </div>

            @if (session('success'))
                <div class="alert">{{ session('success') }}</div>
            @endif

            @yield('content')

        </main>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const button = document.getElementById('notificationButton');
            const dropdown = document.getElementById('notificationDropdown');

            if (!button || !dropdown) {
                return;
            }

            button.addEventListener('click', function(event) {
                event.stopPropagation();

                const isOpen = dropdown.classList.toggle('show');

                button.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });

            document.addEventListener('click', function(event) {
                if (!dropdown.contains(event.target) && !button.contains(event.target)) {
                    dropdown.classList.remove('show');
                    button.setAttribute('aria-expanded', 'false');
                }
            });

            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape') {
                    dropdown.classList.remove('show');
                    button.setAttribute('aria-expanded', 'false');
                }
            });

        });
    </script>

    @stack('scripts')

</body>

</html>
