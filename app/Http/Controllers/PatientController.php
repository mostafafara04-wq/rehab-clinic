<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Appointment;
use App\Models\Subscription;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');

        $patients = Patient::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('patients.index', compact('patients', 'search'));
    }

    public function create()
    {
        return view('patients.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'gender' => ['nullable', 'in:male,female'],
            'date_of_birth' => ['nullable', 'date'],
            'address' => ['nullable', 'string'],
        ]);

        Patient::create($data);

        return redirect()
            ->route('patients.index')
            ->with('success', 'تم إضافة المريض بنجاح');
    }

    public function edit(Patient $patient)
    {
        return view('patients.edit', compact('patient'));
    }

    public function update(Request $request, Patient $patient)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'gender' => ['nullable', 'in:male,female'],
            'date_of_birth' => ['nullable', 'date'],
            'address' => ['nullable', 'string'],
        ]);

        $patient->update($data);

        return redirect()
            ->route('patients.index')
            ->with('success', 'تم تحديث بيانات المريض');
    }

    public function destroy(Patient $patient)
    {
        if (
            Subscription::where('patient_id', $patient->id)->exists()
            || Appointment::where('patient_id', $patient->id)->exists()
        ) {
            return redirect()
                ->route('patients.index')
                ->with('error', 'لا يمكن حذف المريض لوجود اشتراكات أو مواعيد محفوظة مرتبطة به.');
        }

        $patient->delete();

        return redirect()
            ->route('patients.index')
            ->with('success', 'تم حذف المريض');
    }
    public function search(Request $request)
    {
        $search = $request->get('search');

        $patients = Patient::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%")
                        ->orWhere('phone', 'LIKE', "%{$search}%");
                });
            })
            ->select('id', 'name', 'phone')
            ->limit(20)
            ->get();

        return response()->json(
            $patients->map(function ($patient) {
                return [
                    'id' => $patient->id,
                    'name' => $patient->name,
                    'phone' => $patient->phone,
                ];
            })
        );
    }
}
