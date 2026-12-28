<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Item;
use App\Models\Warehouse;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockOutController extends Controller
{
    // Display Stock Out form
    public function create()
    {
        $items = Item::where('status', 1)
            ->orderBy('name')
            ->get();

        $warehouses = Warehouse::where('status', 1)
            ->orderBy('name')
            ->get();

        return view('stock-out.create', compact(
            'warehouses'
        ));
    }
    // Get available items for selected warehouse
    public function availableItems($warehouseId)
    {
       $items = Inventory::with('item')
        ->where('warehouse_id', $warehouseId)
        ->where('quantity', '>', 0)
        ->get()
        ->filter(fn ($inventory) => $inventory->item && $inventory->item->status)
        ->map(function ($inventory) {
            return [
                'id' => $inventory->item->id,
                'item_code' => $inventory->item->item_code,
                'name' => $inventory->item->name,
                'quantity' => $inventory->quantity,
                'unit' => $inventory->item->unit,
            ];
        })->values();

      return response()->json($items);
    }

    // Save Stock Out transaction
    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_id' => 'required|exists:items,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'quantity' => 'required|numeric|min:0.01',
            'reference_number' => 'nullable|string|max:100',
            'movement_date' => 'required|date',
            'notes' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use ($validated) {

            // Find the existing inventory record
            $inventory = Inventory::where('item_id', $validated['item_id'])
                ->where('warehouse_id', $validated['warehouse_id'])
                ->lockForUpdate()
                ->first();

            // Check available stock
            if (!$inventory || $inventory->quantity < $validated['quantity']) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'quantity' => 'Insufficient stock. Available quantity: '
                        . ($inventory->quantity ?? 0),
                ]);
            }

            // Reduce current stock
            $inventory->decrement('quantity', $validated['quantity']);

            // Record stock movement history
            StockMovement::create([
                'item_id' => $validated['item_id'],
                'warehouse_id' => $validated['warehouse_id'],
                'type' => 'Stock Out',
                'quantity' => $validated['quantity'],
                'reference_number' => $validated['reference_number'],
                'movement_date' => $validated['movement_date'],
                'notes' => $validated['notes'],
            ]);
        });

        return redirect()
            ->route('stock-out.create')
            ->with('success', 'Materials issued successfully!');
    }
}