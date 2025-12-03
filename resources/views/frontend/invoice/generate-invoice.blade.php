<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice #{{ $order->id }}</title>
    <style>
        body{ font-family: sans-serif; }
        .heading{ font-size: 20px; font-weight: bold; color: #333; }
        .table-bordered{ width: 100%; border-collapse: collapse; }
        .table-bordered th, .table-bordered td{ border: 1px solid #ddd; padding: 8px; font-size: 14px; }
        .text-right{ text-align: right; }
    </style>
</head>
<body>
    <table style="width: 100%; margin-bottom: 20px;">
        <tr>
            <td>
                <h1 class="heading">E-Shop Invoice</h1>
            </td>
            <td class="text-right">
                <p><b>Order ID:</b> {{ $order->id }}</p>
                <p><b>Tracking No:</b> {{ $order->tracking_no }}</p>
                <p><b>Date:</b> {{ date('d-m-Y', strtotime($order->created_at)) }}</p>
            </td>
        </tr>
    </table>

    <table class="table-bordered">
        <thead>
            <tr>
                <th>Product Name</th>
                <th>Qty</th>
                <th>Price</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->orderItems as $item)
            <tr>
                <td>{{ $item->products->name }}</td>
                <td>{{ $item->qty }}</td>
                <td>{{ $item->price }}</td>
                <td>{{ $item->qty * $item->price }}</td>
            </tr>
            @endforeach
            <tr>
                <td colspan="3" class="text-right"><b>Grand Total</b></td>
                <td><b>{{ $order->total_price }} Tk</b></td>
            </tr>
        </tbody>
    </table>

    <br>
    <p>Thank you for shopping with us!</p>
</body>
</html>
