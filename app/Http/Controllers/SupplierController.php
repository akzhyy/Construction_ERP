<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $query = Supplier::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('company_name', 'like', "%{$s}%")
                  ->orWhere('contact_person', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%")
                  ->orWhere('phone', 'like', "%{$s}%")
                  ->orWhere('gst_number', 'like', "%{$s}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('supplier_type', $request->type);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $suppliers = $query->latest()->paginate(10)->withQueryString();

        $stats = [
            'total'    => Supplier::count(),
            'active'   => Supplier::where('is_active', true)->count(),
            'inactive' => Supplier::where('is_active', false)->count(),
            'types'    => Supplier::select('supplier_type')->distinct()->pluck('supplier_type'),
        ];

        // Open modal automatically if validation failed on store
        $openModal = session('open_supplier_modal', false);

        return view('suppliers.index', compact('suppliers', 'stats', 'openModal'));
    }

    public function create()
    {
        // We use a modal on the index page instead
        return redirect()->route('supplier.index');
    }

    public function store(Request $request)
    {
        $validated = $this->validateSupplier($request);
        Supplier::create($validated);

        return redirect()
            ->route('supplier.index')
            ->with('success', 'Supplier created successfully.');
    }

    public function show(Supplier $supplier)
    {
        return view('suppliers.show', compact('supplier'));
    }

    public function edit(Supplier $supplier)
    {
        return view('suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $validated = $this->validateSupplier($request);
        $supplier->update($validated);

        return redirect()
            ->route('supplier.show', $supplier)
            ->with('success', 'Supplier updated successfully.');
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();

        return redirect()
            ->route('supplier.index')
            ->with('success', 'Supplier deleted successfully.');
    }

    private function validateSupplier(Request $request): array
    {
        return $request->validate([
            'name'             => 'required|string|max:255',
            'company_name'     => 'nullable|string|max:255',
            'contact_person'   => 'nullable|string|max:255',
            'email'            => 'nullable|email|max:255',
            'phone'            => 'nullable|string|max:20',
            'alternate_phone'  => 'nullable|string|max:20',
            'website'          => 'nullable|url|max:255',
            'address'          => 'nullable|string',
            'city'             => 'nullable|string|max:100',
            'state'            => 'nullable|string|max:100',
            'pincode'          => 'nullable|string|max:12',
            'country'          => 'nullable|string|max:100',
            'gst_number'       => 'nullable|string|max:20',
            'pan_number'       => 'nullable|string|max:15',
            'supplier_type'    => 'required|in:Material,Labour,Equipment,Service',
            'bank_name'        => 'nullable|string|max:255',
            'account_number'   => 'nullable|string|max:50',
            'ifsc_code'        => 'nullable|string|max:20',
            'branch_name'      => 'nullable|string|max:255',
            'notes'            => 'nullable|string',
            'is_active'        => 'boolean',
        ]);
    }
}