<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        @page { margin: 30px 40px; }
        body { font-family: DejaVu Sans, Arial, sans-serif; color: #1f2937; font-size: 12px; }
        .top { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 30px; border-bottom: 2px solid #0d9488; padding-bottom: 15px; }
        .brand h1 { color: #0d9488; font-size: 22px; margin: 0; }
        .brand small { color: #6b7280; letter-spacing: 1px; font-size: 10px; }
        .inv-title { text-align: right; }
        .inv-title h2 { margin: 0 0 4px; font-size: 18px; color: #111827; }
        .inv-title p { margin: 0; color: #6b7280; font-size: 11px; }
        .grid { display: flex; justify-content: space-between; gap: 20px; margin-bottom: 25px; }
        .box { flex: 1; }
        .box span { font-size: 10px; color: #6b7280; text-transform: uppercase; letter-spacing: .5px; }
        .box strong { display: block; font-size: 13px; color: #111827; margin-top: 3px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th { text-align: left; background: #f3f4f6; padding: 9px 10px; font-size: 10px; color: #374151; text-transform: uppercase; letter-spacing: .5px; border-bottom: 1px solid #d1d5db; }
        td { padding: 9px 10px; border-bottom: 1px solid #e5e7eb; font-size: 12px; }
        .text-end { text-align: right; }
        .totals { margin-left: auto; width: 300px; }
        .totals tr td { padding: 6px 10px; border-bottom: none; }
        .totals .grand td { font-weight: 700; font-size: 14px; color: #0d9488; border-top: 2px solid #0d9488; padding-top: 10px; }
        .notes { margin-top: 30px; font-size: 11px; color: #4b5563; }
        .footer { margin-top: 50px; text-align: center; font-size: 10px; color: #9ca3af; border-top: 1px solid #e5e7eb; padding-top: 12px; }
    </style>
</head>
<body>
    <div class="top">
        <div class="brand">
            <h1>BUILTPRO</h1>
            <small>CONSTRUCTION ERP</small>
        </div>
        <div class="inv-title">
            <h2>TAX INVOICE</h2>
            <p>#{{ $invoice->invoice_number }}</p>
            <p>Date: {{ $invoice->invoice_date?->format('d M Y') }}</p>
        </div>
    </div>

    <div class="grid">
        <div class="box">
            <span>Billed To</span>
            <strong>{{ $invoice->client->name ?? '—' }}</strong>
            @if ($invoice->client && $invoice->client->company_name)
                <div>{{ $invoice->client->company_name }}</div>
            @endif
            @if ($invoice->client && $invoice->client->address)
                <div>{{ $invoice->client->address }}</div>
            @endif
        </div>
        <div class="box" style="text-align:right;">
            <span>Due Date</span>
            <strong>{{ $invoice->due_date?->format('d M Y') ?? '—' }}</strong>
            <div style="margin-top:8px;"><span>Status</span> <strong style="display:inline;color:#0d9488;">{{ $invoice->status }}</strong></div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th><th>Item</th><th>Description</th>
                <th class="text-end">Qty</th>
                <th class="text-end">Unit Price</th>
                <th class="text-end">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($invoice->items as $i => $item)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $item->item_name }}</td>
                    <td>{{ $item->description ?: '—' }}</td>
                    <td class="text-end">{{ $item->quantity }}</td>
                    <td class="text-end">₹ {{ number_format($item->unit_price, 2) }}</td>
                    <td class="text-end">₹ {{ number_format($item->total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals">
        <tr><td>Subtotal</td><td class="text-end">₹ {{ number_format($invoice->subtotal, 2) }}</td></tr>
        <tr><td>Discount</td><td class="text-end">₹ {{ number_format($invoice->discount, 2) }}</td></tr>
        <tr><td>Tax ({{ $invoice->tax_rate }}%)</td><td class="text-end">₹ {{ number_format($invoice->tax_amount, 2) }}</td></tr>
        <tr class="grand"><td>Grand Total</td><td class="text-end">₹ {{ number_format($invoice->amount, 2) }}</td></tr>
    </table>

    @if ($invoice->notes)
        <div class="notes"><strong>Notes:</strong> {{ $invoice->notes }}</div>
    @endif

    <div class="footer">
        Thank you for your business · BuildPro ERP · Construction Management System
    </div>
</body>
</html>