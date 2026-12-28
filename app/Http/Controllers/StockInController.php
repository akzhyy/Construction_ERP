<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Warehouse;
use App\Models\Inventory;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockInController extends Controller
{
    // Display Stock In form
    public function create()
    {
        $items = Item::where('status', 1)
            ->orderBy('name')
            ->get();

        $warehouses = Warehouse::where('status', 1)
            ->orderBy('name')
            ->get();

        return view('stock-in.create', compact(
            'items',
            'warehouses'
        ));
    }

    // Save Stock In transaction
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

            // Find or create inventory record
            $inventory = Inventory::firstOrCreate(
                [
                    'item_id' => $validated['item_id'],
                    'warehouse_id' => $validated['warehouse_id'],
                ],
                [
                    'quantity' => 0,
                ]
            );

            // Increase current stock
            $inventory->increment('quantity', $validated['quantity']);

            // Record stock movement history
            StockMovement::create([
                'item_id' => $validated['item_id'],
                'warehouse_id' => $validated['warehouse_id'],
                'type' => 'Stock In',
                'quantity' => $validated['quantity'],
                'reference_number' => $validated['reference_number'],
                'movement_date' => $validated['movement_date'],
                'notes' => $validated['notes'],
            ]);
        });

        return redirect()
            ->route('stock-in.create')
            ->with('success', 'Stock received successfully!');
    }
}