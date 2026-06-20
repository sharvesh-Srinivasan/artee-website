<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoicePdfService
{
    /**
     * Generate PDF for an order and store it
     *
     * @param Order $order
     * @return array
     */
    public function generateInvoicePdf(Order $order): array
    {
        try {
            // Load order with relationships
            $order->load(['user', 'address', 'orderDetails.product']);
            
            // Generate invoice number
            $invoiceNumber = 'INV-' . date('Y', strtotime($order->created_at)) . '-' . str_pad($order->id, 3, '0', STR_PAD_LEFT);
            $orderNumber = '#' . $order->id;
            
            // Prepare data for PDF
            $pdfData = [
                'invoice_number' => $invoiceNumber,
                'order_number' => $orderNumber,
                'order' => $order,
                'customer_name' => $order->address->first_name . ' ' . $order->address->last_name,
                'order_date' => $order->created_at->format('M d, Y'),
                'total_amount' => number_format($order->total_amount, 2),
                'discount_amount' => number_format($order->discount, 2),
                'final_amount' => number_format($order->final_amount, 2),
                'payment_method' => ucfirst(str_replace('_', ' ', $order->payment_method)),
                'order_status' => ucfirst($order->order_status),
                'payment_status' => ucfirst($order->payment_status),
                'company_name' => config('app.name'),
                'company_email' => config('mail.from.address'),
                'company_phone' => config('app.phone', 'N/A'),
                'company_address' => config('app.address', 'N/A'),
            ];
            
            // Generate PDF using Laravel DOMPDF
            $pdf = Pdf::loadView('pdfs.invoice', $pdfData);
            $pdf->setPaper('A4', 'portrait');
            
            // Generate filename
            $filename = 'invoices/' . $invoiceNumber . '.pdf';
            
            // Store PDF in storage
            Storage::disk('public')->put($filename, $pdf->output());
            
            // Generate URL
            $invoiceUrl = Storage::disk('public')->url($filename);
            
            // Update order with invoice URL
            $order->update(['invoice_url' => $invoiceUrl]);
            
            return [
                'success' => true,
                'message' => 'Invoice PDF generated successfully',
                'invoice_url' => $invoiceUrl,
                'filename' => $filename,
                'order_id' => $order->id
            ];
            
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Failed to generate invoice PDF: ' . $e->getMessage(),
                'order_id' => $order->id
            ];
        }
    }
    
    /**
     * Download PDF for an order
     *
     * @param Order $order
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function downloadInvoicePdf(Order $order)
    {
        // If invoice doesn't exist, generate it first
        if (!$order->invoice_url) {
            $result = $this->generateInvoicePdf($order);
            if (!$result['success']) {
                abort(500, $result['message']);
            }
        }
        
        // Get the file path
        $filename = 'invoices/' . 'INV-' . date('Y', strtotime($order->created_at)) . '-' . str_pad($order->id, 3, '0', STR_PAD_LEFT) . '.pdf';
        
        if (!Storage::disk('public')->exists($filename)) {
            // Regenerate if file doesn't exist
            $result = $this->generateInvoicePdf($order);
            if (!$result['success']) {
                abort(500, $result['message']);
            }
        }
        
        // Return file download
        return Storage::disk('public')->download($filename, 'Invoice-' . $order->id . '.pdf');
    }
} 