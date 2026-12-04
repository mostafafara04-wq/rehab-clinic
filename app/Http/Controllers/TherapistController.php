<?php

namespace App\Http\Controllers;

use App\Models\Therapist;
use Illuminate\Http\Request;

class TherapistController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $therapists = Therapist::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('speciality', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('therapists.index', compact(
            'therapists',
            'search'
        ));
    }

    public function create()
    {
        return view('therapists.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'speciality' => ['nullable', 'string', 'max:255'],

            'commission_percentage' => [
                'required',
                'numeric',
                'min:0',
                'max:100',
            ],

            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        Therapist::create($data);

        return redirect()
            ->route('therapists.index')
            ->with('success', 'تم إضافة الأخصائي بنجاح');
    }

    public function edit(Therapist $therapist)
    {
        return view('therapists.edit', compact('therapist'));
    }

    public function update(Request $request, Therapist $therapist)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'speciality' => ['nullable', 'string', 'max:255'],

            'commission_percentage' => [
                'required',
                'numeric',
                'min:0',
                'max:100',
            ],

            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        $therapist->update($data);

        return redirect()
            ->route('therapists.index')
            ->with('success', 'تم تعديل بيانات الأخصائي');
    }

    public function destroy(Therapist $therapist)
    {
        $therapist->delete();

        return redirect()
            ->route('therapists.index')
            ->with('success', 'تم حذف الأخصائي');
    }
}
