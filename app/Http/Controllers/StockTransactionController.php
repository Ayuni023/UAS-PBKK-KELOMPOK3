<?php

namespace App\Http\Controllers;

use App\Http\Requests\StockTransactionRequest;
use App\Models\StockTransaction;
use App\Models\Supply;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StockTransactionController extends Controller
{
    public function index(Request $request): View
    {
        $typeFilter = $request->query('type');
        $supplyFilter = $request->query('supply_id');

        $supplies = Supply::with('supplier')
            ->orderBy('name')
            ->get();

        // Data ringkas untuk memperbarui kartu info bahan secara instan saat dipilih di dropdown
        $suppliesPayload = $supplies->mapWithKeys(function (Supply $supply) {
            $stock = (float) $supply->current_stock;
            $min = (float) $supply->min_stock;
            $usage = (float) ($supply->usage_per_cycle ?? 0);

            if ($stock <= $min) {
                $status = 'critical';
            } elseif ($stock <= $min * 1.5) {
                $status = 'low';
            } else {
                $status = 'safe';
            }

            return [
                $supply->id => [
                    'code' => $supply->code,
                    'name' => $supply->name,
                    'unit' => $supply->unit,
                    'current_stock' => $stock,
                    'min_stock' => $min,
                    'estimated_cycles' => $usage > 0 ? (int) floor($stock / $usage) : null,
                    'status' => $status,
                ],
            ];
        });

        $query = StockTransaction::with(['supply', 'user'])
            ->orderByDesc('transaction_date')
            ->orderByDesc('id');

        if (in_array($typeFilter, ['in', 'out'], true)) {
            $query->where('type', $typeFilter);
        }

        if (! empty($supplyFilter)) {
            $query->where('supply_id', $supplyFilter);
        }

        $transactions = $query->paginate(15)->withQueryString();

        return view('transactions.index', compact(
            'supplies',
            'suppliesPayload',
            'transactions',
            'typeFilter',
            'supplyFilter'
        ));
    }

    public function store(StockTransactionRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $result = DB::transaction(function () use ($data, $request) {
            $supply = Supply::lockForUpdate()->findOrFail($data['supply_id']);
            $qty = round((float) $data['quantity'], 2);
            $before = round((float) $supply->current_stock, 2);

            if ($data['type'] === 'out' && $qty > $before) {
                throw ValidationException::withMessages([
                    'quantity' => "Stok {$supply->name} tidak mencukupi. Stok tersedia: " . number_format($before, 2) . " {$supply->unit}.",
                ]);
            }

            $after = $data['type'] === 'in'
                ? round($before + $qty, 2)
                : round($before - $qty, 2);

            StockTransaction::create([
                'supply_id' => $supply->id,
                'user_id' => $request->user()->id,
                'type' => $data['type'],
                'service_channel' => $data['type'] === 'out' ? $data['service_channel'] : null,
                'quantity' => $qty,
                'stock_before' => $before,
                'stock_after' => $after,
                'transaction_date' => now(),
                'notes' => $data['notes'] ?? null,
            ]);

            $supply->update([
                'current_stock' => $after,
            ]);

            return [
                'supply' => $supply,
                'after' => $after,
            ];
        });

        $supply = $result['supply'];
        $after = $result['after'];
        $label = $data['type'] === 'in' ? 'barang masuk' : 'barang keluar';
        $formattedAfter = number_format($after, 2);

        $message = "Transaksi {$label} untuk {$supply->name} berhasil dicatat. Saldo terbaru: {$formattedAfter} {$supply->unit}.";

        if ($data['type'] === 'out' && $after <= (float) $supply->min_stock) {
            $message .= ' Perhatian: stok sekarang berstatus Kritis.';
        }

        return redirect()
            ->route('transactions.index')
            ->with('success', $message);
    }
}