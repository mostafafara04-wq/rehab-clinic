@extends('layouts.app')

@section('content')
<div class="container">

    <div class="card mb-4">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h4 class="mb-1">إدارة المستخدمين</h4>
                <p class="text-muted mb-0">عرض المستخدمين وتحديد الأدوار والصلاحيات الخاصة بهم</p>
            </div>

            <div class="text-muted">
                إجمالي المستخدمين: <strong>{{ $users->total() }}</strong>
            </div>
        </div>
    </div>

  

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>اسم المستخدم</th>
                            <th>البريد الإلكتروني</th>
                            <th>الدور الحالي</th>
                            <th>تغيير الدور</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td>{{ $users->firstItem() + $loop->index }}</td>

                                <td>
                                    <strong>{{ $user->name }}</strong>
                                </td>

                                <td>{{ $user->email }}</td>

                                <td>
                                    @forelse($user->roles as $role)
                                        <span class="badge bg-secondary">
                                            {{ $role->name }}
                                        </span>
                                    @empty
                                        <span class="text-muted">بدون دور</span>
                                    @endforelse
                                </td>

                                <td>
                                    <form action="{{ route('users.updateRole', $user) }}"
                                          method="POST"
                                          class="d-flex align-items-center gap-2 flex-wrap">

                                        @csrf
                                        @method('PUT')

                                        <select name="role_id" class="input user-role-select">
                                            <option value="">بدون دور</option>

                                            @foreach($roles as $role)
                                                <option value="{{ $role->id }}"
                                                    @selected($user->roles->contains('id', $role->id))>
                                                    {{ $role->name }}
                                                </option>
                                            @endforeach
                                        </select>

                                        <button type="submit" class="btn pri">
                                            <i class="bi bi-check2"></i>
                                            حفظ
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    لا يوجد مستخدمون حتى الآن
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $users->links() }}
            </div>

        </div>
    </div>

</div>

<style>
    .user-role-select {
        min-width: 160px;
        max-width: 220px;
    }

    .table td {
        vertical-align: middle;
    }

    .table th {
        white-space: nowrap;
    }

    .badge {
        padding: 7px 10px;
        font-weight: 500;
        border-radius: 6px;
    }
</style>
@endsection