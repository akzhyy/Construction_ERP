<?php

namespace App\Http\Controllers;

use App\Models\StockTransfer;
use App\Models\Inventory;
use App\Models\Item;
use App\Models\Warehouse;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockTransferController extends Controller
{
    // Display transfer form
    public function create()
    {
        $items = Item::where('status', 1)
            ->orderBy('name')
            ->get();

        $warehouses = Warehouse::where('status', 1)
            ->orderBy('name')
            ->get();

        return view('stock-transfers.create', compact(
            'items',
            'warehouses'
        ));
    }

    // Save stock transfer
    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_id' => 'required|exists:items,id',
            'from_warehouse_id' => 'required|exists:warehouses,id|different:to_warehouse_id',
            'to_warehouse_id' => 'required|exists:warehouses,id',
            'quantity' => 'required|numeric|min:0.01',
            'transfer_date' => 'required|date',
            'notes' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use ($validated) {

            // Lock source inventory
            $sourceInventory = Inventory::where(
                'item_id',
                $validated['item_id']
            )
                ->where('warehouse_id', $validated['from_warehouse_id'])
                ->lockForUpdate()
                ->first();

            // Check available stock
            if (
                !$sourceInventory ||
                $sourceInventory->quantity < $validated['quantity']
            ) {
                throw ValidationException::withMessages([
                    'quantity' => 'Insufficient stock in the selected source warehouse.',
                ]);
            }

            // Find or create destination inventory
            $destinationInventory = Inventory::firstOrCreate(
                [
                    'item_id' => $validated['item_id'],
                    'warehouse_id' => $validated['to_warehouse_id'],
                ],
                [
                    'quantity' => 0,
                ]
            );

            // Reduce source stock
            $sourceInventory->decrement(
                'quantity',
                $validated['quantity']
            );

            // Increase destination stock
            $destinationInventory->increment(
                'quantity',
                $validated['quantity']
            );

            // Generate transfer number
            $transferNumber = 'TRF-' . now()->format('YmdHis')
                . '-' . random_int(100, 999);

            // Save transfer record
            StockTransfer::create([
                'transfer_number' => $transferNumber,
                'item_id' => $validated['item_id'],
                'from_warehouse_id' => $validated['from_warehouse_id'],
                'to_warehouse_id' => $validated['to_warehouse_id'],
                'quantity' => $validated['quantity'],
                'transfer_date' => $validated['transfer_date'],
                'notes' => $validated['notes'] ?? null,
            ]);

            // Record Transfer Out
            StockMovement::create([
                'item_id' => $validated['item_id'],
                'warehouse_id' => $validated['from_warehouse_id'],
                'type' => 'Transfer Out',
                'quantity' => $validated['quantity'],
                'reference_number' => $transferNumber,
                'movement_date' => $validated['transfer_date'],
                'notes' => $validated['notes'] ?? null,
            ]);

            // Record Transfer In
            StockMovement::create([
                'item_id' => $validated['item_id'],
                'warehouse_id' => $validated['to_warehouse_id'],
                'type' => 'Transfer In',
                'quantity' => $validated['quantity'],
                'reference_number' => $transferNumber,
                'movement_date' => $validated['transfer_date'],
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        return redirect()
            ->route('stock-transfers.create')
            ->with('success', 'Stock transferred successfully!');
    }
}
