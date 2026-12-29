<?php

namespace App\Http\Controllers;

use App\Models\BikeModel;
use App\Models\Customer;
use App\Models\SparePart;
use App\Models\User;
use Illuminate\View\View;

class PosController extends Controller
{
    /**
     * Display the standalone POS screen with all active spare parts and mechanics.
     */
    public function index(): View
    {
        $parts = SparePart::query()
            ->with('bikeModel')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $bikeModels = BikeModel::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $mechanics = User::query()
            ->where('is_active', true)
            ->whereHas('role', fn ($q) => $q->where('slug', 'mechanic')->where('is_active', true))
            ->orderBy('name')
            ->get();

        $customers = Customer::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $categories = $parts->pluck('category')->filter()->unique()->sort()->values();

        return view('pos.index', compact('parts', 'bikeModels', 'mechanics', 'customers', 'categories'));
    }
}
