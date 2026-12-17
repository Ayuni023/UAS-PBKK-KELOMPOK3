<?php

namespace App\Http\Controllers;

use App\Http\Requests\SupplyRequest;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\Supply;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SupplyController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $categoryId = $request->query('category_id');
        $statusFilter = $request->query('status');

        $query = Supply::with(['category', 'supplier'])
            ->withCount('stockTransactions')
            ->orderBy('code');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if (! empty($categoryId)) {
            $query->where('category_id', $categoryId);
        }

        $supplies = $query->get()->map(function (Supply $supply) {
            $stock = (float) $supply->current_stock;
            $min = (float) $supply->min_stock;

            if ($stock <= $min) {
                $status = 'critical';
            } elseif ($stock <= $min * 1.5) {
                $status = 'low';
            } else {
                $status = 'safe';
            }

            $supply->setAttribute('stock_status', $status);

            return $supply;
        });

        if (in_array($statusFilter, ['critical', 'low', 'safe'], true)) {
            $supplies = $supplies->where('stock_status', $statusFilter)->values();
        }

        $categories = Category::orderBy('name')->get();

        return view('supplies.index', compact('supplies', 'categories', 'search', 'categoryId', 'statusFilter'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();

        return view('supplies.create', compact('categories', 'suppliers'));
    }

    public function store(SupplyRequest $request): RedirectResponse
    {
        Supply::create($request->validated());

        return redirect()
            ->route('supplies.index')
            ->with('success', 'Bahan operasional baru berhasil ditambahkan.');
    }

    public function edit(Supply $supply): View
    {
        $categories = Category::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();

        return view('supplies.edit', compact('supply', 'categories', 'suppliers'));
    }

    public function update(SupplyRequest $request, Supply $supply): RedirectResponse
    {
        $supply->update($request->validated());

        return redirect()
            ->route('supplies.index')
            ->with('success', 'Data bahan operasional berhasil diperbarui.');
    }

    public function destroy(Supply $supply): RedirectResponse
    {
        if ($supply->stockTransactions()->exists()) {
            return redirect()
                ->route('supplies.index')
                ->with('error', "Bahan \"{$supply->name}\" tidak bisa dihapus karena sudah memiliki riwayat transaksi stok.");
        }

        $supply->delete();

        return redirect()
            ->route('supplies.index')
            ->with('success', 'Bahan operasional berhasil dihapus.');
    }
}