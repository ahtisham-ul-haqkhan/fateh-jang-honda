<?php

namespace App\Http\Controllers;

use App\Models\BikeSale;
use App\Models\CustomerTransaction;
use App\Models\SparePart;
use App\Services\CustomerLedgerService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected CustomerLedgerService $ledgerService
    ) {}

    /**
     * Display the showroom dashboard.
     */
    public function index(): View|RedirectResponse
    {
        $user = Auth::user();
        if ($user && ! $user->hasPermission('dashboard.view')) {
            $fallbackRoute = match (true) {
                $user->hasPermission('pos.view') => 'pos.index',
                $user->hasPermission('pos.sales') => 'pos.sales',
                $user->hasPermission('reports.daily') => 'reports.daily',
                $user->hasPermission('bike-sales.view') => 'bike-sales.index',
                $user->hasPermission('customer-ledger.view') => 'customer-ledger.index',
                $user->hasPermission('inventory.view') => 'inventory.index',
                $user->hasPermission('spare-parts.view') => 'spare-parts.index',
                $user->hasPermission('customers.view') => 'customers.index',
                $user->hasPermission('bike-models.view') => 'bike-models.index',
                $user->hasPermission('users.view') => 'users.index',
                $user->hasPermission('roles.view') => 'roles.index',
                default => null,
            };

            if ($fallbackRoute) {
                return redirect()->route($fallbackRoute);
            }

            abort(403);
        }
        $endMonth = Carbon::now()->endOfMonth();
        $startMonth = Carbon::now()->startOfMonth()->subMonths(5);

        $months = collect();
        for ($i = 0; $i < 6; $i++) {
            $months->push($startMonth->copy()->addMonths($i));
        }

        $salesByMonth = BikeSale::query()
            ->whereBetween('sale_date', [$startMonth->toDateString(), $endMonth->toDateString()])
            ->get(['sale_date', 'sale_amount'])
            ->groupBy(fn (BikeSale $sale) => $sale->sale_date->format('Y-m'))
            ->map(fn ($group) => (float) $group->sum('sale_amount'));

        $cashByMonth = CustomerTransaction::query()
            ->where('type', 'credit')
            ->whereBetween('transaction_date', [$startMonth->toDateString(), $endMonth->toDateString()])
            ->get(['transaction_date', 'amount'])
            ->groupBy(fn (CustomerTransaction $tx) => $tx->transaction_date->format('Y-m'))
            ->map(fn ($group) => (float) $group->sum('amount'));

        $bikeSalesChartLabels = $months->map(fn (Carbon $m) => $m->format('M Y'))->values()->all();
        $bikeSalesChartBilled = $months->map(fn (Carbon $m) => round($salesByMonth->get($m->format('Y-m'), 0.0), 2))->values()->all();
        $bikeSalesChartCollected = $months->map(fn (Carbon $m) => round($cashByMonth->get($m->format('Y-m'), 0.0), 2))->values()->all();

        $lowStockParts = SparePart::query()
            ->with('bikeModel')
            ->where('is_active', true)
            ->where('stock_qty', '<=', 5)
            ->orderBy('stock_qty')
            ->orderBy('name')
            ->limit(6)
            ->get();

        $recentBikeSales = BikeSale::query()
            ->with(['customer', 'bikeModel'])
            ->latest('sale_date')
            ->latest('id')
            ->limit(5)
            ->get();

        $customerKhataBalances = $this->ledgerService
            ->getCustomersWithBalances()
            ->filter(fn ($customer) => abs((float) $customer->net_balance) > 0)
            ->sortBy('net_balance')
            ->take(6)
            ->values();

        return view('welcome', compact(
            'bikeSalesChartLabels',
            'bikeSalesChartBilled',
            'bikeSalesChartCollected',
            'lowStockParts',
            'recentBikeSales',
            'customerKhataBalances'
        ));
    }
}
