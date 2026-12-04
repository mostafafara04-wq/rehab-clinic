@extends('layouts.app')

@section('title', 'إدارة الأدوار والصلاحيات')

@section('content')
    @php
        $permissionGroups = [
            'subscriptions' => 'الاشتراكات',
            'patients' => 'المرضى',
            'appointments' => 'المواعيد',
            'products' => 'المنتجات',
            'therapists' => 'الأخصائيون',
            'therapist-commissions' => 'عمولات الأخصائيين',
            'session-types' => 'أنواع الجلسات',
            'cashbox' => 'الخزنة',
            'notifications' => 'الإشعارات',
            'expenses' => 'المصروفات',
            'payments' => 'المدفوعات',
            'packages' => 'الباقات',
            'reports' => 'التقارير',
            'roles' => 'إدارة الأدوار',
            'users' => 'إدارة المستخدمين',
            'calls' => 'المكالمات',
        ];

        $permissionNames = [
            'view' => 'عرض',
            'create' => 'إضافة',
            'edit' => 'تعديل',
            'delete' => 'حذف',
            'freeze' => 'تجميد',
            'unfreeze' => 'إلغاء التجميد',
            'refund' => 'استرجاع',
            'complete' => 'تنفيذ',
            'cancel' => 'إلغاء',
            'shortages.view' => 'عرض النواقص',
            'shortages.pdf' => 'تصدير النواقص PDF',
            'payout' => 'صرف المستحقات',
            'permissions' => 'إدارة الصلاحيات',
            'assign-role' => 'تعيين دور للمستخدم',
            'history.view' => 'عرض سجل المواعيد',
        ];
    @endphp

    <div class="container roles-page">

        {{-- رأس الصفحة --}}
        <div class="roles-header">
            <div>
                <h2>إدارة الأدوار والصلاحيات</h2>
                <p>أنشئ الأدوار وحدد الصلاحيات المتاحة لكل دور</p>
            </div>

            <button type="button" class="btn pri" id="openAddRoleModal">
                <i class="bi bi-plus-lg"></i>
                إضافة دور جديد
            </button>
        </div>

        {{-- الرسائل --}}
        @if (session('success'))
            <div class="card roles-message">
                <i class="bi bi-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="card roles-message">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="card roles-message">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="roles-layout">

            {{-- قائمة الأدوار --}}
            <aside class="card roles-sidebar">
                <div class="roles-sidebar-heading">
                    <h5>الأدوار الموجودة</h5>
                    <span>{{ $roles->count() }}</span>
                </div>

                @forelse($roles as $role)
                    <a href="{{ route('roles.index', ['role_id' => $role->id]) }}"
                        class="role-item {{ isset($roleSelected) && $roleSelected->id == $role->id ? 'active' : '' }}">

                        <span>
                            <i class="bi bi-person-badge"></i>
                            {{ $role->name }}
                        </span>

                        @if (isset($roleSelected) && $roleSelected->id == $role->id)
                            <i class="bi bi-check-circle-fill"></i>
                        @endif
                    </a>
                @empty
                    <div class="roles-empty">
                        لا توجد أدوار حتى الآن
                    </div>
                @endforelse
            </aside>

            {{-- الصلاحيات --}}
            <main class="roles-main">

                @if ($roleSelected)

                    <form method="POST" action="{{ route('roles.updatePermissions', $roleSelected) }}">
                        @csrf
                        @method('PUT')

                        <div class="card permissions-header">
                            <div>
                                <h5>صلاحيات الدور: {{ $roleSelected->name }}</h5>
                                <p>تحكم في الصلاحيات المتاحة لهذا الدور</p>
                            </div>

                            <button type="submit" class="btn pri">
                                <i class="bi bi-check-lg"></i>
                                حفظ التغييرات
                            </button>
                        </div>

                        @forelse($permissions as $groupName => $groupPermissions)
                            <div class="card permission-group">

                                <div class="permission-group-header">
                                    <div>
                                        <h5>
                                            {{ $permissionGroups[$groupName] ?? $groupName }}
                                        </h5>
                                        <small>{{ $groupPermissions->count() }} صلاحية</small>
                                    </div>

                                    <button type="button" class="btn select-group" data-group="{{ $loop->index }}">
                                        تحديد الكل
                                    </button>
                                </div>

                                <div class="permission-grid">

                                    @foreach ($groupPermissions as $permission)
                                        <label class="permission-item">

                                            @php
                                                $parts = explode('.', $permission->name, 2);
                                                $action = $parts[1] ?? '';

                                                $translatedAction = $permissionNames[$action] ?? $action;
                                            @endphp

                                            <span class="permission-name">
                                                {{ $translatedAction }}
                                            </span>

                                            <span class="permission-switch">
                                                <input type="checkbox" class="permission-checkbox"
                                                    data-group="{{ $loop->parent->index }}" name="permissions[]"
                                                    value="{{ $permission->name }}"
                                                    {{ $roleSelected->hasPermissionTo($permission->name) ? 'checked' : '' }}>

                                                <span class="switch-track"></span>
                                            </span>

                                        </label>
                                    @endforeach

                                </div>
                            </div>

                        @empty
                            <div class="card roles-empty">
                                لا توجد صلاحيات مسجلة في النظام.
                            </div>
                        @endforelse

                        <div class="permissions-footer">
                            <span>
                                <i class="bi bi-info-circle"></i>
                                احفظ التغييرات لتطبيق الصلاحيات الجديدة.
                            </span>

                            <button type="submit" class="btn pri">
                                <i class="bi bi-check-lg"></i>
                                حفظ جميع التغييرات
                            </button>
                        </div>

                    </form>

                    {{-- حذف الدور --}}
                    <div class="card role-delete">
                        <div>
                            <strong>{{ $roleSelected->name }}</strong>
                            <p>حذف هذا الدور من النظام</p>
                        </div>

                        <form method="POST" action="{{ route('roles.destroy', $roleSelected) }}"
                            onsubmit="return confirm('هل أنت متأكد من حذف هذا الدور؟')">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn">
                                <i class="bi bi-trash"></i>
                                حذف الدور
                            </button>
                        </form>
                    </div>
                @else
                    <div class="card roles-welcome">
                        <i class="bi bi-shield-lock"></i>
                        <h5>إدارة صلاحيات الأدوار</h5>
                        <p>
                            اختر دورًا من القائمة لعرض صلاحياته وتشغيل أو إيقاف الصلاحيات حسب احتياجك.
                        </p>
                    </div>

                @endif

            </main>
        </div>
    </div>

    {{-- مودال إضافة دور --}}
    <div id="addRoleModal" class="custom-role-modal">
        <div class="custom-role-dialog">
            <div class="modal-content roles-modal">

                <form method="POST" action="{{ route('roles.store') }}">
                    @csrf

                    <div class="modal-header">
                        <h5 class="modal-title">إضافة دور جديد</h5>

                        <button type="button" class="btn-close" id="closeAddRoleModal"></button>
                    </div>

                    <div class="modal-body">
                        <label for="role_name" class="form-label">اسم الدور</label>

                        <input type="text" id="role_name" name="name" class="input" placeholder="اكتب اسم الدور"
                            maxlength="255" required>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn" id="cancelAddRoleModal">
                            إلغاء
                        </button>

                        <button type="submit" class="btn pri">
                            <i class="bi bi-plus-lg"></i>
                            إنشاء الدور
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .roles-page {
            direction: rtl;
        }

        .roles-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .roles-header h2 {
            margin: 0 0 7px;
            font-size: 22px;
        }

        .roles-header p,
        .permissions-header p,
        .role-delete p {
            margin: 0;
            color: var(--muted);
            font-size: 13px;
        }

        .roles-message {
            padding: 13px 16px;
            margin-bottom: 15px;
        }

        .roles-layout {
            display: grid;
            grid-template-columns: 270px minmax(0, 1fr);
            gap: 18px;
            align-items: start;
        }

        .roles-sidebar {
            padding: 17px;
        }

        .roles-sidebar-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 17px;
        }

        .roles-sidebar-heading h5 {
            margin: 0;
            font-size: 15px;
        }

        .roles-sidebar-heading span {
            color: var(--muted);
            font-size: 13px;
        }

        .role-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            padding: 13px;
            margin-bottom: 8px;
            border: 1px solid var(--line);
            border-radius: 9px;
            color: var(--text);
            text-decoration: none;
            transition: .2s;
        }

        .role-item span {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .role-item:hover,
        .role-item.active {
            background: var(--panel2);
            border-color: var(--line);
            color: var(--text);
        }

        .role-item>i {
            font-size: 14px;
        }

        .roles-main {
            min-width: 0;
        }

        .permissions-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            padding: 17px;
            margin-bottom: 15px;
        }

        .permissions-header h5 {
            margin: 0 0 6px;
            font-size: 16px;
        }

        .permission-group {
            padding: 17px;
            margin-bottom: 15px;
        }

        .permission-group-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            padding-bottom: 14px;
            margin-bottom: 14px;
            border-bottom: 1px solid var(--line);
        }

        .permission-group-header h5 {
            margin: 0 0 5px;
            font-size: 15px;
            text-transform: capitalize;
        }

        .permission-group-header small {
            color: var(--muted);
            font-size: 12px;
        }

        .select-group {
            font-size: 12px;
            padding: 7px 11px;
        }

        .permission-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .permission-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            min-width: 0;
            padding: 13px;
            border: 1px solid var(--line);
            border-radius: 9px;
            cursor: pointer;
            transition: .2s;
        }

        .permission-item:hover {
            background: var(--panel2);
        }

        .permission-name {
            font-size: 13px;
            overflow-wrap: anywhere;
        }

        .permission-switch {
            position: relative;
            display: inline-flex;
            width: 44px;
            height: 24px;
            flex-shrink: 0;
        }

        .permission-switch input {
            position: absolute;
            width: 1px;
            height: 1px;
            opacity: 0;
        }

        .switch-track {
            position: absolute;
            inset: 0;
            background: var(--line);
            border: 1px solid var(--line);
            border-radius: 30px;
            cursor: pointer;
            transition: .2s;
        }

        .switch-track::before {
            content: "";
            position: absolute;
            top: 2px;
            right: 2px;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: var(--muted);
            transition: .2s;
        }

        .permission-switch input:checked+.switch-track {
            background: var(--primary);
            border-color: var(--primary);
        }

        .permission-switch input:checked+.switch-track::before {
            transform: translateX(-19px);
            background: #fff;
        }

        .permission-switch input:focus-visible+.switch-track {
            outline: 2px solid var(--primary);
            outline-offset: 3px;
        }

        .permissions-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding: 15px;
            margin-top: 15px;
            border: 1px solid var(--line);
            border-radius: 10px;
            background: var(--panel);
        }

        .permissions-footer span {
            color: var(--muted);
            font-size: 12px;
        }

        .roles-welcome,
        .roles-empty {
            padding: 35px 20px;
            text-align: center;
            color: var(--muted);
        }

        .roles-welcome>i {
            display: block;
            font-size: 38px;
            margin-bottom: 15px;
        }

        .roles-welcome h5 {
            color: var(--text);
            margin-bottom: 8px;
        }

        .roles-welcome p {
            margin: 0;
            font-size: 13px;
            line-height: 1.8;
        }

        .role-delete {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            padding: 15px;
            margin-top: 18px;
        }

        .role-delete p {
            margin-top: 5px;
        }

        .roles-modal {
            background: var(--panel);
            color: var(--text);
            border: 1px solid var(--line);
            border-radius: 12px;
        }

        .roles-modal .modal-header,
        .roles-modal .modal-footer {
            border-color: var(--line);
        }

        .roles-modal .modal-body {
            padding: 20px;
        }

        .roles-modal .form-label {
            display: block;
            margin-bottom: 9px;
        }

        .roles-modal .input {
            width: 100%;
        }

        .roles-modal .btn-close {
            filter: var(--bs-btn-close-white-filter, invert(1));
        }

        .custom-role-modal {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 99999;
            background: rgba(0, 0, 0, .7);
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .custom-role-modal.active {
            display: flex;
        }

        .custom-role-dialog {
            width: 100%;
            max-width: 500px;
        }

        .custom-role-modal .roles-modal {
            width: 100%;
            background: var(--panel);
            color: var(--text);
            border: 1px solid var(--line);
            border-radius: 12px;
            overflow: hidden;
        }

        body.modal-open {
            overflow: hidden;
        }

        @media (max-width: 850px) {
            .roles-layout {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .permission-grid {
                grid-template-columns: 1fr;
            }

            .permissions-header {
                align-items: stretch;
                flex-direction: column;
            }

            .permissions-header button,
            .permissions-footer button {
                width: 100%;
            }

            .permissions-footer {
                align-items: stretch;
                flex-direction: column;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // مودال إضافة دور
            const modal = document.getElementById('addRoleModal');
            const openButton = document.getElementById('openAddRoleModal');
            const closeButton = document.getElementById('closeAddRoleModal');
            const cancelButton = document.getElementById('cancelAddRoleModal');

            function openModal() {
                modal.classList.add('active');
                document.body.classList.add('modal-open');
                document.getElementById('role_name').focus();
            }

            function closeModal() {
                modal.classList.remove('active');
                document.body.classList.remove('modal-open');
            }

            openButton.addEventListener('click', openModal);
            closeButton.addEventListener('click', closeModal);
            cancelButton.addEventListener('click', closeModal);

            modal.addEventListener('click', function(event) {
                if (event.target === modal) {
                    closeModal();
                }
            });

            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape') {
                    closeModal();
                }
            });

            // تحديد كل صلاحيات المجموعة
            document.querySelectorAll('.select-group').forEach(function(button) {

                button.addEventListener('click', function() {

                    const group = this.dataset.group;

                    const checkboxes = document.querySelectorAll(
                        '.permission-checkbox[data-group="' + group + '"]'
                    );

                    const shouldCheck = Array.from(checkboxes).some(function(checkbox) {
                        return !checkbox.checked;
                    });

                    checkboxes.forEach(function(checkbox) {
                        checkbox.checked = shouldCheck;
                    });

                    this.textContent = shouldCheck ?
                        'إلغاء تحديد الكل' :
                        'تحديد الكل';
                });

            });

        });
    </script>
@endpush
