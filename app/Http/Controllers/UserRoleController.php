<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class UserRoleController extends Controller
{
    // عرض المستخدمين
    public function index()
    {
        $users = User::with('roles')
            ->orderBy('name')
            ->paginate(15);

        $roles = Role::where('guard_name', 'web')
            ->orderBy('name')
            ->get();

        return view('users.index', compact('users', 'roles'));
    }

    // تحديث دور المستخدم
    public function updateRole(Request $request, User $user)
    {
        $request->validate([
            'role_id' => [
                'nullable',
                'integer',
                Rule::exists('roles', 'id')
                    ->where('guard_name', 'web'),
            ],
        ]);

        if ($request->filled('role_id')) {
            $role = Role::where('guard_name', 'web')
                ->findOrFail($request->role_id);

            // استبدال الدور الحالي بالدور الجديد
            $user->syncRoles([$role]);
        } else {
            // إزالة الدور الحالي
            $user->syncRoles([]);
        }

        return back()->with('success', 'تم تحديث دور المستخدم بنجاح');
    }
}