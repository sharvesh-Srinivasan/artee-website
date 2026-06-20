@extends('layouts.app')
@section('title', 'Transaction Details')
@section('content')
<div class="container py-4">
    <div class="mb-4">
        <a href="{{ route('admin.transactions.index') }}" class="btn btn-secondary btn-sm">&larr; Back to Transactions</a>
    </div>
    <div class="card shadow-sm rounded-4">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Transaction #{{ $transaction->id }}</h4>
        </div>
        <div class="card-body">
            {{-- @if($transaction->payment_status === 'completed')
                <form action="{{ route('admin.refunds.store', $transaction->id) }}" method="POST" class="mt-3">
                    @csrf
                    <button type="submit" class="btn btn-danger">Refund</button>
                </form>
            @endif --}}

            <dl class="row mb-0">
                <dt class="col-sm-3">Order</dt>
                <dd class="col-sm-9">@if($transaction->order_id)<a href="{{ route('admin.orders.getOrderDetails', $transaction->order_id) }}">#{{ $transaction->order_id }}</a>@else - @endif</dd>

                <dt class="col-sm-3">User</dt>
                <dd class="col-sm-9">{{ $transaction->user ? $transaction->user->email : '-' }}</dd>

                <dt class="col-sm-3">Amount</dt>
                <dd class="col-sm-9">${{ number_format($transaction->amount, 2) }}</dd>

                <dt class="col-sm-3">Payment Method</dt>
                <dd class="col-sm-9">{{ ucfirst($transaction->payment_method) }}</dd>

                <dt class="col-sm-3">Status</dt>
                <dd class="col-sm-9">{{ ucfirst($transaction->payment_status) }}</dd>

                <dt class="col-sm-3">Reference</dt>
                <dd class="col-sm-9">{{ $transaction->transaction_reference ?? '-' }}</dd>

                <dt class="col-sm-3">Created At</dt>
                <dd class="col-sm-9">{{ $transaction->created_at->format('Y-m-d H:i') }}</dd>

                <dt class="col-sm-3">Response</dt>
                <dd class="col-sm-9"><pre class="bg-light p-2 rounded">{{ json_encode($transaction->response, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre></dd>
            </dl>
        </div>
    </div>
</div>
@endsection 