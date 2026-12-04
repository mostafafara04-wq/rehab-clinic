<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Subscription;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $stats = [];

        // عدد مواعيد اليوم
        if ($user->can('appointments.view')) {
            $stats['todayAppointments'] = Appointment::whereDate(
                'appointment_date',
                today()
            )->count();
        }

        // إجمالي المرضى
        if ($user->can('patients.view')) {
            $stats['patientsCount'] = Patient::count();
        }

        // الاشتراكات
        if ($user->can('subscriptions.view')) {
            $stats['subscriptionsCount'] = Subscription::count();
        }

        // المنتجات الناقصة
        if ($user->can('products.shortages.view')) {
            $stats['shortagesCount'] = Product::where('quantity', '<', 3)->count();

            $stats['shortages'] = Product::where('quantity', '<', 3)
                ->orderBy('quantity')
                ->limit(5)
                ->get();
        }

        // مواعيد اليوم
        if ($user->can('appointments.view')) {
            $stats['todayAppointmentsList'] = Appointment::whereDate(
                'appointment_date',
                today()
            )
                ->orderBy('start_time')
                ->limit(8)
                ->get();
        }

        return view('dashboard', compact('stats'));
    }
}