<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Square\SquareClient;
use Square\Checkout\PaymentLinks\Requests\CreatePaymentLinkRequest;
use Square\Types\QuickPay;
use Square\Types\Money;
use Square\Types\Currency;
use Square\Environments;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Order;
use App\Models\Transaction;
use App\Services\InvoicePdfService;
use App\Services\InvoiceEmailService;
use Illuminate\Validation\ValidationException;

class SquarePaymentController extends Controller
{
    protected $invoicePdfService;
    protected $invoiceEmailService;

    public function __construct(InvoicePdfService $invoicePdfService, InvoiceEmailService $invoiceEmailService)
    {
        $this->invoicePdfService = $invoicePdfService;
        $this->invoiceEmailService = $invoiceEmailService;
    }

    /**
     * Create Square payment link and pending transaction
     */
    public function pay(Request $request)
    {
        try {
            $request->validate([
                'amount' => 'required|numeric|min:1',
                'order_id' => 'required|exists:orders,id',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        }

        $order = Order::findOrFail($request->order_id);

        // Verify amount
        if ($order->final_amount != $request->amount) {
            return response()->json([
                'success' => false,
                'message' => 'Amount does not match order total',
            ], 422);
        }

        $accessToken = config('services.square.access_token');
        $locationId = config('services.square.location_id');
        $environment = config('services.square.environment', 'sandbox'); // 'sandbox' or 'production'

        $client = new SquareClient(
            token: $accessToken,
            options: [
                'baseUrl' => $environment === 'sandbox' ? Environments::Sandbox->value : Environments::Production->value
            ]
        );

        try {
            $response = $client->checkout->paymentLinks->create(
                new CreatePaymentLinkRequest([
                    'idempotencyKey' => uniqid(),
                    'quickPay' => new QuickPay([
                        'name' => 'Place Order',
                        'priceMoney' => new Money([
                            'amount' => $request->amount * 100,
                            'currency' => Currency::Usd->value,
                        ]),
                        'locationId' => $locationId,
                    ]),
                    'note' => 'Order ID: ' . $order->id,
                    'redirectUrl' => config('app.frontend_url') . '/payment/success?order_id=' . $order->id,
                    'orderId' => 'order_' . $order->id,
                ]),
            );

            $response = json_decode(json_encode($response, true), true);

            // make sure keys exist before accessing
            $paymentLink = $response['payment_link']['url'] ?? null;
            $paymentLinkId = $response['payment_link']['id'] ?? null;
            $squareOrderId = $response['payment_link']['order_id'] ?? null;

            // Update order with Square payment link
            $order->update([
                'square_order_id' => $squareOrderId,
                'square_payment_link' => $paymentLink,
                'square_payment_link_id' => $paymentLinkId,
                'payment_status' => 'pending',
            ]);

            // ✅ Create pending transaction (use payment link id as temporary reference if available)
            Transaction::updateOrCreate(
                [
                    'transaction_reference' => $paymentLinkId ?? ('link_' . $order->id),
                ],
                [
                    'order_id' => $order->id,
                    'user_id' => $order->user_id,
                    'amount' => $order->final_amount,
                    'payment_method' => 'square',
                    'payment_status' => 'pending',
                    'response' => json_encode($response),
                ]
            );

            // Prepare sandbox-specific test-card info (ONLY include in response if sandbox)
            $isSandbox = ($environment === 'sandbox');
            $sandboxInfo = null;
            if ($isSandbox) {
                // These are common Square sandbox test card details — frontend developer can use them to test UI.
                // IMPORTANT: Do NOT use these in production. These are for test/dev environments only.
                $sandboxInfo = [
                    'note' => 'Use these test card details only in Square sandbox checkout (do NOT send card details to your server).',
                    'test_card' => [
                        'card_number' => '4111111111111111',
                        'cvv' => '111',
                        'expiration_month' => '12',
                        'expiration_year' => date('Y') + 1, // next year for safety
                    ],
                ];
            }

            $result = [
                'success' => true,
                'payment_link' => $paymentLink,
                'order_id' => $order->id,
                'amount' => $request->amount,
                'is_sandbox' => $isSandbox,
            ];

            if ($isSandbox) {
                $result['sandbox_info'] = $sandboxInfo;
            }

            return response()->json($result);
        } catch (\Exception $e) {
            Log::error('Square pay error: ' . $e->getMessage(), [
                'order_id' => $order->id ?? null,
                'exception' => $e,
            ]);

            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Square Webhook
     */
    public function webhook(Request $request)
    {
        try {
            $event = $request->input('type');
            $data = $request->input('data.object');

            if ($event === 'payment.updated' && isset($data['payment'])) {
                $payment = $data['payment'];
                $paymentId = $payment['id'];
                $status = $payment['status'];
                $amount = $payment['total_money']['amount'] / 100;
                $currency = $payment['total_money']['currency'];
                $orderId = $payment['order_id'] ?? null;
                $receiptUrl = $payment['receipt_url'] ?? null;

                $extractedOrderId = null;
                if ($orderId && strpos($orderId, 'order_') === 0) {
                    $extractedOrderId = (int) str_replace('order_', '', $orderId);
                }

                if ($status === 'COMPLETED') {
                    $this->handleCompletedPayment($paymentId, $amount, $currency, $orderId, $receiptUrl, $payment, $extractedOrderId);
                } elseif ($status === 'FAILED') {
                    $this->handleFailedPayment($paymentId, $orderId, $extractedOrderId);
                } elseif ($status === 'CANCELED') {
                    $this->handleCancelledPayment($paymentId, $orderId, $extractedOrderId);
                }
            }

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Handle completed payment
     */
    private function handleCompletedPayment($paymentId, $amount, $currency, $orderId, $receiptUrl, $paymentData, $extractedOrderId = null)
    {
        DB::beginTransaction();

        try {
            $order = Order::where('square_order_id', $orderId)->first();

            if ($order) {
                $order->update([
                    'payment_status' => 'paid',
                    'payment_method' => 'square',
                    'square_payment_id' => $paymentId,
                    'square_order_id' => $orderId,
                    'receipt_url' => $receiptUrl,
                    'order_status' => 'processing',
                ]);

                // ✅ Update pending transaction
                // Prefer matching by order_id; you may refine this to match by transaction_reference if needed
                $transaction = Transaction::where('order_id', $order->id)->first();
                if ($transaction) {
                    $transaction->update([
                        'payment_status' => 'completed',
                        'transaction_reference' => $paymentId,
                        'response' => json_encode($paymentData),
                    ]);
                } else {
                    Transaction::create([
                        'order_id' => $order->id,
                        'user_id' => $order->user_id,
                        'amount' => $amount,
                        'payment_method' => 'square',
                        'payment_status' => 'completed',
                        'transaction_reference' => $paymentId,
                        'response' => json_encode($paymentData),
                    ]);
                }

                $this->generateAndSendInvoice($order);
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Handle failed payment
     */
    private function handleFailedPayment($paymentId, $orderId, $extractedOrderId = null)
    {
        try {
            $order = $extractedOrderId ? Order::find($extractedOrderId) : Order::where('square_order_id', $orderId)->first();

            if ($order) {
                $order->update([
                    'payment_status' => 'failed',
                    'square_payment_id' => $paymentId,
                ]);

                $transaction = Transaction::where('order_id', $order->id)->first();
                if ($transaction) {
                    $transaction->update([
                        'payment_status' => 'failed',
                        'transaction_reference' => $paymentId,
                    ]);
                } else {
                    Transaction::create([
                        'order_id' => $order->id,
                        'user_id' => $order->user_id,
                        'amount' => $order->final_amount,
                        'payment_method' => 'square',
                        'payment_status' => 'failed',
                        'transaction_reference' => $paymentId,
                    ]);
                }
            }
        } catch (\Exception $e) {
            Log::error("Error processing failed payment", ['payment_id' => $paymentId, 'error' => $e->getMessage()]);
        }
    }

    /**
     * Handle cancelled payment
     */
    private function handleCancelledPayment($paymentId, $orderId, $extractedOrderId = null)
    {
        try {
            $order = $extractedOrderId ? Order::find($extractedOrderId) : Order::where('square_order_id', $orderId)->first();

            if ($order) {
                $order->update([
                    'payment_status' => 'cancelled',
                    'square_payment_id' => $paymentId,
                ]);

                $transaction = Transaction::where('order_id', $order->id)->first();
                if ($transaction) {
                    $transaction->update([
                        'payment_status' => 'cancelled',
                        'transaction_reference' => $paymentId,
                    ]);
                } else {
                    Transaction::create([
                        'order_id' => $order->id,
                        'user_id' => $order->user_id,
                        'amount' => $order->final_amount,
                        'payment_method' => 'square',
                        'payment_status' => 'cancelled',
                        'transaction_reference' => $paymentId,
                    ]);
                }
            }
        } catch (\Exception $e) {
            Log::error("Error processing cancelled payment", ['payment_id' => $paymentId, 'error' => $e->getMessage()]);
        }
    }

    /**
     * Generate invoice PDF and email
     */
    private function generateAndSendInvoice(Order $order): array
    {
        $result = [
            'invoice_generated' => false,
            'invoice_sent' => false,
            'invoice_url' => null,
            'email_sent' => false
        ];

        try {
            $order->load(['user', 'address', 'orderDetails.product']);

            $pdfResult = $this->invoicePdfService->generateInvoicePdf($order);

            if ($pdfResult['success']) {
                $result['invoice_generated'] = true;
                $result['invoice_url'] = $pdfResult['invoice_url'];

                $emailResult = $this->invoiceEmailService->sendInvoiceEmail($order);

                if ($emailResult['success']) {
                    $result['invoice_sent'] = true;
                    $result['email_sent'] = true;
                }
            }
        } catch (\Exception $e) {
            Log::error("Error in invoice generation and email process", [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }

        return $result;
    }
}
