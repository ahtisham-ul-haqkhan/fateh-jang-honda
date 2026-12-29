<?php

namespace App\Http\Controllers;

use App\Models\BikeSale;
use App\Models\CustomerTransaction;
use App\Models\PosSale;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * Display the Daily Sales Report (Bikes on top, Spare Parts POS below).
     */
    public function daily(Request $request): View
    {
        $dateInput = (string) $request->query('date', now('Asia/Karachi')->toDateString());
        try {
            $selectedDate = Carbon::parse($dateInput, 'Asia/Karachi')->toDateString();
        } catch (\Throwable) {
            $selectedDate = now('Asia/Karachi')->toDateString();
        }

        $bikeSales = BikeSale::query()
            ->with(['customer', 'bikeModel'])
            ->whereDate('sale_date', $selectedDate)
            ->latest('id')
            ->get();

        $bikeCashCollected = (float) CustomerTransaction::query()
            ->where('type', 'credit')
            ->whereDate('transaction_date', $selectedDate)
            ->sum('amount');

        $posSales = PosSale::query()
            ->with(['items', 'customer', 'mechanic', 'creator'])
            ->whereDate('sold_at', $selectedDate)
            ->latest('id')
            ->get();

        $bikeTotalAmount = (float) $bikeSales->sum('sale_amount');
        $posTotalAmount = (float) $posSales->sum('grand_total');
        $posCashCollected = (float) $posSales->sum('cash_received');
        $posTotalTax = (float) $posSales->sum('tax_total');
        $posTotalDiscount = (float) $posSales->sum('discount');
        $posTotalLabor = (float) $posSales->sum('labor_fee');

        $summary = [
            'bike_units' => $bikeSales->count(),
            'bike_total' => $bikeTotalAmount,
            'bike_cash_collected' => $bikeCashCollected,
            'pos_count' => $posSales->count(),
            'pos_total' => $posTotalAmount,
            'pos_cash_collected' => $posCashCollected,
            'pos_tax' => $posTotalTax,
            'pos_discount' => $posTotalDiscount,
            'pos_labor' => $posTotalLabor,
            'combined_total' => $bikeTotalAmount + $posTotalAmount,
            'combined_cash' => $bikeCashCollected + $posCashCollected,
        ];

        return view('reports.daily', compact(
            'selectedDate',
            'bikeSales',
            'posSales',
            'summary'
        ));
    }
}
