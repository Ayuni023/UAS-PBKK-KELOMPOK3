<?php

namespace App\Http\Controllers;

use App\Models\StockTransaction;
use App\Services\RestockAnalyticsService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private RestockAnalyticsService $analytics)
    {
    }

    public function index(): View
    {
        $supplies = $this->analytics->analyzeAllSupplies(14);

        $summary = [
            'total' => $supplies->count(),
            'critical' => $supplies->where('stock_status', 'critical')->count(),
            'low' => $supplies->where('stock_status', 'low')->count(),
            'safe' => $supplies->where('stock_status', 'safe')->count(),
        ];

        $recentTransactions = StockTransaction::with(['supply', 'user'])
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->take(5)
            ->get();

        return view('dashboard', compact('supplies', 'summary', 'recentTransactions'));
    }
}