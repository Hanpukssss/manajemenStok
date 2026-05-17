<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class MarketingController extends Controller
{
    public function home(): View
    {
        $stockSnapshot = $this->stockSnapshotItems();

        return view('marketing.home', [
            'stockSnapshot' => $stockSnapshot,
            'stockSummary' => $this->stockSummary($stockSnapshot),
        ]);
    }

    public function stockSnapshot(): JsonResponse
    {
        $stockSnapshot = $this->stockSnapshotItems();

        return response()->json([
            'items' => $stockSnapshot->values(),
            'summary' => $this->stockSummary($stockSnapshot),
            'updated_at' => now()->format('H:i:s'),
        ]);
    }

    /**
     * @return Collection<int, array{id: int, name: string, unit: string, current_stock: float, minimum_stock: float, unit_cost: int, stock_value: int, is_low_stock: bool, status: string, updated_at: string|null}>
     */
    private function stockSnapshotItems(): Collection
    {
        return Ingredient::query()
            ->select(['id', 'name', 'unit', 'current_stock', 'minimum_stock', 'unit_cost', 'updated_at'])
            ->orderBy('current_stock')
            ->orderBy('name')
            ->get()
            ->map(fn (Ingredient $ingredient): array => [
                'id' => $ingredient->id,
                'name' => $ingredient->name,
                'unit' => $ingredient->unit,
                'current_stock' => (float) $ingredient->current_stock,
                'minimum_stock' => (float) $ingredient->minimum_stock,
                'unit_cost' => $ingredient->unit_cost,
                'stock_value' => (int) round((float) $ingredient->current_stock * $ingredient->unit_cost),
                'is_low_stock' => $ingredient->hasLowStock(),
                'status' => $ingredient->hasLowStock() ? 'Stok menipis' : 'Stok aman',
                'updated_at' => $ingredient->updated_at?->diffForHumans(),
            ]);
    }

    /**
     * @param  Collection<int, array{id: int, name: string, unit: string, current_stock: float, minimum_stock: float, unit_cost: int, stock_value: int, is_low_stock: bool, status: string, updated_at: string|null}>  $stockSnapshot
     * @return array{total_items: int, low_stock_items: int, inventory_value: int}
     */
    private function stockSummary(Collection $stockSnapshot): array
    {
        return [
            'total_items' => $stockSnapshot->count(),
            'low_stock_items' => $stockSnapshot->where('is_low_stock', true)->count(),
            'inventory_value' => $stockSnapshot->sum('stock_value'),
        ];
    }
}
