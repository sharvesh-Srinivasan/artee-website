@extends('layouts.app')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3">Abondon</h1>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>User</th>
                        <th>IP</th>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Price</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($abondanes as $index => $abondane)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $abondane->user ? $abondane->user->username : 'Guest' }}</td>
                            <td>{{ $abondane->ip_address }}</td>
                            <td>{{ $abondane->product ? $abondane->product->title : 'N/A' }}</td>
                            <td>{{ $abondane->quantity }}</td>
                            <td>${{ number_format($abondane->total_price , 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No abondon records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-3">
                {{ $abondanes->links() }}
            </div>
        </div>
    </div>
</div>
@endsection