<?php

namespace App\Providers;

use App\Models\Product;
use App\Models\SubscriptionInstallment;
use App\Models\Payment;
use App\Models\SubscriptionRefund;
use App\Models\Expense;
use App\Models\TherapistCommissionPayout;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        View::composer('*', function ($view) {

            $notifications = collect();

            if (Auth::check() && Auth::user()->can('notifications.delete')) {
                $user = Auth::user();

                // Aggregate notification data without loading every matching row.
                $shortages = Product::where('quantity', '<', 3)
                    ->selectRaw('COUNT(*) as item_count, COALESCE(SUM(id), 0) as id_sum, COALESCE(SUM(quantity), 0) as quantity_sum')
                    ->first();

                if ($shortages->item_count > 0) {
                    $key = hash('sha256', implode(':', [
                        'shortages',
                        $shortages->item_count,
                        $shortages->id_sum,
                        $shortages->quantity_sum,
                    ]));

                    $notifications->push([
                        'key' => $key,
                        'title' => 'نواقص المخزون',
                        'message' => 'يوجد ' . $shortages->item_count . ' منتج كميته أقل من 3',
                        'level' => 'warning',
                        'url' => Route::has('products.shortages')
                            ? route('products.shortages')
                            : '#',
                    ]);
                }

                $dueInstallments = SubscriptionInstallment::query()
                    ->whereDate('due_date', '<=', today())
                    ->whereDoesntHave('payment')
                    ->selectRaw('COUNT(*) as item_count, COALESCE(SUM(id), 0) as id_sum, MIN(due_date) as first_due_date, MAX(due_date) as last_due_date')
                    ->first();

                if ($dueInstallments->item_count > 0) {
                    $key = hash('sha256', implode(':', [
                        'installments',
                        $dueInstallments->item_count,
                        $dueInstallments->id_sum,
                        $dueInstallments->first_due_date,
                        $dueInstallments->last_due_date,
                    ]));

                    $notifications->push([
                        'key' => $key,
                        'title' => 'أقساط مستحقة',
                        'message' => 'يوجد ' . $dueInstallments->item_count . ' قسط مستحق أو متأخر لم يتم دفعه',
                        'level' => 'danger',
                        'url' => Route::has('subscriptions.index')
                            ? route('subscriptions.index')
                            : '#',
                    ]);
                }

                $totalPayments = Payment::sum('amount');
                $totalRefunds = SubscriptionRefund::sum('amount');
                $totalExpenses = Expense::sum('amount');
                $totalCommissionPayouts = TherapistCommissionPayout::sum('amount');

                $cashboxBalance = $totalPayments - $totalRefunds - $totalExpenses - $totalCommissionPayouts;

                if ($cashboxBalance <= 0) {
                    $balanceInCents = (int) round($cashboxBalance * 100);
                    $key = hash('sha256', 'cashbox:' . $balanceInCents);

                    $notifications->push([
                        'key' => $key,
                        'title' => 'تنبيه الخزنة',
                        'message' => $cashboxBalance == 0
                            ? 'رصيد الخزنة وصل إلى صفر'
                            : 'رصيد الخزنة بالسالب: ' . number_format($cashboxBalance, 2),
                        'level' => 'danger',
                        'url' => Route::has('cashbox.index')
                            ? route('cashbox.index')
                            : '#',
                    ]);
                }

                $dismissed = $user->dismissed_notifications ?? [];

                if (is_string($dismissed)) {
                    $dismissed = json_decode($dismissed, true) ?? [];
                }

                $notifications = $notifications
                    ->reject(fn ($notification) => in_array($notification['key'], $dismissed, true))
                    ->values();
            }

            $view->with('notifications', $notifications);
        });
    }
}
