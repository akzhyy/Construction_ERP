<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\Category;

class ItemController extends Controller
{
    // Display all items
    public function index(Request $request)
    {
         $query = Item::with('category');

             // Search by item code or name
             if ($request->filled('search')) {
             $search = $request->search;

             $query->where(function ($q) use ($search) {
              $q->where('item_code', 'like', "%{$search}%")
                ->orWhere('name', 'like', "%{$search}%");
            });
           }

           // Filter by category
          if ($request->filled('category')) {
             $query->where('category_id', $request->category);
            }

            // Filter by status
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

             $items = $query->oldest()->paginate(10)->withQueryString();

             $categories = ItemCategory::orderBy('name')->get();

            // Dashboard counts
            $totalItems = Item::count();
            $activeItems = Item::where('status', 1)->count();
            $inactiveItems = Item::where('status', 0)->count();

         return view('items.index', compact(
            'items',
            'categories',
            'totalItems',
            'activeItems',
            'inactiveItems'
        ));
    }


    // Show create form
    public function create(Request $request)
    {
        $categories = ItemCategory::where('status', true)
            ->orderBy('name')
            ->get();

        $selectedCategoryId = $request->query('category_id');

        return view('items.create', compact('categories', 'selectedCategoryId'));
    }
    

    // Save new item
    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_code' => 'required|string|max:255|unique:items,item_code',
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:item_categories,id',
            'unit' => 'required|string|max:50',
            'default_rate' => 'required|numeric|min:0',
            'minimum_stock' => 'required|numeric|min:0',
            'hsn_code' => 'nullable|string|max:255',
            'status' => 'required|boolean',
        ]);

        Item::create($validated);

        return redirect()
            ->route('item-categories.show', $validated['category_id'])
            ->with('success', 'Item added successfully.');
    }

    // Show single item
    public function show(string $id)
    {
        $item = Item::with('category')->findOrFail($id);

        return view('items.show', compact('item'));
    }

    // Show edit form
    public function edit(string $id)
    {
        $item = Item::findOrFail($id);

        $categories = ItemCategory::where('status', true)
            ->orderBy('name')
            ->get();

        return view('items.edit', compact('item', 'categories'));
    }

    // Update item
    public function update(Request $request, string $id)
    {
        $item = Item::findOrFail($id);

        $validated = $request->validate([
            'item_code' => 'required|string|max:255|unique:items,item_code,' . $item->id,
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:item_categories,id',
            'unit' => 'required|string|max:50',
            'default_rate' => 'required|numeric|min:0',
            'minimum_stock' => 'required|numeric|min:0',
            'hsn_code' => 'nullable|string|max:255',
            'status' => 'required|boolean',
        ]);

        $item->update($validated);

        return redirect()->route('items.index')
            ->with('success', 'Item updated successfully.');
    }

    // Delete item
    public function destroy(string $id)
    {
        $item = Item::findOrFail($id);

        $item->delete();

        return redirect()->route('items.index')
            ->with('success', 'Item deleted successfully.');
    }
}
