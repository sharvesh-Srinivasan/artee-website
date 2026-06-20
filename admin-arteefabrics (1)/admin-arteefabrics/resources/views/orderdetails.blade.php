@include('header')
<!-- AdminLTE & FontAwesome CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css">
<!-- Content Wrapper -->
<div class="">

  <!-- Breadcrumb -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Order Details</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
            <li class="breadcrumb-item active">Order #{{ $order->id }}</li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <!-- Main Content -->
  <section class="content">
    <div class="container-fluid">

      <!-- Order Summary -->
      <div class="card">
        <div class="card-header bg-info">
          <h3 class="card-title">Order Summary</h3>
        </div>
        <div class="card-body">
          <div class="row">
            <!-- Customer Info -->
            <div class="col-md-6">
              <strong>Customer:</strong>
              <p>
                {{ $order?->address?->first_name . ' ' . $order?->address?->last_name }}<br>{{ $order?->address?->email }}<br>{{ $order?->address?->email }}
              </p>
            </div>
            <!-- Order Info -->
            <div class="col-md-6">
              <strong>Order Date:</strong> {{ $order->created_at->format('M d, Y') }}<br>
              <strong>Payment:</strong> Square<br>
              <strong>Status:</strong>
                <select id="order-status" class="form-control form-control-sm d-inline-block w-auto ml-2">
                    <option value="pending" {{ $order->order_status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="processing" {{ $order->order_status == 'processing' ? 'selected' : '' }}>Processing</option>
                    <option value="completed" {{ $order->order_status == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ $order->order_status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
                <button id="saved-status" class="btn btn-sm btn-primary ml-2">Save</button>
                <span id="status-msg" class="text-success ml-2" style="display:none;">Saved!</span>
            </div>
          </div>
        </div>
      </div>
      <!-- Products Table -->
      <div class="card">
        <div class="card-header bg-primary">
          <h3 class="card-title">Products</h3>
        </div>
        <div class="card-body p-0">
          <table class="table table-striped mb-0">
            <thead>
              <tr>
                <th>Product Name</th>
                <th>SKU</th>
                <th>Qty</th>
                <th>Unit Price</th>
                <th>Subtotal</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($order->orderDetails as $detail)
                <tr>
                  <td>{{ $detail->product->title }}</td>
                  <td>{{ $detail->product->sku }}</td>
                  <td>{{ $detail->quantity }}</td>
                  <td>${{ number_format($detail->price, 2) }}</td>
                  <td>${{ number_format($detail->total, 2) }}</td>
              </tr> @endforeach
            </tbody>
          </table>
        </div>
      </div>



      <!-- Totals -->
      <div class="row">
        <div class="col-md-6">
          <!-- Shipping Address (editable in Phase 6) -->
          <div class="card">
            <div class="card-header bg-secondary d-flex justify-content-between align-items-center">
              <h3 class="card-title">Shipping Address</h3>
              <button class="btn btn-sm btn-outline-light" data-toggle="modal" data-target="#editAddressModal">
                <i class="fas fa-edit"></i> Edit
              </button>
            </div>
            <div class="card-body" id="shipping-address-display">
              <p>
                {{ $order?->address?->first_name . ' ' . $order?->address?->last_name }}<br>{{ $order?->address?->city . ' ' . $order?->address?->street }}<br>{{ $order?->address?->state }}
                <br>{{ $order?->address?->postal_code }}
              </p>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <!-- Totals -->
          <div class="card">
            <div class="card-header bg-warning">
              <h3 class="card-title">Order Totals</h3>
            </div>
            <div class="card-body">
              <table class="table table-sm">
                <tr>
                  <th>Subtotal</th>
                  <td>${{ number_format($order->total_amount, 2) }}</td>
                </tr>
                <tr>
                  <th>Discount <small class="text-muted">
                      @if ($order->coupon)
                        ({{ $order->coupon->code }} -
                        {{ $order->coupon->discount_value }}{{ $order->coupon->discount_type == 'percent' ? '%' : '$' }})
                      @endif
                    </small></th>
                  <td class="text-danger">- ${{ number_format($order->discount, 2) }}</td>
                </tr>
                <tr>
                  <th>Tax <small class="text-muted">
                      @if ($order->tax)
                        ({{ $order->tax->tax }}%)
                      @endif
                    </small></th>
                  <td>${{ number_format($order->tax_amount, 2) }}</td>
                </tr>
                <tr>
                  <th>Shipping</th>
                  <td>${{ number_format($order->shipping_amount, 2) }}</td>
                </tr>
                <tr>
                  <th><strong>Grand Total</strong></th>
                  <td><strong>${{ number_format($order->final_amount, 2) }}</strong></td>
                </tr>
              </table>
            </div>
          </div>

        </div>
      </div>
      <!-- Timeline -->


      <!-- Shipping & Tracking Section -->
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h3 class="card-title">Shipping & Tracking Information</h3>
          @if ($order->orderTracking)
            <button type="button" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#editShippingModal">
              <i class="fas fa-edit"></i> Edit
            </button>
          @endif
        </div>
        <div class="card-body">
          @if ($order->orderTracking)
            <div class="row">
              <div class="col-md-6"><strong>Shipping Method:</strong> {{ $order->orderTracking->shipping_method }}</div>
              <div class="col-md-6"><strong>Carrier:</strong> {{ $order->orderTracking->carrier }}</div>
              <div class="col-md-6"><strong>Tracking Number:</strong> {{ $order->orderTracking->tracking_number }}</div>
              <div class="col-md-6">
                <strong>Tracking Link:</strong>
                <a href="{{ $order->orderTracking->tracking_link }}" target="_blank">Track Package</a>
              </div>
              <div class="col-md-6"><strong>Shipping Status:</strong> @php
                $status = $order->orderTracking->shipping_status ?? 'pending';

                switch ($status) {
                  case 'pending':
                    $badgeClass = 'badge-secondary';
                    break;
                  case 'shipped':
                    $badgeClass = 'badge-primary';
                    break;
                  case 'in-transit':
                    $badgeClass = 'badge-info';
                    break;
                  case 'delivered':
                    $badgeClass = 'badge-success';
                    break;
                  default:
                    $badgeClass = 'badge-dark';
                    break;
                }
              @endphp

                <span class="badge {{ $badgeClass }}">{{ ucfirst($status) }}</span>

              </div>
              <div class="col-md-6"><strong>Shipping Date:</strong> {{ $order->orderTracking->shipping_date }}</div>
              <div class="col-md-6"><strong>Estimated Delivery:</strong> {{ $order->orderTracking->estimated_delivery }}
              </div>
            </div>
          @else
            <button type="button" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#editShippingModal">
              Create Shipping & Tracking Info
            </button>
          @endif
        </div>
      </div>

      <!-- Edit Shipping Modal -->
      <div class="modal fade" id="editShippingModal" tabindex="-1" role="dialog"
        aria-labelledby="editShippingModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
          @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
              {{ session('success') }}
              <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
          @endif

          @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
              <ul class="mb-0">
                @foreach($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
              <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
          @endif
          <form action="{{ route('admin.orders.tracking.storeOrUpdate', $order->id) }}" method="POST"
            class="modal-content">
            @csrf
            <div class="modal-header">
              <h5 class="modal-title">Shipping & Tracking Info</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <div class="row">
                <div class="form-group col-md-6">
                  <label>Shipping Method</label>
                  <input type="text" class="form-control" name="shipping_method"
                    value="{{ $order?->orderTracking?->shipping_method }}">
                </div>

                <div class="form-group col-md-6">
                  <label>Carrier</label>
                  <input type="text" class="form-control" name="carrier"
                    value="{{ old('carrier', $order->orderTracking->carrier ?? '') }}">
                </div>

                <div class="form-group col-md-6">
                  <label>Tracking Number</label>
                  <input type="text" class="form-control" name="tracking_number"
                    value="{{ old('tracking_number', $order->orderTracking->tracking_number ?? '') }}">
                </div>

                <div class="form-group col-md-6">
                  <label>Tracking Link</label>
                  <input type="text" class="form-control" name="tracking_link"
                    value="{{ old('tracking_link', $order->orderTracking->tracking_link ?? '') }}">
                </div>

                <div class="form-group col-md-6">
                  <label>Shipping Status</label>
                  <select class="form-control" name="shipping_status">
                    <option value="">Please Select</option>
                    <option value="pending" {{ old('shipping_status', $order->orderTracking->shipping_status ?? '') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="shipped" {{ old('shipping_status', $order->orderTracking->shipping_status ?? '') == 'shipped' ? 'selected' : '' }}>Shipped</option>
                    <option value="in-transit" {{ old('shipping_status', $order->orderTracking->shipping_status ?? '') == 'in-transit' ? 'selected' : '' }}>In Transit</option>
                    <option value="delivered" {{ old('shipping_status', $order->orderTracking->shipping_status ?? '') == 'delivered' ? 'selected' : '' }}>Delivered</option>
                  </select>
                </div>

                <div class="form-group col-md-6">
                  <label>Shipping Date</label>
                  <input type="date" class="form-control" name="shipping_date"
                    value="{{ old('shipping_date', $order->orderTracking->shipping_date ?? '') }}">
                </div>

                <div class="form-group col-md-6">
                  <label>Estimated Delivery</label>
                  <input type="date" class="form-control" name="estimated_delivery"
                    value="{{ old('estimated_delivery', $order->orderTracking->estimated_delivery ?? '') }}">
                </div>

              </div>
            </div>
            <div class="modal-footer">
              <button type="submit" class="btn btn-primary">Save Changes</button>
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
            </div>
          </form>
        </div>
      </div>



      <!-- Internal Notes -->
      <div class="card">
        <div class="card-header bg-light">
          <h3 class="card-title">Internal Admin Notes</h3>
        </div>
        <div class="card-body">
          <form action="{{ route('admin.orders.note', $order->id) }}" method="POST">
            @csrf
            <div class="form-group">
              <label for="adminNote">Note</label>
              <textarea id="adminNote" name="admin_note" class="form-control" rows="4"
                placeholder="Write your internal comment here...">{{ $order->admin_note }}</textarea>
              @error('admin_note')
                <span class="text-danger">{{ $message }}</span>
              @enderror
            </div>
            <button type="submit" class="btn btn-primary btn-sm">Save Note</button>
            <span id="note-saved-msg" class="text-success ml-2" style="display: none;">Note saved!</span>
          </form>
        </div>
      </div>

      <!-- Discount Info -->
      <div class="card">
        <div class="card-header bg-light">
          <h3 class="card-title">Discount & Coupon</h3>
        </div>
        <div class="card-body">
          @if ($order->coupon)
                  <p><strong>Coupon Code:</strong> <span class="badge badge-info">
                      {{ $order->coupon->code }}
                    </span></p>
                  <p>
                    <strong>Discount Type:</strong>
                    {{ $order->coupon->discount_type == 'percent'
            ? 'Percentage ' . $order->coupon->discount_value . '%'
            : 'Fixed ' . $order->coupon->discount_value . '$' }}
                  </p>

                  <p><strong>Discount Amount:</strong> {{ number_format($order->coupon->discount_value, 2) }}</p>
                  <p><strong>Final Total After Discount:</strong> <strong>${{ number_format($order->discount, 2) }}</strong>
                  </p>
          @endif
        </div>
      </div>
      <div class="card">
        <div class="card-header bg-light">
          <h3 class="card-title">Order Timeline</h3>
        </div>
        <div class="card-body">
          <div class="timeline">

            @foreach($order->orderTrackingLog as $log)
              <!-- Time Label -->
              <div class="time-label">
                <span class="bg-primary">{{ $log->created_at->format('d M Y') }}</span>
              </div>

              <!-- Timeline Item -->
              <div>
                @php
                  $icons = [
                    'pending' => ['icon' => 'fas fa-hourglass-start', 'bg' => 'bg-secondary'],
                    'shipped' => ['icon' => 'fas fa-truck', 'bg' => 'bg-warning'],
                    'in-transit' => ['icon' => 'fas fa-shipping-fast', 'bg' => 'bg-info'],
                    'delivered' => ['icon' => 'fas fa-check-circle', 'bg' => 'bg-success'],
                  ];
                  $current = $icons[$log->status] ?? ['icon' => 'fas fa-clock', 'bg' => 'bg-gray'];
                @endphp

                <i class="{{ $current['icon'] }} {{ $current['bg'] }}"></i>
                <div class="timeline-item">
                  <span class="time">
                    <i class="far fa-clock"></i> {{ $log->created_at->format('h:i A') }}
                  </span>
                  <h3 class="timeline-header">
                    {{ ucfirst($log->status) }}
                  </h3>
                </div>
              </div>
            @endforeach

            <!-- End of Timeline -->
            <div>
              <i class="fas fa-clock bg-gray"></i>
            </div>
          </div>

        </div>
      </div>

      <!-- Order Actions -->
      <div class="card">
        <div class="card-header bg-light">
          <h3 class="card-title">Order Actions</h3>
        </div>
        <div class="card-body">
          <button class="btn btn-danger btn-sm mr-2" {{ $order->order_status == 'cancelled' ? 'disabled' : '' }} data-toggle="modal" data-target="#cancelModal">
            <i class="fas fa-times-circle"></i> Cancel Order
          </button>
          <button class="btn btn-warning btn-sm" {{ $order->payment_status == 'refunded' ? 'disabled' : '' }} data-toggle="modal" data-target="#refundModal">
            <i class="fas fa-undo"></i> Issue Refund
          </button>
        </div>
      </div>

    </div><!-- container-fluid -->
  </section>
</div><!-- content-wrapper -->
</div><!-- wrapper -->
<!-- Modals -->
<div class="modal fade" id="cancelModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-danger">
        <h5 class="modal-title">Cancel Order</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">Are you sure you want to cancel this order?</div>
      <div class="modal-footer">
        <button class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
        <button class="btn btn-danger btn-sm" id="cancel-order" data-id="{{ $order->id }}">
            Yes, Cancel
        </button>

        <span id="cancel-msg" class="text-success ml-2" style="display:none;">Order Cancelled!</span>

      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="refundModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-warning">
        <h5 class="modal-title">Issue Refund</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">Are you sure you want to refund this order?</div>
      <div class="modal-footer">
        <button class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
        <button class="btn btn-warning btn-sm" id="refund-order" data-id="{{ $transaction->id }}">
            Yes, Refund
        </button>
        <span id="refund-msg" class="text-success ml-2" style="display:none;">Refund Initiated!</span>

      </div>
    </div>
  </div>
</div>

<!-- Edit Address Modal -->
<div class="modal fade" id="editAddressModal" tabindex="-1">
  <div class="modal-dialog">
    @if(session('success'))
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
    @endif

    @if ($errors->any())
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <ul class="mb-0">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
    @endif

    <form id="" action="{{ route('admin.users.updateAddress', $order?->address?->id) }}" method="POST">
      @csrf
      <div class="modal-content">
        <div class="modal-header bg-secondary">
          <h5 class="modal-title">Edit Shipping Address</h5>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>

        <div class="modal-body">
          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="edit-first_name" class="form-label">First Name</label>
              <input type="text" class="form-control" id="edit-first_name" name="first_name"
                value="{{ $order?->address?->first_name }}">
            </div>
            <div class="col-md-6 mb-3">
              <label for="edit-last_name" class="form-label">Last Name</label>
              <input type="text" class="form-control" id="edit-last_name" name="last_name"
                value="{{ $order?->address?->last_name }}">
            </div>
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="edit-phone" class="form-label">Phone</label>
              <input type="text" class="form-control" id="edit-phone" name="phone"
                value="{{ $order?->address?->phone }}">
            </div>
            <div class="col-md-6 mb-3">
              <label for="edit-email" class="form-label">Email</label>
              <input type="text" class="form-control" id="edit-email" name="email"
                value="{{ $order?->address?->email }}">
            </div>
          </div>

          <div class="row">
            <div class="col-12 mb-3">
              <label for="edit-street" class="form-label">Street</label>
              <input type="text" class="form-control" id="edit-street" name="street"
                value="{{ $order?->address?->street }}">
            </div>
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="edit-city" class="form-label">City</label>
              <input type="text" class="form-control" id="edit-city" name="city" value="{{ $order?->address?->city }}">
            </div>
            <div class="col-md-6 mb-3">
              <label for="edit-state" class="form-label">State</label>
              <input type="text" class="form-control" id="edit-state" name="state"
                value="{{ $order?->address?->state }}" disabled>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="edit-zip" class="form-label">Postal Code</label>
              <input type="text" class="form-control" id="edit-zip" name="postal_code"
                value="{{ $order?->address?->postal_code }}">
            </div>
            <div class="col-md-6 mb-3">
              <label for="edit-note" class="form-label">Note</label>
              <textarea class="form-control" id="edit-note" name="note">{{ $order?->address?->note }}</textarea>
            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button class="btn btn-secondary btn-sm" data-dismiss="modal" type="button">Cancel</button>
          <button class="btn btn-primary btn-sm" type="submit">Save Address</button>
        </div>
      </div>
    </form>

  </div>
</div>


<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/jquery/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<!-- Bootstrap 4 & jQuery (already in AdminLTE by default) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

@if ($errors->any() || session('showTrackingModal'))
  <script>
    document.addEventListener("DOMContentLoaded", function () {
      $('#editShippingModal').modal('show');
    });
  </script>
@endif


@if ($errors->any() || session('showEditAddressModal'))
  <script>
    document.addEventListener("DOMContentLoaded", function () {
      $('#editAddressModal').modal('show');
    });
  </script>
@endif

<script>

$(document).ready(function () {
      $('#refund-order').on('click', function(e) {
        e.preventDefault();

        let $btn = $(this);
        let transactionId = $btn.data('id');

        if (!confirm("Are you sure you want to refund this order?")) {
            return;
        }

        $btn.prop('disabled', true).text('Refunding...');

        // Use Laravel route() helper
        let url = "{{ route('admin.refunds.store', ':id') }}";
        url = url.replace(':id', transactionId);

        $.ajax({
            url: url,
            type: 'POST',
            data: {
                _token: "{{ csrf_token() }}"
            },
            success: function(response) {
                if (response.success) {
                    $('#refund-msg').fadeIn().delay(2000).fadeOut();
                    $btn.text('Refunded').prop('disabled', true);
                    // Optionally update payment_status on frontend
                    $('#payment-status').text('refunded');
                } else {
                    alert(response.message);
                    $btn.prop('disabled', false).text('Yes, Refund');
                }

                setInterval(function() {
                    location.reload();
                }, 2000); 
            },
            error: function() {
                alert('Error initiating refund!');
                $btn.prop('disabled', false).text('Yes, Refund');
            }
        });
    });

    $('#saved-status').on('click', function (e) {
        e.preventDefault();

        let $btn = $(this); // button reference
        let orderId = "{{ $order->id }}";
        let status = $('#order-status').val();

        $btn.prop('disabled', true).text('Saving...'); // disable + text change

        $.ajax({
            url: "{{ route('admin.orders.updateStatus', $order->id) }}",
            type: "PATCH",
            data: {
                order_status: status,
                _token: "{{ csrf_token() }}"
            },
            success: function (response) {
                if (response.success) {
                    $('#status-msg').fadeIn().delay(2000).fadeOut();
                }

                setInterval(function() {
                    location.reload();
                }, 2000); // 2000 milliseconds = 2 seconds
            },
            error: function () {
                alert("Error updating status!");
            },
            complete: function () {
                // success ya error dono me button wapas enable
                $btn.prop('disabled', false).text('Save');
            }
        });
    });

        $('#cancel-order').on('click', function (e) {
        e.preventDefault();

        let orderId = $(this).data('id');
        let $btn = $(this);

        if (!confirm("Are you sure you want to cancel this order?")) {
            return;
        }

        $btn.prop('disabled', true).text('Cancelling...');

        $.ajax({
            url: "/admin/orders/" + orderId + "/status",
            type: "PATCH",
            data: {
                order_status: "cancelled",
                _token: "{{ csrf_token() }}"
            },
            success: function (response) {
                if (response.success) {
                    $('#cancel-msg').fadeIn().delay(2000).fadeOut();
                }
                setInterval(function() {
                    location.reload();
                }, 2000); // 2000 milliseconds = 2 seconds
            },
            error: function () {
                alert("Error cancelling order!");
            },
            complete: function () {
                $btn.prop('disabled', false).text('Yes, Cancel');
            }
        });
    });
});

  document.getElementById('save-status').addEventListener('click', function () {
    const status = document.getElementById('order-status').value;
    document.getElementById('status-msg').textContent = 'Saved as ' + status + '!';
    document.getElementById('status-msg').style.display = 'inline';
    setTimeout(() => document.getElementById('status-msg').style.display = 'none', 3000);
  });

  function cancelOrder() {
    $('#cancelModal').modal('hide');
    alert("Order has been marked as cancelled.");
  }

  function issueRefund() {
    $('#refundModal').modal('hide');
    alert("Refund has been issued.");
  }

  function saveNote() {
    const note = document.getElementById('adminNote').value;
    document.getElementById('note-saved-msg').style.display = 'inline';
    setTimeout(() => document.getElementById('note-saved-msg').style.display = 'none', 3000);
  }

  document.getElementById('editAddressForm').addEventListener('submit', function (e) {
    e.preventDefault();
    const name = document.getElementById('edit-name').value;
    const street = document.getElementById('edit-street').value;
    const city = document.getElementById('edit-city').value;
    const statezip = document.getElementById('edit-statezip').value;
    const country = document.getElementById('edit-country').value;
    const updatedHTML = `<p>${name}<br>${street}<br>${city}, ${statezip}<br>${country}</p>`;
    document.getElementById('shipping-address-display').innerHTML = updatedHTML;
    $('#editAddressModal').modal('hide');
  });

</script>
@include('footer')