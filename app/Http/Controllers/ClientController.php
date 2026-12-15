<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;

class ClientController extends Controller
{

    public function index(Request $request)
    {
        // Start with all clients
        $query = Client::query();

        // Search by name, company, email or phone
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('company_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Filter by customer type
        if ($request->customer_type == 'Company') {
            $query->whereNotNull('company_name')
                ->where('company_name', '!=', '');
        } elseif ($request->customer_type == 'Individual') {
            $query->where(function ($q) {
                $q->whereNull('company_name')
                    ->orWhere('company_name', '');
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Get filtered clients
        $clients = $query->paginate(10);

        // Summary counts (always show overall totals)
        $totalCustomers = Client::count();
        $activeCustomers = Client::where('status', 'Active')->count();
        $inactiveCustomers = Client::where('status', 'Inactive')->count();

        $newCustomers = Client::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        return view('clients.index', compact(
            'clients',
            'totalCustomers',
            'activeCustomers',
            'inactiveCustomers',
            'newCustomers'
        ));
    }


    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'email' => 'required|email|unique:clients,email',
            'phone' => 'required|string|max:255',
            'address' => 'nullable|string',
            'status' => 'required|in:Active,Inactive',
        ]);

        Client::create($validated);
        return redirect()->route('client.index');
    }

    public function edit($id)
    {
        //Find the client using its ID
        $client = Client::findOrFail($id);

        //Open the edit page and send the client details
        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, $id)
    {
        //Find the existing client
        $client = Client::findOrFail($id);

        //Validate the updated details
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'email' => 'required|email|unique:clients,email,' . $id,
            'phone' => 'required|string|max:255',
            'address' => 'nullable|string',
            'status' => 'required|in:Active,Inactive',
        ]);

        // Save the updated details
        $client->update($validated);

        // Return to the client list
        return redirect()->route('client.index');
    }

    public function destroy($id)
    {
        // Find the client
    $client = Client::findOrFail($id);

    // Delete the client
    $client->delete();

    // Return to the client list
    return redirect()->route('client.index');
    }
}
