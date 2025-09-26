<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Receipt #{{ $order->id }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; }
        .header h2 { margin: 0; }
        .info, .items, .totals { margin-top: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 4px; border-bottom: 1px dashed #000; text-align: left; }
        .right { text-align: right; }
        .footer { text-align: center; margin-top: 15px; font-size: 11px; }
    </style>
</head>
<body onload="window.print()"><!-- ✅ auto print when loaded -->

    <div class="header">
        <h2>Rawandi Dishes</h2>
        <small>Official Receipt</small>
        <hr>
    </div>

    <div class="info">
        <p>
            Receipt No: {{ $order->id }} <br>
            Date: {{ $order->created_at->format('d/m/Y H:i') }} <br>
            Cashier: {{ Auth::user()->full_name }}<br>
            Customer: {{ $order->customer_name }} <br>
            Table: {{ $order->table->id->name ?? 'N/A' }} <br>
            Status: <strong>{{ $status }}</strong>
        </p>
    </div>

    <div class="items">
        <table>
            <thead>
                <tr>
                    <th>Item</th>
                    <th class="right">Qty</th>
                    <th class="right">Price</th>
                    <th class="right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->description }}</td>
                    <td class="right">{{ $item->quantity }}</td>
                    <td class="right">{{ number_format($item->price, 2) }}</td>
                    <td class="right">{{ number_format($item->price * $item->quantity, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="totals">
        <p class="right"><strong>Total: {{ number_format($order->total_price, 2) }}</strong></p>
        @if($status === 'PAID')
            <p class="right"><strong>Amount Paid: {{ number_format($order->total_price, 2) }}</strong></p>
            <p class="right">Balance: 0.00</p>
        @else
            <p class="right">Amount Due: {{ number_format($order->total_price, 2) }}</p>
        @endif
    </div>

    <div class="footer">
        <p>Thank you for dining with us!</p>
    </div>

</body>
</html>
