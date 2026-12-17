<?php

namespace App\Services;

use App\Models\StockTransaction;
use App\Models\Supply;
use Illuminate\Support\Collection;

class RestockAnalyticsService
{
    public function analyzeAllSupplies(int $windowDays = 14, int $coverageDays = 7): Collection
    {
        $windowDays = max(1, $windowDays);
        $since = now()->subDays($windowDays);

        $supplies = Supply::with(['category', 'supplier'])
            ->orderBy('name')
            ->get();

        $outTransactions = StockTransaction::where('type', 'out')
            ->where('transaction_date', '>=', $since)
            ->get()
            ->groupBy('supply_id');

        return $supplies->map(function (Supply $supply) use ($outTransactions, $windowDays, $coverageDays) {
            $stock = (float) $supply->current_stock;
            $min = (float) $supply->min_stock;
            $leadTime = (int) $supply->supplier->lead_time_days;
            $usagePerCycle = (float) ($supply->usage_per_cycle ?? 0);

            /** @var Collection $itemTrx */
            $itemTrx = $outTransactions->get($supply->id, collect());
            $totalOut = (float) $itemTrx->sum('quantity');
            $avgDailyUsage = $totalOut > 0 ? round($totalOut / $windowDays, 2) : 0.0;
            $daysOfSupply = $avgDailyUsage > 0 ? round($stock / $avgDailyUsage, 1) : null;

            $belowMin = $stock <= $min;
            $belowLeadTime = $daysOfSupply !== null && $daysOfSupply <= $leadTime;
            $nearMin = $stock <= ($min * 1.5);
            $nearLeadTime = $daysOfSupply !== null && $daysOfSupply <= ($leadTime + 2);

            if ($belowMin || $belowLeadTime) {
                $status = 'critical';
                if ($belowMin && $belowLeadTime) {
                    $reason = 'Stok <= minimum & DoS <= lead time';
                } elseif ($belowLeadTime) {
                    $reason = 'Estimasi habis <= lead time pemasok';
                } else {
                    $reason = 'Stok <= batas minimum';
                }
            } elseif ($nearMin || $nearLeadTime) {
                $status = 'low';
                $reason = $nearLeadTime
                    ? 'Estimasi habis mendekati lead time'
                    : 'Stok mendekati batas minimum';
            } else {
                $status = 'safe';
                $reason = 'Stok aman untuk operasional';
            }

            $estimatedCycles = $usagePerCycle > 0
                ? (int) floor($stock / $usagePerCycle)
                : null;

            // Rekomendasi jumlah beli: cukup untuk menutup lead time + cadangan operasional
            if (in_array($status, ['critical', 'low'], true)) {
                $targetStock = $avgDailyUsage > 0
                    ? max($min * 1.5, $avgDailyUsage * ($leadTime + $coverageDays))
                    : max($min * 2, $min + 1);

                $recommendedQty = (int) max(1, ceil($targetStock - $stock));
            } else {
                $recommendedQty = 0;
            }

            // Jalur layanan dominan untuk bahan ini (per satuan bahan yang sama)
            $channelTotals = [
                'self_service' => (float) $itemTrx->where('service_channel', 'self_service')->sum('quantity'),
                'drop_off' => (float) $itemTrx->where('service_channel', 'drop_off')->sum('quantity'),
                'general' => (float) $itemTrx->where('service_channel', 'general')->sum('quantity'),
            ];

            $dominantChannel = null;
            if ($totalOut > 0) {
                arsort($channelTotals);
                $topKey = array_key_first($channelTotals);
                $topPct = (int) round(($channelTotals[$topKey] / $totalOut) * 100);
                $dominantChannel = [
                    'key' => $topKey,
                    'label' => match ($topKey) {
                        'self_service' => 'Self-Service',
                        'drop_off' => 'Drop-Off',
                        default => 'Umum',
                    },
                    'percent' => $topPct,
                ];
            }

            $supply->setAttribute('stock_status', $status);
            $supply->setAttribute('status_reason', $reason);
            $supply->setAttribute('total_out_window', round($totalOut, 2));
            $supply->setAttribute('avg_daily_usage', $avgDailyUsage);
            $supply->setAttribute('days_of_supply', $daysOfSupply);
            $supply->setAttribute('estimated_cycles', $estimatedCycles);
            $supply->setAttribute('recommended_qty', $recommendedQty);
            $supply->setAttribute('dominant_channel', $dominantChannel);

            return $supply;
        })->sortBy(function (Supply $supply) {
            $priority = match ($supply->getAttribute('stock_status')) {
                'critical' => 1,
                'low' => 2,
                default => 3,
            };

            $dos = $supply->getAttribute('days_of_supply') ?? 9999;

            return [$priority, $dos];
        })->values();
    }

    public function getChannelBreakdown(int $windowDays = 14): array
    {
        $since = now()->subDays(max(1, $windowDays));

        $counts = StockTransaction::where('type', 'out')
            ->where('transaction_date', '>=', $since)
            ->selectRaw('service_channel, COUNT(*) as total')
            ->groupBy('service_channel')
            ->pluck('total', 'service_channel');

        $selfService = (int) ($counts['self_service'] ?? 0);
        $dropOff = (int) ($counts['drop_off'] ?? 0);
        $general = (int) ($counts['general'] ?? 0);
        $total = $selfService + $dropOff + $general;

        return [
            'total_transactions' => $total,
            'self_service' => [
                'count' => $selfService,
                'percent' => $total > 0 ? round(($selfService / $total) * 100, 1) : 0,
            ],
            'drop_off' => [
                'count' => $dropOff,
                'percent' => $total > 0 ? round(($dropOff / $total) * 100, 1) : 0,
            ],
            'general' => [
                'count' => $general,
                'percent' => $total > 0 ? round(($general / $total) * 100, 1) : 0,
            ],
        ];
    }

    public function getSupplierRestockGroups(Collection $analyzedSupplies): Collection
    {
        $prioritySupplies = $analyzedSupplies
            ->filter(fn (Supply $supply) => in_array($supply->getAttribute('stock_status'), ['critical', 'low'], true));

        return $prioritySupplies
            ->groupBy('supplier_id')
            ->map(function (Collection $items) {
                $supplier = $items->first()->supplier;
                $criticalCount = $items->where('stock_status', 'critical')->count();

                $lines = [
                    "Halo {$supplier->name},",
                    'Kami dari UMKM Andilyat Coin Laundry ingin memesan bahan operasional berikut:',
                ];

                foreach ($items->values() as $index => $item) {
                    $num = $index + 1;
                    $qty = $item->getAttribute('recommended_qty');
                    $current = number_format((float) $item->current_stock, 2);
                    $lines[] = "{$num}. {$item->name} ({$item->code}): {$qty} {$item->unit} (sisa stok: {$current} {$item->unit})";
                }

                $lines[] = 'Mohon konfirmasi ketersediaan dan estimasi jadwal pengirimannya. Terima kasih.';

                return [
                    'supplier' => $supplier,
                    'items' => $items->values(),
                    'critical_count' => $criticalCount,
                    'order_draft' => implode("\n", $lines),
                ];
            })
            ->sortByDesc('critical_count')
            ->values();
    }
}