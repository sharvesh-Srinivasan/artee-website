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
        .order-header {
            background-color: #007bff;
            color: white;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }
        .order-number {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .order-status {
            font-size: 18px;
            opacity: 0.9;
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
        .order-items {
            background-color: #ffffff;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .item-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        .item-row:last-child {
            border-bottom: none;
        }
        .item-details {
            flex: 1;
        }
        .item-price {
            font-weight: bold;
            color: #007bff;
        }
        .total-section {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            margin: 5px 0;
        }
        .final-total {
            font-size: 20px;
            font-weight: bold;
            color: #28a745;
            border-top: 2px solid #dee2e6;
            padding-top: 10px;
            margin-top: 10px;
        }
        .payment-info {
            background-color: #e7f3ff;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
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
        .footer {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            border-radius: 5px;
            font-size: 14px;
            color: #6c757d;
        }
        .status-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .status-pending { background-color: #ffc107; color: #000; }
        .status-processing { background-color: #17a2b8; color: #fff; }
        .status-completed { background-color: #28a745; color: #fff; }
        .status-cancelled { background-color: #dc3545; color: #fff; }
        .status-shipped { background-color: #6f42c1; color: #fff; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $company_name }}</h1>
        <p>{{ $title }}</p>
    </div>

    <div class="order-header">
        <div class="order-number">{{ $order_number }}</div>
        <div class="order-status">
            <span class="status-badge status-{{ strtolower($order_status) }}">{{ $order_status }}</span>
        </div>
    </div>

    <div class="customer-info">
        <h3>Customer Information</h3>
        <p><strong>Name:</strong> {{ $customer_name }}</p>
        <p><strong>Email:</strong> {{ $order->user->email }}</p>
        @if($order->address)
        <p><strong>Shipping Address:</strong><br>
            {{ $order->address->street }}<br>
            {{ $order->address->city }}, {{ $order->address->state }} {{ $order->address->postal_code }}<br>
            {{ $order->address->country }}
        </p>
        @endif
    </div>

    <div class="order-summary">
        <h3>Order Summary</h3>
        <p><strong>Order Date:</strong> {{ $order_date }} at {{ $order_time }}</p>
        <p><strong>Payment Method:</strong> {{ $payment_method }}</p>
        <p><strong>Payment Status:</strong> 
            <span class="status-badge status-{{ strtolower($payment_status) }}">{{ $payment_status }}</span>
        </p>
    </div>

    @if($order->orderDetails->count() > 0)
    <div class="order-items">
        <h3>Order Items</h3>
        @foreach($order->orderDetails as $detail)
        <div class="item-row">
            <div class="item-details">
                <strong>{{ $detail->product->title ?? 'Product' }}</strong><br>
                <small>Quantity: {{ $detail->quantity }}</small>
            </div>
            <div class="item-price">${{ number_format($detail->price, 2) }}</div>
        </div>
        @endforeach
    </div>
    @endif

    <div class="total-section">
        <h3>Order Totals</h3>
        <div class="total-row">
            <span>Subtotal:</span>
            <span>${{ $total_amount }}</span>
        </div>
        @if($discount_amount > 0)
        <div class="total-row">
            <span>Discount:</span>
            <span>-${{ $discount_amount }}</span>
        </div>
        @endif
        <div class="total-row final-total">
            <span>Total:</span>
            <span>${{ $final_amount }}</span>
        </div>
    </div>

    <div class="payment-info">
        <h4>Payment Information</h4>
        <p><strong>Payment Method:</strong> {{ $payment_method }}</p>
        <p><strong>Payment Status:</strong> {{ $payment_status }}</p>
        <p><strong>Order Status:</strong> {{ $order_status }}</p>
    </div>

    <div style="text-align: center; margin: 20px 0;">
        @if($order->invoice_url && $attach_invoice)
        <a href="{{ $order->invoice_url }}" class="btn" target="_blank">Download Invoice PDF</a>
        @endif
        <a href="{{ url('/orders/' . $order->id) }}" class="btn" target="_blank">View Order Online</a>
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
        <p>Thank you for choosing {{ $company_name }}!</p>
        <p><small>If you have any questions, please contact our customer support.</small></p>
    </div>
</body>
</html> 