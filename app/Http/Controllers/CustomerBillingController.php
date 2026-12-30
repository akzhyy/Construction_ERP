<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\Project;
use App\Models\ProjectMilestone;
use App\Models\User;
use App\Notifications\PaymentReceivedNotification;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerBillingController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with(['client', 'project'])
            ->when(request('search'), function ($q, $search) {
                $q->where(function ($w) use ($search) {
                    $w->where('invoice_number', 'like', "%{$search}%")
                      ->orWhereHas('client', fn ($c) => $c->where('name', 'like', "%{$search}%"));
                });
            })
            ->when(request('status'), fn ($q, $status) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total'   => Invoice::count(),
            'paid'    => Invoice::where('status', 'Paid')->count(),
            'pending' => Invoice::whereIn('status', ['Pending', 'Overdue'])->count(),
            'new'     => Invoice::where('created_at', '>=', now()->subDays(30))->count(),
        ];

        $clients  = Client::orderBy('name')->get();
        $projects = Project::orderBy('name')->get();

        return view('customer-billing.index', compact('invoices', 'stats', 'clients', 'projects'));
    }

    public function store(Request $request)
    {
        $data = $this->validateInvoice($request);

        DB::transaction(function () use ($data, $request) {
            $invoice = Invoice::create($data);
            $this->saveItems($invoice, $request->items ?? []);
        });

        return redirect()->route('customer-billing.index')
                         ->with('success', 'Invoice created successfully.');
    }

    public function show(Invoice $invoice)
    {
        $invoice->load('client', 'project', 'items');
        return view('customer-billing.show', compact('invoice'));
    }

    public function edit(Invoice $invoice)
    {
        $invoice->load('items');
        $clients  = Client::orderBy('name')->get();
        $projects = Project::orderBy('name')->get();
        return view('customer-billing.edit', compact('invoice', 'clients', 'projects'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        $data = $this->validateInvoice($request, $invoice->id);

        DB::transaction(function () use ($data, $request, $invoice) {
            $invoice->update($data);
            $invoice->items()->delete();
            $this->saveItems($invoice, $request->items ?? []);
        });

        return redirect()->route('customer-billing.show', $invoice)
                         ->with('success', 'Invoice updated successfully.');
    }

    public function destroy(Invoice $invoice)
    {
        $invoice->delete();
        return back()->with('success', 'Invoice deleted.');
    }

    public function downloadPdf(Invoice $invoice)
    {
        $invoice->load('client', 'project', 'items');

        $pdf = Pdf::loadView('customer-billing.pdf', compact('invoice'))
                  ->setPaper('a4', 'portrait');

        return $pdf->download($invoice->invoice_number . '.pdf');
    }

    /**
     * Record a payment against an invoice (partial or full).
     */
    public function markPaid(Request $request, Invoice $invoice)
    {
        $balance = (float) $invoice->amount - (float) ($invoice->paid_amount ?? 0);

        $request->validate([
            'amount' => 'nullable|numeric|min:0.01|max:' . $balance,
        ]);

        $amount = (float) ($request->amount ?? $balance);
        if ($amount <= 0) {
            return back()->with('error', 'Amount must be greater than zero.');
        }

        $newPaid   = (float) ($invoice->paid_amount ?? 0) + $amount;
        $newStatus = ($newPaid >= (float) $invoice->amount) ? 'Paid' : 'Pending';

        $invoice->update([
            'paid_amount' => $newPaid,
            'status'      => $newStatus,
        ]);

        // If invoice is linked to a milestone and fully paid → mark milestone Paid
        if ($newStatus === 'Paid' && $invoice->milestone_id) {
            $milestone = ProjectMilestone::find($invoice->milestone_id);
            if ($milestone) {
                $milestone->update([
                    'status'  => 'Paid',
                    'paid_at' => now()->toDateString(),
                ]);
            }
        }

        // Notify admins
        $admins = User::where('role', 'admin')->orWhereNull('role')->get();
        foreach ($admins as $admin) {
            $admin->notify(new PaymentReceivedNotification($invoice, $amount));
        }

        return back()->with('success', 'Payment recorded. Status: ' . $newStatus);
    }

    private function validateInvoice(Request $request, $ignoreId = null): array
    {
        $unique = 'unique:invoices,invoice_number' . ($ignoreId ? ",{$ignoreId},id" : '');

        $request->validate([
            'invoice_number' => "required|string|max:100|{$unique}",
            'client_id'      => 'required|exists:clients,id',
            'project_id'     => 'nullable|exists:projects,id',
            'invoice_date'   => 'required|date',
            'due_date'       => 'nullable|date',
            'status'         => 'required|in:Paid,Pending,Overdue,Cancelled',
            'discount'       => 'nullable|numeric|min:0',
            'tax_rate'       => 'nullable|numeric|min:0|max:100',
            'notes'          => 'nullable|string',
            'items'              => 'required|array|min:1',
            'items.*.item_name'  => 'required|string|max:255',
            'items.*.quantity'   => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        $items = array_values(array_filter($request->items ?? [], fn ($it) =>
            !empty($it['item_name']) || !empty($it['quantity']) || !empty($it['unit_price'])
        ));

        $subtotal = 0;
        foreach ($items as $it) {
            $subtotal += (float) $it['quantity'] * (float) $it['unit_price'];
        }

        $discount = (float) ($request->discount ?? 0);
        $taxRate  = (float) ($request->tax_rate ?? 0);
        $taxAmt   = round(($subtotal - $discount) * $taxRate / 100, 2);
        $amount   = round($subtotal - $discount + $taxAmt, 2);

        return [
            'invoice_number' => $request->invoice_number,
            'client_id'      => $request->client_id,
            'project_id'     => $request->project_id ?: null,
            'invoice_date'   => $request->invoice_date,
            'due_date'       => $request->due_date,
            'status'         => $request->status,
            'subtotal'       => round($subtotal, 2),
            'discount'       => round($discount, 2),
            'tax_rate'       => $taxRate,
            'tax_amount'     => $taxAmt,
            'amount'         => $amount,
            'notes'          => $request->notes,
        ];
    }

    private function saveItems(Invoice $invoice, array $items): void
    {
        foreach ($items as $it) {
            if (empty($it['item_name'])) continue;
            $qty   = (float) $it['quantity'];
            $price = (float) $it['unit_price'];

            $invoice->items()->create([
                'item_name'   => $it['item_name'],
                'description' => $it['description'] ?? null,
                'quantity'    => $qty,
                'unit_price'  => $price,
                'total'       => round($qty * $price, 2),
            ]);
        }
    }
}