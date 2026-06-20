@include('header')
<div class="container-fluid mt-4">
   <div class="row mb-3">
      <div class="col">
         <h1 class="h3">Order List</h1>
         <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
               <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
               <li class="breadcrumb-item active" aria-current="page">Order List</li>
            </ol>
         </nav>
      </div>
   </div>
   <div class="card shadow-sm rounded-4">
      
       <div class="card mb-4">
        <div class="card-header bg-success text-white">
            <h5>Order Details - #{{ $order->id }}</h5>
        </div>
        <div class="card-body">
            <p><strong>Status:</strong> {{ ucfirst($order->order_status) }}</p>
            <p><strong>Payment Status:</strong> {{ $order->payment_status == 1 ? 'Paid' : 'Unpaid' }}</p>
            <p><strong>Payment Method:</strong> {{ strtoupper($order->payment_method) }}</p>
            <p><strong>Created At:</strong> {{ \Carbon\Carbon::parse($order->created_at)->format('F j, Y, g:i A') }}</p>

            <hr>

            <p><strong>Total Amount:</strong> ${{ number_format($order->total_amount, 2) }}</p>
            <p><strong>Discount:</strong> ${{ number_format($order->discount, 2) }}</p>
            <p><strong>Final Amount:</strong> ${{ number_format($order->final_amount, 2) }}</p>

            <hr>

            <p><strong>Shipping Address:</strong></p>
            <p>{{ $order->street }}, {{ $order->city }}, {{ $order->state }} - {{ $order->postal_code }}</p>
        </div>
    </div>

    {{-- Items Card --}}
    <div class="card">
        <div class="card-header bg-secondary text-white">
            <h5>Items in this Order</h5>
        </div>
        <div class="card-body">
            <div class="row">
                @foreach ($items as $item)
                    <div class="col-md-6 mb-3">
                        <div class="card h-100">
                            <img src="{{ $item->img_src }}" class="card-img-top" style="height: 200px; object-fit: cover;" alt="{{ $item->product_name }}">
                            <div class="card-body">
                                <h5 class="card-title">{{ $item->product_name }}</h5>
                                <p class="card-text"><strong>Quantity:</strong> {{ $item->quantity }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
   </div>
</div>

@include('footer')