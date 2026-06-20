<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subject }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .invoice-details {
            background-color: #ffffff;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .invoice-number {
            font-size: 24px;
            font-weight: bold;
            color: #007bff;
            margin-bottom: 10px;
        }
        .customer-info {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .order-summary {
            background-color: #ffffff;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .total-amount {
            font-size: 20px;
            font-weight: bold;
            color: #28a745;
            text-align: right;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            border-radius: 5px;
            font-size: 14px;
            color: #6c757d;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 10px 0;
        }
        .btn:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $company_name }}</h1>
        <p>Invoice Email</p>
    </div>

    <div class="invoice-details">
        <h3>Invoice Details</h3>
        <p><strong>Invoice Number:</strong> {{ $invoice_number }}</p>
        <p><strong>Order Number:</strong> {{ $order_number }}</p>
        <p><strong>Order Date:</strong> {{ $order_date }}</p>
        <p><strong>Total Amount:</strong> ${{ $total_amount }}</p>
    </div>

    <div class="customer-info">
        <h3>Customer Information</h3>
        <p><strong>Name:</strong> {{ $customer_name }}</p>
        <p><strong>Email:</strong> {{ $order?->user?->email ?? $order->address->email }}</p>
        @if($order->address)
        <p><strong>Address:</strong><br>
            {{ $order->address->street }}<br>
            {{ $order->address->city }}, {{ $order->address->state }} {{ $order->address->postal_code }}<br>
            {{ $order->address->country }}
        </p>
        @endif
    </div>

    <div class="order-summary">
        <h3>Order Summary</h3>
        <p><strong>Total Amount:</strong> ${{ $total_amount }}</p>
        <p><strong>Payment Status:</strong> {{ ucfirst($order->payment_status) }}</p>
        <p><strong>Order Status:</strong> {{ ucfirst($order->order_status) }}</p>
        
        @if($order->orderDetails->count() > 0)
        <h4>Order Items:</h4>
        <ul>
            @foreach($order->orderDetails as $detail)
            <li>{{ $detail->product->title ?? 'Product' }} - Qty: {{ $detail->quantity }} - ${{ number_format($detail->price, 2) }}</li>
            @endforeach
        </ul>
        @endif
    </div>

    <div style="text-align: center; margin: 20px 0;">
        <a href="{{ $invoice_url }}" class="btn" target="_blank">Download Invoice PDF</a>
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