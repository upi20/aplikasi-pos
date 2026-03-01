<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $invoice->invoice_no }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 12px;
            color: #333;
            padding: 20px;
            max-width: 800px;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }

        .header h1 {
            font-size: 20px;
            margin-bottom: 2px;
        }

        .header p {
            font-size: 11px;
            color: #666;
        }

        .invoice-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
        }

        .invoice-info .left,
        .invoice-info .right {
            width: 48%;
        }

        .invoice-info .right {
            text-align: right;
        }

        .invoice-info p {
            margin-bottom: 3px;
        }

        .invoice-info strong {
            display: inline-block;
            min-width: 100px;
        }

        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: bold;
            color: #fff;
        }

        .badge-paid {
            background: #198754;
        }

        .badge-unpaid {
            background: #ffc107;
            color: #333;
        }

        .badge-cancelled {
            background: #dc3545;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        table th,
        table td {
            border: 1px solid #ddd;
            padding: 6px 8px;
        }

        table th {
            background: #f5f5f5;
            font-weight: 600;
            text-align: left;
        }

        .text-end {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .summary {
            text-align: right;
            margin-bottom: 15px;
        }

        .summary p {
            margin-bottom: 3px;
        }

        .summary .total {
            font-size: 16px;
            font-weight: bold;
            border-top: 2px solid #333;
            padding-top: 5px;
            margin-top: 5px;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 10px;
            border-top: 1px dashed #ccc;
            font-size: 11px;
            color: #888;
        }

        .notes {
            margin-top: 10px;
            padding: 8px;
            background: #f9f9f9;
            border: 1px solid #eee;
            border-radius: 4px;
            font-size: 11px;
        }

        .cancel-notice {
            margin-top: 10px;
            padding: 8px;
            background: #fff3f3;
            border: 1px solid #f5c2c7;
            border-radius: 4px;
            color: #842029;
        }

        @media print {
            body {
                padding: 0;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body>
    <div class="no-print" style="text-align:center; margin-bottom:15px;">
        <button onclick="window.print()"
            style="padding:8px 20px; font-size:14px; cursor:pointer; background:#0d6efd; color:#fff; border:none; border-radius:4px;">
            🖨️ Print Invoice
        </button>
        <button onclick="window.close()"
            style="padding:8px 20px; font-size:14px; cursor:pointer; background:#6c757d; color:#fff; border:none; border-radius:4px; margin-left:5px;">
            ✕ Tutup
        </button>
    </div>

    <div class="header">
        <h1>{{ config('app.name', 'Toko') }}</h1>
        <p>{{ config('app.address', '') }}</p>
    </div>

    <div class="invoice-info">
        <div class="left">
            <p><strong>No. Invoice:</strong> {{ $invoice->invoice_no }}</p>
            <p><strong>Tanggal:</strong> {{ $invoice->issued_at->format('d M Y H:i') }}</p>
            <p><strong>Kasir:</strong> {{ $invoice->cashier->name ?? '-' }}</p>
            <p><strong>Metode Bayar:</strong> {{ $invoice->payment_method }}</p>
            @if ($invoice->due_date)
                <p><strong>Jatuh Tempo:</strong> {{ $invoice->due_date->format('d M Y') }}</p>
            @endif
        </div>
        <div class="right">
            @php
                $badgeClass = match($invoice->status) {
                    'PAID' => 'badge-paid',
                    'UNPAID' => 'badge-unpaid',
                    default => 'badge-cancelled',
                };
            @endphp
            <p><span class="badge {{ $badgeClass }}">{{ $invoice->status }}</span></p>
            <p><strong>Konsumen:</strong> {{ $invoice->customer->name ?? 'Walk-in' }}</p>
            @if ($invoice->client)
                <p><strong>Klien:</strong> {{ $invoice->client->name }}</p>
            @endif
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width:5%">#</th>
                <th style="width:15%">SKU</th>
                <th>Nama Produk</th>
                <th class="text-end" style="width:15%">Harga Satuan</th>
                <th class="text-center" style="width:8%">Qty</th>
                <th class="text-end" style="width:12%">Diskon</th>
                <th class="text-end" style="width:15%">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($invoice->items as $i => $item)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $item->product_sku_snapshot }}</td>
                    <td>{{ $item->product_name_snapshot }}</td>
                    <td class="text-end">{{ number_format($item->unit_price_snapshot, 0, ',', '.') }}</td>
                    <td class="text-center">{{ number_format($item->qty, 0, ',', '.') }}</td>
                    <td class="text-end">{{ number_format($item->discount_amount, 0, ',', '.') }}</td>
                    <td class="text-end">{{ number_format($item->line_total, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary">
        <p>Subtotal: <strong>Rp {{ number_format($invoice->subtotal_amount, 0, ',', '.') }}</strong></p>
        @if ($invoice->discount_amount > 0)
            <p>Diskon: <strong style="color:#dc3545">- Rp
                    {{ number_format($invoice->discount_amount, 0, ',', '.') }}</strong></p>
        @endif
        @if ($invoice->tax_amount > 0)
            <p>Pajak: <strong>Rp {{ number_format($invoice->tax_amount, 0, ',', '.') }}</strong></p>
        @endif
        <p class="total">Total: Rp {{ number_format($invoice->total_amount, 0, ',', '.') }}</p>
    </div>

    @if ($invoice->notes)
        <div class="notes">
            <strong>Catatan:</strong> {{ $invoice->notes }}
        </div>
    @endif

    @if ($invoice->isCancelled())
        <div class="cancel-notice">
            <strong>INVOICE DIBATALKAN</strong><br>
            Alasan: {{ $invoice->cancel_reason }}<br>
            Dibatalkan oleh: {{ $invoice->cancelledByUser->name ?? '-' }}
            pada {{ $invoice->cancelled_at?->format('d M Y H:i') }}
        </div>
    @endif

    <div class="footer">
        <p>Terima kasih atas kunjungan Anda!</p>
        <p>Dicetak pada: {{ now()->format('d M Y H:i:s') }}</p>
    </div>
</body>

</html>
