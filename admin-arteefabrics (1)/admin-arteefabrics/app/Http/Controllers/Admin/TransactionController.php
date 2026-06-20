<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\DataTables\TransactionDataTable;
use App\Models\Order;
use App\Models\Transaction;
use App\Models\Refund;
use Square\SquareClient;
use Square\Environments;
use Square\Types\Money;
use Square\Types\Currency;
use Square\Refunds\Requests\RefundPaymentRequest;

class TransactionController extends Controller
{
    public function index(TransactionDataTable $dataTable)
    {
        return $dataTable->render('admin.transactions.index');
    }

    public function show($id)
    {
        $transaction = Transaction::with(['order', 'user'])->findOrFail($id);
        return view('admin.transactions.show', compact('transaction'));
    }

    public function store($transactionId)
    {
        $transaction = Transaction::findOrFail($transactionId);

        if ($transaction->payment_status !== 'completed') {
            return response()->json(['success' => false, 'message' => 'Only completed transactions can be refunded.']);
        }

        $accessToken = config('services.square.access_token');
        $environment = config('services.square.environment', 'sandbox');

        $client = new SquareClient(
            token: $accessToken,
            options: [
                'baseUrl' => $environment === 'sandbox'
                    ? Environments::Sandbox->value
                    : Environments::Production->value,
            ]
        );

        $amountCents = (int) ($transaction->amount * 100);

        $money = new Money([
            'amount' => $amountCents,
            'currency' => Currency::Usd->value,
        ]);

        $idempotencyKey = uniqid('refund_', true);

        $refundRequest = new RefundPaymentRequest([
            'idempotencyKey' => $idempotencyKey,
            'paymentId' => $transaction->transaction_reference,
            'amountMoney' => $money,
        ]);

        try {
            $response = $client->refunds->refundPayment($refundRequest);
            $response = json_decode(json_encode($response, true), true);

            if (isset($response['refund'])) {
                Refund::create([
                    'transaction_id' => $transaction->id,
                    'user_id' => auth()->id(),
                    'amount' => $transaction->amount,
                    'refund_method' => $transaction->payment_method,
                    'refund_status' => strtolower($response['refund']['status']),
                    'refund_reference' => $response['refund']['id'],
                    'response' => $response,
                ]);

                // Update order payment status to refunded
                $order = Order::find($transaction->order_id);
                if ($order) {
                    $order->payment_status = 'refunded';
                    $order->save();
                }

                return response()->json(['success' => true, 'message' => 'Refund initiated successfully.']);
            }

            return response()->json(['success' => false, 'message' => 'Refund failed: ' . json_encode($response)]);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Refund error: ' . $e->getMessage()]);
        }

    }
}
