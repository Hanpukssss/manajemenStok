<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDailyRevenueRequest;
use App\Http\Requests\StoreIngredientRequest;
use App\Http\Requests\StoreStockMovementRequest;
use App\Models\DailyRevenue;
use App\Models\Ingredient;
use App\Models\StockMovement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function index(): View
    {
        return view('inventory.dashboard', $this->sharedViewData());
    }

    public function ingredients(): View
    {
        return view('inventory.ingredients', $this->sharedViewData());
    }

    public function movements(): View
    {
        return view('inventory.movements', $this->sharedViewData());
    }

    public function reports(): View
    {
        return view('inventory.reports', $this->sharedViewData());
    }

    public function input(): View
    {
        return view('inventory.input', $this->sharedViewData());
    }

    /**
     * @return array<string, mixed>
     */
    private function sharedViewData(): array
    {
        $today = today();

        $ingredients = Ingredient::query()
            ->orderBy('name')
            ->get();

        $todayRevenue = DailyRevenue::query()
            ->whereDate('revenue_date', $today)
            ->first();

        $todayIngredientCost = StockMovement::query()
            ->where('type', StockMovement::TYPE_OUT)
            ->whereDate('movement_date', $today)
            ->sum('total_cost');

        $recentMovements = StockMovement::query()
            ->with('ingredient')
            ->latest('movement_date')
            ->latest()
            ->limit(8)
            ->get();

        $allMovements = StockMovement::query()
            ->with('ingredient')
            ->latest('movement_date')
            ->latest()
            ->limit(30)
            ->get();

        $dailyReports = DailyRevenue::query()
            ->whereDate('revenue_date', '>=', $today->copy()->subDays(6))
            ->orderByDesc('revenue_date')
            ->get()
            ->map(function (DailyRevenue $dailyRevenue): array {
                $ingredientCost = StockMovement::query()
                    ->where('type', StockMovement::TYPE_OUT)
                    ->whereDate('movement_date', $dailyRevenue->revenue_date)
                    ->sum('total_cost');

                return [
                    'date' => $dailyRevenue->revenue_date,
                    'revenue' => $dailyRevenue->amount,
                    'ingredient_cost' => $ingredientCost,
                    'profit' => $dailyRevenue->amount - $ingredientCost,
                ];
            });

        return [
            'ingredients' => $ingredients,
            'lowStockIngredients' => $ingredients->filter->hasLowStock(),
            'recentMovements' => $recentMovements,
            'allMovements' => $allMovements,
            'dailyReports' => $dailyReports,
            'todayRevenue' => $todayRevenue,
            'todayIngredientCost' => $todayIngredientCost,
            'todayProfit' => ($todayRevenue?->amount ?? 0) - $todayIngredientCost,
        ];
    }

    public function storeIngredient(StoreIngredientRequest $request): RedirectResponse
    {
        Ingredient::query()->create($request->validated());

        return back()->with('status', 'Bahan baku berhasil ditambahkan.');
    }

    public function storeStockMovement(StoreStockMovementRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        return DB::transaction(function () use ($validated): RedirectResponse {
            $ingredient = Ingredient::query()
                ->lockForUpdate()
                ->findOrFail($validated['ingredient_id']);

            $quantity = (float) $validated['quantity'];
            $type = $validated['type'];
            $unitCost = (int) (($validated['unit_cost'] ?? null) ?: $ingredient->unit_cost);

            if ($type === StockMovement::TYPE_OUT && (float) $ingredient->current_stock < $quantity) {
                return back()
                    ->withInput()
                    ->withErrors(['quantity' => 'Stok bahan tidak cukup untuk jumlah pemakaian ini.']);
            }

            $ingredient->current_stock = $type === StockMovement::TYPE_IN
                ? (float) $ingredient->current_stock + $quantity
                : (float) $ingredient->current_stock - $quantity;

            if ($type === StockMovement::TYPE_IN && $unitCost > 0) {
                $ingredient->unit_cost = $unitCost;
            }

            $ingredient->save();

            StockMovement::query()->create([
                'ingredient_id' => $ingredient->id,
                'movement_date' => $validated['movement_date'],
                'type' => $type,
                'quantity' => $quantity,
                'unit_cost' => $unitCost,
                'total_cost' => (int) round($quantity * $unitCost),
                'note' => $validated['note'] ?? null,
            ]);

            return back()->with('status', 'Catatan stok berhasil disimpan.');
        });
    }

    public function storeDailyRevenue(StoreDailyRevenueRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        DailyRevenue::query()->updateOrCreate(
            ['revenue_date' => $validated['revenue_date']],
            [
                'amount' => $validated['amount'],
                'note' => $validated['note'] ?? null,
            ],
        );

        return back()->with('status', 'Pendapatan harian berhasil disimpan.');
    }
}
