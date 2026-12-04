<?php

namespace App\Http\Controllers;

use App\Models\SessionType;
use App\Models\Subscription;
use App\Models\Package;
use App\Models\AppointmentSession;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class SessionTypeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $sessionTypes = SessionType::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view(
            'session-types.index',
            compact('sessionTypes', 'search')
        );
    }

    public function create()
    {
        return view('session-types.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'category' => [
                'required',
                Rule::in([
                    'recovery',
                    'rehabilitation',
                    'physical_therapy',
                ]),
            ],

            'duration' => [
                'required',
                'integer',
                'min:1',
            ],

            'price' => [
                'required',
                'numeric',
                'min:0',
            ],

            'products' => [
                'nullable',
                'array',
            ],

            'products.*.product_id' => [
                'required',
                'exists:products,id',
            ],

            'products.*.quantity' => [
                'required',
                'numeric',
                'decimal:0,2',
                'min:0.01',
            ],
        ]);

        $sessionType = SessionType::create([
            'name' => $data['name'],
            'category' => $data['category'],
            'duration' => $data['duration'],
            'price' => $data['price'],
        ]);

        $syncData = [];

        foreach ($request->products ?? [] as $product) {
            $syncData[$product['product_id']] = [
                'quantity' => $product['quantity'],
            ];
        }

        $sessionType->products()->sync($syncData);

        return redirect()
            ->route('session-types.index')
            ->with('success', 'تم إضافة نوع الجلسة بنجاح');
    }

    public function edit(SessionType $sessionType)
    {
        return view(
            'session-types.edit',
            compact('sessionType')
        );
    }

    public function update(Request $request, SessionType $sessionType)
    {
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'category' => [
                'required',
                Rule::in([
                    'recovery',
                    'rehabilitation',
                    'physical_therapy',
                ]),
            ],

            'duration' => [
                'required',
                'integer',
                'min:1',
            ],

            'price' => [
                'required',
                'numeric',
                'min:0',
            ],

            'products' => [
                'nullable',
                'array',
            ],

            'products.*.product_id' => [
                'required',
                'exists:products,id',
            ],

            'products.*.quantity' => [
                'required',
                'numeric',
                'decimal:0,2',
                'min:0.01',
            ],
        ]);

        if (
            $sessionType->category !== $data['category']
            && $sessionType->appointmentSessions()
                ->where('status', 'completed')
                ->exists()
        ) {
            throw ValidationException::withMessages([
                'category' => 'لا يمكن تغيير تصنيف نوع جلسة له جلسات منفذة محفوظة.',
            ]);
        }

        $sessionType->update([
            'name' => $data['name'],
            'category' => $data['category'],
            'duration' => $data['duration'],
            'price' => $data['price'],
        ]);

        if ($request->exists('products')) {
            $syncData = [];

            foreach ($data['products'] ?? [] as $product) {
                $syncData[$product['product_id']] = [
                    'quantity' => $product['quantity'],
                ];
            }

            $sessionType->products()->sync($syncData);
        }

        return redirect()
            ->route('session-types.index')
            ->with('success', 'تم تحديث نوع الجلسة');
    }

    public function show(SessionType $sessionType)
    {
        return view(
            'session-types.show',
            compact('sessionType')
        );
    }

    public function destroy(SessionType $sessionType)
    {
        $hasSubscriptions = Subscription::whereHas(
            'sessionTypes',
            fn ($query) => $query->whereKey($sessionType->id)
        )->exists();

        $hasPackages = Package::whereHas(
            'sessionTypes',
            fn ($query) => $query->whereKey($sessionType->id)
        )->exists();

        $hasAppointmentSessions = AppointmentSession::where(
            'session_type_id',
            $sessionType->id
        )->exists();

        if ($hasSubscriptions || $hasPackages || $hasAppointmentSessions) {
            return redirect()
                ->route('session-types.index')
                ->with(
                    'error',
                    'لا يمكن حذف نوع الجلسة لارتباطه بباقات أو اشتراكات أو جلسات محفوظة.'
                );
        }

        $sessionType->delete();

        return redirect()
            ->route('session-types.index')
            ->with('success', 'تم حذف نوع الجلسة');
    }

    public function search(Request $request)
    {
        $search = $request->input(
            'search',
            $request->input('term')
        );

        return SessionType::query()
            ->when(
                $search,
                fn ($q) => $q->where(
                    'name',
                    'like',
                    '%' . $search . '%'
                )
            )
            ->limit(20)
            ->get([
                'id',
                'name',
            ]);
    }
}
