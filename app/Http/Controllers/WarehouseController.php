<?php

namespace App\Http\Controllers;

use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class WarehouseController extends Controller
{
    // Display all warehouses
    public function index()
    {
        $warehouses = Warehouse::oldest()->paginate(10);

        $totalWarehouses = Warehouse::count();
        $activeWarehouses = Warehouse::where('status', true)->count();
        $inactiveWarehouses = Warehouse::where('status', false)->count();

        return view('warehouses.index', compact(
            'warehouses',
            'totalWarehouses',
            'activeWarehouses',
            'inactiveWarehouses'
        ));
    }

    // Show create form
    public function create()
    {
        return view('warehouses.create');
    }

    // Save new warehouse
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:Central,Regional,Site Store',
            'address' => 'nullable|string',
            'contact_person' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'status' => 'required|boolean',
        ]);



        DB::transaction(function () use ($validated) {
            // Create warehouse with temporary unique code
            $warehouse = Warehouse::create([
                ...$validated,
                'warehouse_code' => 'TEMP-' . Str::uuid(),
            ]);
                
            // Generate final warehouse code unique code
            $warehouse->update([
                'warehouse_code' => 'WH-' . str_pad(
                    $warehouse->id,
                     4, 
                     '0',
                     STR_PAD_LEFT
                    ),
            ]);
        });

        return redirect()->route('warehouses.index')
            ->with('success', 'Warehouse created successfully.');
    }

    // Show warehouse details
    public function show(Warehouse $warehouse)
    {
        return view('warehouses.show', compact('warehouse'));
    }

    // Show edit form
    public function edit(Warehouse $warehouse)
    {
        return view('warehouses.edit', compact('warehouse'));
    }

    // Update warehouse
    public function update(Request $request, Warehouse $warehouse)
    {
        $validated = $request->validate([
            'warehouse_code' => 'required|string|max:255|unique:warehouses,warehouse_code,' . $warehouse->id,
            'name' => 'required|string|max:255',
            'type' => 'required|in:Central,Regional,Site Store',
            'address' => 'nullable|string',
            'contact_person' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'status' => 'required|boolean',
        ]);

        $warehouse->update($validated);

        return redirect()->route('warehouses.index')
            ->with('success', 'Warehouse updated successfully.');
    }

    // Delete warehouse
    public function destroy(Warehouse $warehouse)
    {
        $warehouse->delete();

        return redirect()->route('warehouses.index')
            ->with('success', 'Warehouse deleted successfully.');
    }
}
