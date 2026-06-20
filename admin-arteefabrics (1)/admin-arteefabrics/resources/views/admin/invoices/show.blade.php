@include('../header')

<div class="container-fluid py-4" id="invoice">
    <div class="row">
        <div class="col-12">
            <div class="invoice p-3 mb-3 bg-white rounded-4 shadow">
                <!-- Title row -->
                <div class="row">
                    <div class="col-12 d-flex justify-content-between align-items-center mb-4">
                        <h4>
                            <img src="{{ config('app.company_logo', '/logo.png') }}" alt="{{ config('app.name', 'Company') }} Logo" style="height:40px;vertical-align:middle;"> <span class="ms-2">{{ config('app.name', 'Company') }}</span>
                            <small class="float-end d-block d-md-inline ms-3">Date: {{ $order->created_at ? $order->created_at->format('m/d/Y') : '-' }}</small>
                        </h4>
                    </div>
                </div>
                <!-- Info row -->
                <div class="row invoice-info mb-4">
                    <div class="col-sm-4 invoice-col">
                        From
                        <address>
                            <strong>{{ config('app.company_name', config('app.name', 'Company')) }}</strong><br>
                            {{ config('app.company_address', '-') }}<br>
                            Phone: {{ config('app.company_phone', '-') }}<br>
                            Email: {{ config('mail.from.address', '-') }}
                        </address>
                    </div>
                    <div class="col-sm-4 invoice-col">
                        To
                        <address>
                            <strong>{{ $order->user->username ?? '-' }}</strong><br>
                            {{ $order->address->address ?? '-' }}<br>
                            {{ $order->address->city ?? '' }} {{ $order->address->state ?? '' }}<br>
                            {{ $order->address->country ?? '' }}<br>
                            Phone: {{ $order->address->phone ?? $order->user->phone ?? '-' }}<br>
                            Email: {{ $order->user->email ?? '-' }}
                        </address>
                    </div>
                    <div class="col-sm-4 invoice-col">
                        <b>Invoice #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</b><br>
                        <b>Order ID:</b> {{ $order->order_number ?? $order->id }}<br>
                        <b>Payment Due:</b> {{ $order->payment_due ?? ($order->created_at ? $order->created_at->addDays(7)->format('m/d/Y') : '-') }}<br>
                        <b>Account:</b> {{ $order->user->id ?? '-' }}
                    </div>
                </div>
                <!-- Table row -->
                <div class="row">
                    <div class="col-12 table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Qty</th>
                                    <th>Product</th>
                                    <th>Serial #</th>
                                    <th>Description</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->orderDetails as $item)
                                <tr>
                                    <td>{{ $item->quantity }}</td>
                                    <td>{{ $item->product->title ?? '-' }}</td>
                                    <td>{{ $item->product->sku ?? '-' }}</td>
                                    <td>{{ $item->product->big_description ?? '-' }}</td>
                                    <td>${{ number_format($item->price * $item->quantity, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- Payment methods and summary row -->
                <div class="row mt-4">
                    <div class="col-6">
                        <p class="lead">Payment Method:</p>
                        @if($order->payment_method)
                            <span class="badge bg-info">{{ ucfirst($order->payment_method) }}</span>
                            @if(strtolower($order->payment_method) == 'visa')
                                <img src="https://adminlte.io/themes/v3/dist/img/credit/visa.png" alt="Visa">
                            @elseif(strtolower($order->payment_method) == 'mastercard')
                                <img src="https://adminlte.io/themes/v3/dist/img/credit/mastercard.png" alt="Mastercard">
                            @elseif(strtolower($order->payment_method) == 'paypal')
                                <img src="https://adminlte.io/themes/v3/dist/img/credit/paypal2.png" alt="Paypal">
                            @elseif(strtolower($order->payment_method) == 'american express')
                                <img src="https://adminlte.io/themes/v3/dist/img/credit/american-express.png" alt="American Express">
                            @endif
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </div>
                    <div class="col-6">
                        <p class="lead text-end">Amount Due {{ $order->payment_due ?? ($order->created_at ? $order->created_at->addDays(7)->format('m/d/Y') : '-') }}</p>
                        <div class="table-responsive">
                            <table class="table">
                                <tr>
                                    <th style="width:50%">Subtotal:</th>
                                    <td>${{ number_format($order->subtotal ?? $order->orderDetails->sum(fn($d) => $d->price * $d->quantity), 2) }}</td>
                                </tr>
                                <tr>
                                    <th>Tax ({{ isset($order->tax_amount) && $order->subtotal ? number_format(($order->tax_amount / $order->subtotal) * 100, 1) : '0' }}%)</th>
                                    <td>${{ number_format($order->tax_amount ?? 0, 2) }}</td>
                                </tr>
                                <tr>
                                    <th>Shipping:</th>
                                    <td>${{ number_format($order->shipping_cost ?? 0, 2) }}</td>
                                </tr>
                                <tr>
                                    <th>Total:</th>
                                    <td>${{ number_format($order->total ?? $order->orderDetails->sum(fn($d) => $d->price * $d->quantity) + ($order->tax_amount ?? 0) + ($order->shipping_cost ?? 0), 2) }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
                <!-- Buttons row -->
                <div class="row no-print mt-4">
                    <div class="col-12 d-flex gap-2">
                        <button onclick="window.print()" class="btn btn-default"><i class="fas fa-print"></i> Print</button>
                        @if($order->invoice_url)
                            <a href="{{ $order->invoice_url }}" class="btn btn-primary float-end" target="_blank"><i class="fas fa-download"></i> Download PDF</a>
                        @else
                            <button class="btn btn-primary float-end" onclick="generateInvoice({{ $order->id }})"><i class="fas fa-download"></i> Generate PDF</button>
                        @endif
                    </div>
                </div>
                <!-- Footer -->
                <div class="row mt-5">
                    <div class="col-12 text-center text-muted small">
                        @if(config('app.version'))
                            <b>Version</b> {{ config('app.version') }}<br>
                        @endif
                        @if(config('app.company_name'))
                            <b>&copy; {{ date('Y') }} {{ config('app.company_name') }}. All rights reserved.</b>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('../footer') 