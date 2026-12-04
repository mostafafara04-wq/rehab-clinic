<?php

namespace App\Http\Controllers;

use App\Models\Call;
use Illuminate\Http\Request;

class CallController extends Controller
{
    public function index(Request $request)
    {
        $calls = Call::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('injury', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('calls.index', compact('calls'));
    }

    public function create()
    {
        return view('calls.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'injury' => ['nullable', 'string'],
            'summary' => ['nullable', 'string'],
        ]);

        Call::create($validated);

        return redirect()
            ->route('calls.index')
            ->with('success', 'تم تسجيل المكالمة بنجاح.');
    }

    public function edit(Call $call)
    {
        return view('calls.edit', compact('call'));
    }

    public function update(Request $request, Call $call)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'injury' => ['nullable', 'string'],
            'summary' => ['nullable', 'string'],
        ]);

        $call->update($validated);

        return redirect()
            ->route('calls.index')
            ->with('success', 'تم تعديل بيانات المكالمة بنجاح.');
    }

    public function destroy(Call $call)
    {
        $call->delete();

        return redirect()
            ->route('calls.index')
            ->with('success', 'تم حذف المكالمة بنجاح.');
    }
}