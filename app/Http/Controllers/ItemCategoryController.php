<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\ItemCategory;
use Illuminate\Support\Facades\DB;


class ItemCategoryController extends Controller
{
            
public function index(Request $request)
{
    $query = ItemCategory::withCount('items');

    if ($request->filled('search')) {
        $query->where ('name', 'like', '%' . $request->search . '%');
        
    }

   

    $categories = $query->oldest()->paginate(9);
    $stats = [
        'total' => ItemCategory::count(),
        'active' => ItemCategory::where('status',1)->count(),
        'inactive' => ItemCategory::where('status', 0)->count(),
        'items' => Item::count(),
    ];

    return view('item-categories.index', compact('categories', 'stats'));
}


    public function create()
    {
        return view('item-categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:item_categories,name',
            'description' => 'nullable|string',
        ]);

        ItemCategory::create([
            'name' => $request->name,
            'description' => $request->description,
            'status' => true,
        ]);

        return redirect()->route('item-categories.index')
            ->with('success', 'Category created successfully.');
    }

    public function edit($id)
    {
        $itemCategory = ItemCategory::findOrFail($id);
        return view('item-categories.edit', compact('itemCategory'));
    }

    public function update(Request $request, $id)
    {
        $itemCategory = ItemCategory::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|boolean',
        ]);

        $itemCategory->update($validated);

        return redirect()
            ->route('item-categories.index')
            ->with('success', 'Category updated successfully.');
    }

    public function destroy($id)
{
    DB::transaction(function () use ($id) {

        $category = ItemCategory::findOrFail($id);

        $items = $category->items;

        foreach ($items as $item) {

            // Delete stock movements
            DB::table('stock_movements')
                ->where('item_id', $item->id)
                ->delete();

            // Delete inventory records
            DB::table('inventories')
                ->where('item_id', $item->id)
                ->delete();

            // Delete item
            $item->delete();
        }

        // Delete category
        $category->delete();
    });

    return redirect()
        ->route('item-categories.index')
        ->with('success', 'Category and related records deleted successfully!');
}

    public function show($id)
    {
        $itemCategory = ItemCategory::with('items')
           ->findOrFail($id);

        return view('item-categories.show', compact('itemCategory'));
    }
}
