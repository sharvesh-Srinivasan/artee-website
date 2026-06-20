<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $invoice_number }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #007bff;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .company-name {
            font-size: 24px;
            font-weight: bold;
            color: #007bff;
            margin-bottom: 5px;
        }
        .invoice-title {
            font-size: 18px;
            color: #666;
        }
        .invoice-info {
            margin-bottom: 30px;
        }
        .invoice-details {
            text-align: right;
            float: right;
            width: 45%;
        }
        .customer-details {
            float: left;
            width: 45%;
        }
        .clear {
            clear: both;
        }
        .invoice-number {
            font-size: 20px;
            font-weight: bold;
            color: #007bff;
            margin-bottom: 10px;
        }
        .section-title {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #007bff;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .items-table th {
            background-color: #f8f9fa;
            padding: 12px;
            text-align: left;
            border-bottom: 2px solid #dee2e6;
            font-weight: bold;
        }
        .items-table td {
            padding: 12px;
            border-bottom: 1px solid #dee2e6;
        }
        .total-section {
            text-align: right;
            margin-top: 20px;
        }
        .total-row {
            margin: 5px 0;
        }
        .final-total {
            font-size: 18px;
            font-weight: bold;
            color: #28a745;
            border-top: 2px solid #dee2e6;
            padding-top: 10px;
            margin-top: 10px;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 12px;
            color: #666;
            border-top: 1px solid #dee2e6;
            padding-top: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="company-name">{{ $company_name }}</div>
        <div class="invoice-title">INVOICE</div>
    </div>

    <div class="invoice-info">
        <div class="customer-details">
            <div class="section-title">Bill To:</div>
            <div><strong>{{ $customer_name }}</strong></div>
            @if($order->user)
            <div>Email: {{ $order->user->email }}</div>
            @endif
            @if($order->address)
            <div>{{ $order->address->street }}</div>
            <div>{{ $order->address->city }}, {{ $order->address->state }} {{ $order->address->postal_code }}</div>
            <div>{{ $order->address->country }}</div>
            @endif
        </div>
        
        <div class="invoice-details">
            <div class="invoice-number">{{ $invoice_number }}</div>
            <div><strong>Order Number:</strong> {{ $order_number }}</div>
            <div><strong>Date:</strong> {{ $order_date }}</div>
            <div><strong>Payment Method:</strong> {{ $payment_method }}</div>
            <div><strong>Order Status:</strong> {{ $order_status }}</div>
            <div><strong>Payment Status:</strong> {{ $payment_status }}</div>
        </div>
        <div class="clear"></div>
    </div>

    @if($order->orderDetails->count() > 0)
    <table class="items-table">
        <thead>
            <tr>
                <th>Item</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->orderDetails as $detail)
            <tr>
                <td>{{ $detail->product->title ?? 'Product' }}</td>
                <td>{{ $detail->quantity }}</td>
                <td>${{ number_format($detail->price, 2) }}</td>
                <td>${{ number_format($detail->price * $detail->quantity, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    <div class="total-section">
        <div class="total-row">
            <span><strong>Subtotal:</strong></span>
            <span>${{ $total_amount }}</span>
        </div>
        @if($discount_amount > 0)
        <div class="total-row">
            <span><strong>Discount:</strong></span>
            <span>-${{ $discount_amount }}</span>
        </div>
        @endif
        <div class="total-row final-total">
            <span><strong>Total:</strong></span>
            <span>${{ $final_amount }}</span>
        </div>
    </div>

    <div class="footer">
        <p><strong>{{ $company_name }}</strong></p>
        <p>Email: {{ $company_email }}</p>
        @if($company_phone != 'N/A')
        <p>Phone: {{ $company_phone }}</p>
        @endif
        @if($company_address != 'N/A')
        <p>Address: {{ $company_address }}</p>
        @endif
        <p>Thank you for your business!</p>
    </div>
</body>
</html> 