<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inventory;
use App\Models\Item;
use App\Models\Warehouse;

class InventoryController extends Controller
{
  
    public function index(Request $request)
    {
        // Total active items
        $totalItems = Item::where('status', 1)->count();

        // Total active warehouses
        $totalWarehouses = Warehouse::where('status', 1)->count();

        // Total inventory records
        $totalStockRecords = Inventory::count();

        // Low stock items
        $lowStockItems = Inventory::with(['item', 'warehouse'])
            ->where('quantity', '>', 0)
            ->whereHas('item', function ($query) {
                $query->whereColumn(
                    'inventories.quantity',
                    '<=',
                    'items.minimum_stock'
                );
           })
           ->get();

        // Out of stock items
        $outOfStockItems = Inventory::with(['item', 'warehouse'])
            ->where('quantity', '<=', 0)
            ->get();

        // Inventory search and filters
        $query = Inventory::with(['item.category', 'warehouse']);

        // Search by item code, name, category or warehouse
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->whereHas('item', function ($itemQuery) use ($search) {
                    $itemQuery->where('item_code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%");
                })

                ->orWhereHas('item.category', function ($categoryQuery) use ($search) {
                    $categoryQuery->where('name', 'like', "%{$search}%");
               })

                ->orWhereHas('warehouse', function ($warehouseQuery) use ($search) {
                    $warehouseQuery->where('name', 'like', "%{$search}%");
                });

            });
        }

            // Category filter
            if ($request->filled('category_id')) {
                $query->whereHas('item', function ($q) use ($request) {
                $q->where('category_id', $request->category_id);
            });
        }

        // Warehouse filter
         if ($request->filled('warehouse_id')) {
            $query->where('warehouse_id', $request->warehouse_id);
        }

        // Stock status filter
        if ($request->status === 'available') {

        $query->where('quantity', '>', 0)
            ->whereHas('item', function ($q) {
                $q->whereColumn(
                    'inventories.quantity',
                    '>',
                    'items.minimum_stock'
                );
            });

        } elseif ($request->status === 'low_stock') {

        $query->where('quantity', '>', 0)
            ->whereHas('item', function ($q) {
                $q->whereColumn(
                    'inventories.quantity',
                    '<=',
                    'items.minimum_stock'
                );
            });

        } elseif ($request->status === 'out_of_stock') {

            $query->where('quantity', '<=', 0);
        }

         // Final inventory records
          $inventories = $query->latest()
             ->paginate(10)
            ->withQueryString();

         // Filter dropdown data
         $categories = Item::with('category')
                    ->get()
                     ->pluck('category')
                  ->filter()
                   ->unique('id')
                    ->sortBy('name')
                   ->values();

          $warehouses = Warehouse::where('status', 1)
              ->orderBy('name')
             ->get();

            return view('inventory.index', compact(
            'totalItems',
            'totalWarehouses',
            'totalStockRecords',
            'lowStockItems',
            'outOfStockItems',
            'inventories',
            'categories',
            'warehouses'
        ));
    }
}