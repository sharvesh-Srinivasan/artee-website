<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\DataTables\InvoiceDataTable;
use App\Services\InvoiceEmailService;
use App\Services\InvoicePdfService;

class InvoiceController extends Controller
{
    protected $invoiceEmailService;
    protected $invoicePdfService;

    public function __construct(InvoiceEmailService $invoiceEmailService, InvoicePdfService $invoicePdfService)
    {
        $this->invoiceEmailService = $invoiceEmailService;
        $this->invoicePdfService = $invoicePdfService;
    }

    /**
     * Display a listing of invoices.
     */
    public function index(InvoiceDataTable $dataTable)
    {
        return $dataTable->render('admin.invoices.index');
    }

    /**
     * Get invoice data for DataTables AJAX request.
     */
    public function getData(InvoiceDataTable $dataTable)
    {
        return $dataTable->ajax();
    }

    /**
     * Download invoice as PDF.
     */
    public function downloadPdf($id)
    {
        $order = \App\Models\Order::with(['user', 'address', 'orderDetails.product'])->findOrFail($id);
        
        try {
            return $this->invoicePdfService->downloadInvoicePdf($order);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to download invoice: ' . $e->getMessage());
        }
    }

    /**
     * Generate invoice PDF and update order.
     */
    public function generatePdf($id)
    {
        $order = \App\Models\Order::with(['user', 'address', 'orderDetails.product'])->findOrFail($id);
        
        $result = $this->invoicePdfService->generateInvoicePdf($order);
        
        return response()->json($result);
    }

    /**
     * Email invoice to customer.
     */
    public function emailInvoice($id)
    {
        
        $order = \App\Models\Order::with(['user', 'address', 'orderDetails.product'])->findOrFail($id);
        
        // Validate order for email
        $validation = $this->invoiceEmailService->validateOrderForEmail($order);
        
        if (!$validation['valid']) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot send email: ' . implode(', ', $validation['errors']),
                'order_id' => $id
            ]);
        }

        // Get custom message from request if provided
        
        
        // Send email using service
        $result = $this->invoiceEmailService->sendInvoiceEmail($order);
        
        return response()->json($result);
    }

    /**
     * Update invoice URL for an order.
     */
    public function updateInvoiceUrl($id, Request $request)
    {
        $order = \App\Models\Order::findOrFail($id);
        
        $request->validate([
            'invoice_url' => 'required|url'
        ]);
        
        $order->update([
            'invoice_url' => $request->invoice_url
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Invoice URL updated successfully.',
            'order_id' => $id,
            'invoice_url' => $order->invoice_url
        ]);
    }

    /**
     * Send bulk invoice emails.
     */
    public function sendBulkEmails(Request $request)
    {
        $request->validate([
            'order_ids' => 'required|array',
            'order_ids.*' => 'integer|exists:orders,id'
        ]);

        $result = $this->invoiceEmailService->sendBulkInvoiceEmails($request->order_ids);

        return response()->json($result);
    }

    /**
     * Send order details email to customer.
     */
    public function sendOrderDetailsEmail($id)
    {
        $order = \App\Models\Order::with(['user', 'address', 'orderDetails.product'])->findOrFail($id);
        
        // Validate order for email
        $validation = $this->invoiceEmailService->validateOrderForEmail($order);
        
        if (!$validation['valid']) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot send email: ' . implode(', ', $validation['errors']),
                'order_id' => $id
            ]);
        }

        // Get email type from request
        $emailType = request('email_type', 'order_details');
        
        // Send email using service
        $result = $this->invoiceEmailService->sendOrderDetailsEmail($order, $emailType);
        
        return response()->json($result);
    }

    /**
     * Send bulk order details emails.
     */
    public function sendBulkOrderDetailsEmails(Request $request)
    {
        $request->validate([
            'order_ids' => 'required|array',
            'order_ids.*' => 'integer|exists:orders,id',
            'email_type' => 'required|string|in:order_confirmation,order_status_update,order_shipped,order_delivered,order_cancelled,order_details'
        ]);

        $result = $this->invoiceEmailService->sendBulkOrderDetailsEmails(
            $request->order_ids,
            $request->email_type
        );

        return response()->json($result);
    }

    /**
     * Display the specified invoice details.
     */
    public function show($id)
    {
        $order = \App\Models\Order::with(['user', 'address', 'orderDetails.product'])->findOrFail($id);
        return view('admin.invoices.show', compact('order'));
    }
} 