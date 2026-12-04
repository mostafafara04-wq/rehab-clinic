<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    // صفحة إدارة الأدوار والصلاحيات
    public function index(Request $request)
    {
        $roles = Role::where('guard_name', 'web')
            ->withCount('users')
            ->orderBy('name')
            ->get();

        $roleSelected = null;
        $permissions = collect();

        if ($request->filled('role_id')) {
            $roleSelected = Role::where('guard_name', 'web')
                ->findOrFail($request->role_id);

            $permissions = Permission::where('guard_name', 'web')
                ->orderBy('name')
                ->get()
                ->groupBy(function ($permission) {
                    return Str::before($permission->name, '.');
                });
        }

        return view('roles.index', compact(
            'roles',
            'roleSelected',
            'permissions'
        ));
    }

    // إضافة دور جديد
    public function store(Request $request)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('roles', 'name')
                    ->where('guard_name', 'web'),
            ],
        ]);

        $role = Role::create([
            'name' => $request->name,
            'guard_name' => 'web',
        ]);

        return redirect()
            ->route('roles.index', ['role_id' => $role->id])
            ->with('success', 'تم إنشاء الدور بنجاح');
    }

    // حفظ صلاحيات الدور
    public function updatePermissions(Request $request, Role $role)
    {
        $request->validate([
            'permissions' => ['nullable', 'array'],
            'permissions.*' => [
                'string',
                Rule::exists('permissions', 'name')
                    ->where('guard_name', 'web'),
            ],
        ]);

        $role->syncPermissions($request->input('permissions', []));

        return redirect()
            ->route('roles.index', ['role_id' => $role->id])
            ->with('success', 'تم تحديث صلاحيات الدور بنجاح');
    }

    // حذف دور
    public function destroy(Role $role)
    {
        if ($role->users()->exists()) {
            return back()->with('error', 'لا يمكن حذف دور مرتبط بمستخدمين');
        }

        $role->delete();

        return redirect()
            ->route('roles.index')
            ->with('success', 'تم حذف الدور بنجاح');
    }
}