<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt - {{ $sale->sale_number }}</title>
    <style>
        body { font-family: Arial, sans-serif; color: #111; margin: 0; padding: 0; }
        .receipt-container { width: 100%; max-width: 720px; margin: 0 auto; padding: 32px; }
        .header { text-align: center; margin-bottom: 32px; }
        .header h1 { margin: 0; font-size: 28px; }
        .header p { margin: 4px 0; color: #555; }
        .details, .items, .totals { width: 100%; margin-top: 24px; border-collapse: collapse; }
        .details td { padding: 8px 0; }
        .details .label { width: 40%; color: #555; }
        .items th, .items td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        .items th { background: #f4f4f4; }
        .totals td { padding: 10px 12px; }
        .totals .label { color: #555; }
        .totals .value { text-align: right; font-weight: bold; }
        .footer { margin-top: 40px; text-align: center; color: #666; font-size: 13px; }
    </style>
</head>
<body>
    <div class="receipt-container">
        <div class="header">
            <h1>Pharmacy Sale Receipt</h1>
            <p>Receipt No: <strong>{{ $sale->sale_number }}</strong></p>
            <p>Date: <strong>{{ $sale->sold_at->format('M d, Y H:i') }}</strong></p>
        </div>

        <table class="details">
            <tr>
                <td class="label">Sold By</td>
                <td>{{ optional($sale->user)->name ?? 'Unknown' }}</td>
            </tr>
            <tr>
                <td class="label">Item</td>
                <td>{{ $sale->item_name }} ({{ $sale->item_code }})</td>
            </tr>
            <tr>
                <td class="label">Quantity</td>
                <td>{{ $sale->quantity_sold }} {{ $sale->unit }}</td>
            </tr>
        </table>

        <table class="items">
            <thead>
                <tr>
                    <th>Unit Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>KSh {{ number_format($sale->unit_price, 2) }}</td>
                    <td>{{ $sale->quantity_sold }}</td>
                    <td>KSh {{ number_format($sale->total_price, 2) }}</td>
                </tr>
            </tbody>
        </table>

        <table class="totals">
            <tr>
                <td class="label">Amount Paid</td>
                <td class="value">KSh {{ number_format($sale->total_price, 2) }}</td>
            </tr>
        </table>

        <div class="footer">
            <p>Thank you for your purchase.</p>
            <p>Please keep this receipt for your records.</p>
        </div>
    </div>
</body>
</html>
