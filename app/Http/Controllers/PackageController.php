<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Subscription;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $packages = Package::query()
            ->when($search, function ($query) use ($search) {

                $query->where(
                    'name',
                    'like',
                    "%{$search}%"
                );

            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view(
            'packages.index',
            compact(
                'packages',
                'search'
            )
        );
    }

    public function create()
    {
        return view('packages.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'price' => [
                'required',
                'numeric',
                'min:0',
            ],

            'notes' => [
                'nullable',
                'string',
            ],

            'sessions' => [
                'nullable',
                'array',
            ],

            'sessions.*.session_type_id' => [
                'required',
                'exists:session_types,id',
            ],

            'sessions.*.quantity' => [
                'required',
                'integer',
                'min:1',
            ],

        ]);

        $package = Package::create([
            'name' => $data['name'],
            'price' => $data['price'],
            'notes' => $data['notes'] ?? null,
        ]);

        $syncData = [];

        foreach ($request->sessions ?? [] as $session) {

            $syncData[$session['session_type_id']] = [

                'quantity' => $session['quantity']

            ];

        }

        $package->sessionTypes()->sync($syncData);

        return redirect()
            ->route('packages.index')
            ->with(
                'success',
                'تم إضافة الباقة بنجاح'
            );
    }

    public function show(Package $package)
    {
        $package->load('sessionTypes');

        return view(
            'packages.show',
            compact('package')
        );
    }

    public function edit(Package $package)
    {
        $package->load('sessionTypes');

        return view(
            'packages.edit',
            compact('package')
        );
    }

    public function update(
        Request $request,
        Package $package
    ) {

        $data = $request->validate([

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'price' => [
                'required',
                'numeric',
                'min:0',
            ],

            'notes' => [
                'nullable',
                'string',
            ],

            'sessions' => [
                'nullable',
                'array',
            ],

            'sessions.*.session_type_id' => [
                'required',
                'exists:session_types,id',
            ],

            'sessions.*.quantity' => [
                'required',
                'integer',
                'min:1',
            ],

        ]);

        $package->update([
            'name' => $data['name'],
            'price' => $data['price'],
            'notes' => $data['notes'] ?? null,
        ]);

        $syncData = [];

        foreach ($request->sessions ?? [] as $session) {

            $syncData[$session['session_type_id']] = [

                'quantity' => $session['quantity']

            ];

        }

        $package->sessionTypes()->sync($syncData);

        return redirect()
            ->route('packages.index')
            ->with(
                'success',
                'تم تعديل الباقة بنجاح'
            );
    }

    public function destroy(Package $package)
    {
        if (Subscription::where('package_id', $package->id)->exists()) {
            return redirect()
                ->route('packages.index')
                ->with('error', 'لا يمكن حذف الباقة لوجود اشتراكات محفوظة مرتبطة بها.');
        }

        $package->delete();

        return redirect()
            ->route('packages.index')
            ->with(
                'success',
                'تم حذف الباقة'
            );
    }
    public function search(Request $request)
    {
        return Package::query()

            ->when(
                $request->search,
                fn($q) =>
                    $q->where(
                        'name',
                        'like',
                        '%' . $request->search . '%'
                    )
            )

            ->limit(20)

            ->get([
                'id',
                'name',
                'price'
            ]);
    }
    public function details(Package $package)
    {
        $package->load('sessionTypes');

        return response()->json([
            'id' => $package->id,
            'name' => $package->name,
            'price' => $package->price,
            'sessions' => $package->sessionTypes->map(function ($session) {

                return [
                    'name' => $session->name,
                    'quantity' => $session->pivot->quantity,
                ];

            }),
        ]);
    }
}
