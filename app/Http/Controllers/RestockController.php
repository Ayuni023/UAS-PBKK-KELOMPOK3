<?php

namespace App\Http\Controllers;

use App\Services\RestockAnalyticsService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RestockController extends Controller
{
    public function __construct(private RestockAnalyticsService $analytics)
    {
    }

    public function index(Request $request): View
    {
        $windowDays = (int) $request->query('days', 14);
        if (! in_array($windowDays, [7, 14, 30], true)) {
            $windowDays = 14;
        }

        $supplies = $this->analytics->analyzeAllSupplies($windowDays);
        $channelBreakdown = $this->analytics->getChannelBreakdown($windowDays);
        $supplierGroups = $this->analytics->getSupplierRestockGroups($supplies);

        $summary = [
            'critical' => $supplies->where('stock_status', 'critical')->count(),
            'low' => $supplies->where('stock_status', 'low')->count(),
            'safe' => $supplies->where('stock_status', 'safe')->count(),
            'suppliers_to_order' => $supplierGroups->count(),
        ];

        return view('restock.index', compact(
            'supplies',
            'channelBreakdown',
            'supplierGroups',
            'summary',
            'windowDays'
        ));
    }
}