<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseOrderController extends Controller
{
    /**
     * Show the list of purchase orders (the index page).
     */
    public function index()
    {
        $orders = PurchaseOrder::with('supplier')
            ->when(request('search'), function ($q, $search) {
                $q->where('po_number', 'like', "%{$search}%")
                  ->orWhere('reference_no', 'like', "%{$search}%")
                  ->orWhereHas('supplier', fn ($s) => $s->where('name', 'like', "%{$search}%"));
            })
            ->when(request('status'), fn ($q, $status) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total'     => PurchaseOrder::count(),
            'pending'   => PurchaseOrder::where('status', 'Pending')->count(),
            'approved'  => PurchaseOrder::where('status', 'Approved')->count(),
            'cancelled' => PurchaseOrder::where('status', 'Cancelled')->count(),
        ];

        return view('purchase-orders.index', compact('orders', 'stats'));
    }

    /**
     * Show the form to create a new purchase order.
     */
    public function create()
    {
        $suppliers = Supplier::orderBy('name')->get();
        $nextNo    = 'PO-' . str_pad((PurchaseOrder::max('id') ?? 0) + 1, 5, '0', STR_PAD_LEFT);

        return view('purchase-orders.create', compact('suppliers', 'nextNo'));
    }

    /**
     * Save a new purchase order.
     */
    public function store(Request $request)
    {
        $data = $this->validateOrder($request);

        DB::transaction(function () use ($data, $request) {
            $order = PurchaseOrder::create($data);
            $this->saveItems($order, $request->items ?? []);
        });

        return redirect()->route('purchase-orders.index')
                         ->with('success', 'Purchase Order created successfully.');
    }

    /**
     * Show a single purchase order.
     */
    public function show(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load('supplier', 'items');

        return view('purchase-orders.show', compact('purchaseOrder'));
    }

    /**
     * Show the form to edit a purchase order.
     */
    public function edit(PurchaseOrder $purchaseOrder)
    {
        $suppliers = Supplier::orderBy('name')->get();
        $purchaseOrder->load('items');

        return view('purchase-orders.edit', compact('purchaseOrder', 'suppliers'));
    }

    /**
     * Update an existing purchase order.
     */
    public function update(Request $request, PurchaseOrder $purchaseOrder)
    {
        $data = $this->validateOrder($request, $purchaseOrder->id);

        DB::transaction(function () use ($data, $request, $purchaseOrder) {
            $purchaseOrder->update($data);
            $purchaseOrder->items()->delete();
            $this->saveItems($purchaseOrder, $request->items ?? []);
        });

        return redirect()->route('purchase-orders.index')
                         ->with('success', 'Purchase Order updated successfully.');
    }

    /**
     * Delete a purchase order.
     */
    public function destroy(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->delete();

        return back()->with('success', 'Purchase Order deleted.');
    }

    // ---------------------------------------------------------------
    // Helpers
    // ---------------------------------------------------------------

    private function validateOrder(Request $request, $ignoreId = null): array
    {
        $uniqueRule = 'unique:purchase_orders,po_number';
        if ($ignoreId) {
            $uniqueRule .= ',' . $ignoreId . ',id';
        }

        $request->validate([
            'po_number'     => 'required|string|' . $uniqueRule,
            'supplier_id'   => 'required|exists:suppliers,id',
            'po_date'       => 'required|date',
            'expected_date' => 'nullable|date',
            'reference_no'  => 'nullable|string|max:100',
            'status'        => 'required|in:Draft,Pending,Approved,Received,Cancelled',
            'discount'      => 'nullable|numeric|min:0',
            'tax_amount'    => 'nullable|numeric|min:0',
            'notes'         => 'nullable|string',
            'items'             => 'required|array|min:1',
            'items.*.item_name' => 'required|string|max:255',
            'items.*.quantity'  => 'required|numeric|min:0.01',
            'items.*.unit_price'=> 'required|numeric|min:0',
        ]);

        $subtotal = 0;
        foreach ($request->items ?? [] as $it) {
            $subtotal += ((float) ($it['quantity'] ?? 0)) * ((float) ($it['unit_price'] ?? 0));
        }

        $discount = (float) ($request->discount ?? 0);
        $tax      = (float) ($request->tax_amount ?? 0);
        $grand    = $subtotal - $discount + $tax;

        return [
            'po_number'     => $request->po_number,
            'supplier_id'   => $request->supplier_id,
            'po_date'       => $request->po_date,
            'expected_date' => $request->expected_date,
            'reference_no'  => $request->reference_no,
            'status'        => $request->status,
            'subtotal'      => round($subtotal, 2),
            'discount'      => round($discount, 2),
            'tax_amount'    => round($tax, 2),
            'grand_total'   => round($grand, 2),
            'notes'         => $request->notes,
        ];
    }

    private function saveItems(PurchaseOrder $order, array $items): void
    {
        foreach ($items as $it) {
            $qty   = (float) $it['quantity'];
            $price = (float) $it['unit_price'];

            $order->items()->create([
                'item_name'   => $it['item_name'],
                'description' => $it['description'] ?? null,
                'quantity'    => $qty,
                'unit_price'  => $price,
                'total'       => round($qty * $price, 2),
            ]);
        }
    }
}