<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Exception;

class InvoiceEmailService
{
    /**
     * Send invoice email to customer
     *
     * @param Order $order
     
     * @return array
     */
    public function sendInvoiceEmail(Order $order): array
    {
        try {
            // Check if order has required address
            if (!$order->address) {
                return [
                    'success' => false,
                    'message' => 'Order is missing required shipping address.'
                ];
            }

            // Get customer email - either from user or from address (for guest orders)
            $customerEmail = null;
            $customerName = null;

            if ($order->user) {
                // Registered user order
                $customerEmail = $order->user->email;
                $customerName = $order->address->first_name . ' ' . $order->address->last_name;
            } else {
                // Guest order - get email from address
                $customerEmail = $order->address->email;
                $customerName = $order->address->first_name . ' ' . $order->address->last_name;
            }

            // Check if customer has email
            if (!$customerEmail) {
                return [
                    'success' => false,
                    'message' => 'Customer does not have a valid email address.'
                ];
            }

            // Prepare email data
            $emailData = $this->prepareEmailData($order);

            // Send email
            Mail::send('emails.invoice', $emailData, function ($message) use ($customerEmail, $customerName, $emailData, $order) {
                $message->to($customerEmail, $customerName)
                        ->subject($emailData['subject']);

                // Attach invoice PDF if available
                if ($order->invoice_url) {
                    $message->attach($order->invoice_url);
                }
            });

          
            return [
                'success' => true,
                'message' => 'Invoice email sent successfully to ' . $customerEmail,
                'order_id' => $order->id,
                'customer_email' => $customerEmail,
                'is_guest' => !$order->user
            ];

        } catch (Exception $e) {
            // Log the error
            Log::error('Failed to send invoice email', [
                'order_id' => $order->id,
                'customer_email' => $order->user ? $order->user->email : ($order->address ? $order->address->email : 'unknown'),
                'is_guest' => !$order->user,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
           
            return [
                'success' => false,
                'message' => 'Failed to send invoice email: ' . $e->getMessage(),
                'order_id' => $order->id
            ];
        }
    }

    /**
     * Prepare email data for invoice email
     *
     * @param Order $order
     * @return array
     */
    private function prepareEmailData(Order $order): array
    {
        $invoiceNumber = 'INV-' . date('Y', strtotime($order->created_at)) . '-' . str_pad($order->id, 3, '0', STR_PAD_LEFT);
        $orderNumber = '#' . $order->id;
        
        return [
            'subject' => 'Invoice #' . $invoiceNumber . ' - ' . config('app.name'),
            'invoice_number' => $invoiceNumber,
            'order_number' => $orderNumber,
            'order' => $order,
            'invoice_url' => $order->invoice_url,
            'customer_name' => $order->address->first_name . ' ' . $order->address->last_name,
            'order_date' => $order->created_at->format('M d, Y'),
            'total_amount' => number_format($order->final_amount, 2),
            'company_name' => config('app.name'),
            'company_email' => config('mail.from.address'),
            'company_phone' => config('app.phone', 'N/A'),
            'company_address' => config('app.address', 'N/A'),
        ];
    }

    /**
     * Send bulk invoice emails
     *
     * @param array $orderIds
     
     * @return array
     */
    public function sendBulkInvoiceEmails(array $orderIds): array
    {
        $results = [
            'total' => count($orderIds),
            'successful' => 0,
            'failed' => 0,
            'details' => []
        ];

        foreach ($orderIds as $orderId) {
            $order = Order::with(['user', 'address'])->find($orderId);
            
            if (!$order) {
                $results['failed']++;
                $results['details'][] = [
                    'order_id' => $orderId,
                    'success' => false,
                    'message' => 'Order not found'
                ];
                continue;
            }

            $result = $this->sendInvoiceEmail($order);
            
            if ($result['success']) {
                $results['successful']++;
            } else {
                $results['failed']++;
                // Log individual email failures
                Log::warning('Bulk invoice email failed for order', [
                    'order_id' => $orderId,
                    'error' => $result['message']
                ]);
            }
            
            $results['details'][] = $result;
        }

        return $results;
    }

    /**
     * Validate if order can receive invoice email
     *
     * @param Order $order
     * @return array
     */
    public function validateOrderForEmail(Order $order): array
    {
        $errors = [];

        if (!$order->address) {
            $errors[] = 'Order has no shipping address';
        }

        // Check for customer email - either from user or from address (for guest orders)
        $hasEmail = false;
        if ($order->user) {
            $hasEmail = !empty($order->user->email);
        } else {
            $hasEmail = !empty($order->address->email);
        }

        if (!$hasEmail) {
            $errors[] = 'Customer has no email address';
        }

        return [
            'valid' => empty($errors),
            'errors' => $errors,
            'is_guest' => !$order->user
        ];
    }

    /**
     * Send order details email to customer
     *
     * @param Order $order
     * @param string $emailType (order_confirmation, order_status_update, order_shipped, etc.)
     
     * @return array
     */
    public function sendOrderDetailsEmail(Order $order, string $emailType = 'order_details'): array
    {
        try {
            // Check if order has required address
            if (!$order->address) {
                return [
                    'success' => false,
                    'message' => 'Order is missing required shipping address.'
                ];
            }

            // Get customer email - either from user or from address (for guest orders)
            $customerEmail = null;
            $customerName = null;

            if ($order->user) {
                // Registered user order
                $customerEmail = $order->user->email;
                $customerName = $order->address->first_name . ' ' . $order->address->last_name;
            } else {
                // Guest order - get email from address
                $customerEmail = $order->address->email;
                $customerName = $order->address->first_name . ' ' . $order->address->last_name;
            }

            // Check if customer has email
            if (!$customerEmail) {
                return [
                    'success' => false,
                    'message' => 'Customer does not have a valid email address.'
                ];
            }

            // Prepare email data
            $emailData = $this->prepareOrderEmailData($order, $emailType);

            // Send email
            Mail::send('emails.order-details', $emailData, function ($message) use ($customerEmail, $customerName, $emailData) {
                $message->to($customerEmail, $customerName)
                        ->subject($emailData['subject']);
            });

            return [
                'success' => true,
                'message' => 'Order details email sent successfully to ' . $customerEmail,
                'order_id' => $order->id,
                'customer_email' => $customerEmail,
                'is_guest' => !$order->user
            ];

        } catch (Exception $e) {
            // Log the error
            Log::error('Failed to send order details email', [
                'order_id' => $order->id,
                'customer_email' => $order->user ? $order->user->email : ($order->address ? $order->address->email : 'unknown'),
                'is_guest' => !$order->user,
                'email_type' => $emailType,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'success' => false,
                'message' => 'Failed to send order details email: ' . $e->getMessage(),
                'order_id' => $order->id
            ];
        }
    }

    /**
     * Prepare email data for order details email
     *
     * @param Order $order
     * @param string $emailType
     
     * @return array
     */
    private function prepareOrderEmailData(Order $order, string $emailType): array
    {
        $orderNumber = '#' . $order->id;
        
        // Define email types and their subjects
        $emailTypes = [
            'order_confirmation' => [
                'subject' => 'Order Confirmation ' . $orderNumber . ' - ' . config('app.name'),
                'title' => 'Order Confirmation',
                'attach_invoice' => true
            ],
            'order_status_update' => [
                'subject' => 'Order Status Update ' . $orderNumber . ' - ' . config('app.name'),
                'title' => 'Order Status Update',
                'attach_invoice' => false
            ],
            'order_shipped' => [
                'subject' => 'Your Order Has Been Shipped ' . $orderNumber . ' - ' . config('app.name'),
                'title' => 'Order Shipped',
                'attach_invoice' => true
            ],
            'order_delivered' => [
                'subject' => 'Order Delivered ' . $orderNumber . ' - ' . config('app.name'),
                'title' => 'Order Delivered',
                'attach_invoice' => true
            ],
            'order_cancelled' => [
                'subject' => 'Order Cancelled ' . $orderNumber . ' - ' . config('app.name'),
                'title' => 'Order Cancelled',
                'attach_invoice' => false
            ],
            'order_details' => [
                'subject' => 'Order Details ' . $orderNumber . ' - ' . config('app.name'),
                'title' => 'Order Details',
                'attach_invoice' => true
            ]
        ];

        $emailConfig = $emailTypes[$emailType] ?? $emailTypes['order_details'];
        
        return [
            'subject' => $emailConfig['subject'],
            'title' => $emailConfig['title'],
            'order' => $order,
            'order_number' => $orderNumber,
            'customer_name' => $order->address->first_name . ' ' . $order->address->last_name,
            'order_date' => $order->created_at->format('M d, Y'),
            'order_time' => $order->created_at->format('g:i A'),
            'total_amount' => number_format($order->total_amount, 2),
            'discount_amount' => number_format($order->discount, 2),
            'final_amount' => number_format($order->final_amount, 2),
            'payment_method' => ucfirst(str_replace('_', ' ', $order->payment_method)),
            'order_status' => ucfirst($order->order_status),
            'payment_status' => ucfirst($order->payment_status),
            
            'email_type' => $emailType,
            'attach_invoice' => $emailConfig['attach_invoice'],
            'company_name' => config('app.name'),
            'company_email' => config('mail.from.address'),
            'company_phone' => config('app.phone', 'N/A'),
            'company_address' => config('app.address', 'N/A'),
        ];
    }

    /**
     * Send bulk order details emails
     *
     * @param array $orderIds
     * @param string $emailType
     
     * @return array
     */
    public function sendBulkOrderDetailsEmails(array $orderIds, string $emailType = 'order_details'): array
    {
        $results = [
            'total' => count($orderIds),
            'successful' => 0,
            'failed' => 0,
            'email_type' => $emailType,
            'details' => []
        ];

        foreach ($orderIds as $orderId) {
            $order = Order::with(['user', 'address', 'orderDetails.product'])->find($orderId);
            
            if (!$order) {
                $results['failed']++;
                $results['details'][] = [
                    'order_id' => $orderId,
                    'success' => false,
                    'message' => 'Order not found'
                ];
                continue;
            }

            $result = $this->sendOrderDetailsEmail($order, $emailType);
            
            if ($result['success']) {
                $results['successful']++;
            } else {
                $results['failed']++;
                // Log individual email failures
                Log::warning('Bulk order details email failed for order', [
                    'order_id' => $orderId,
                    'email_type' => $emailType,
                    'error' => $result['message']
                ]);
            }
            
            $results['details'][] = $result;
        }

        return $results;
    }
} 