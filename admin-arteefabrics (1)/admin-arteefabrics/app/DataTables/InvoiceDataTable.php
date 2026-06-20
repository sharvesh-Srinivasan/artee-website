<?php

namespace App\DataTables;

use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;
use Illuminate\Support\Facades\DB;

class InvoiceDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('invoice_no', function($order) {
                return 'INV-' . date('Y', strtotime($order->created_at)) . '-' . str_pad($order->id, 3, '0', STR_PAD_LEFT);
            })
            ->addColumn('customer_name', function($order) {
                if ($order->address) {
                    return ($order->address->first_name ?? '') . ' ' . ($order->address->last_name ?? '');
                }
                return 'N/A';
            })
            ->addColumn('customer_email', function($order) {
                if ($order->user) {
                    return $order->user->email ?? 'N/A';
                }
                return 'N/A';
            })
            ->addColumn('order_date', function($order) {
                return date('M d, Y', strtotime($order->created_at));
            })
            ->addColumn('amount', function($order) {
                return '$' . number_format($order->final_amount, 2);
            })
            ->addColumn('payment_status', function($order) {
                $statusClass = 'bg-secondary';
                switch($order->payment_status) {
                    case 'paid':
                        $statusClass = 'bg-success';
                        break;
                    case 'pending':
                        $statusClass = 'bg-warning';
                        break;
                    case 'failed':
                        $statusClass = 'bg-danger';
                        break;
                    case 'refunded':
                        $statusClass = 'bg-info';
                        break;
                }
                return '<span class="badge ' . $statusClass . '">' . ucfirst($order->payment_status) . '</span>';
            })
            ->addColumn('order_status', function($order) {
                $statusClass = 'bg-secondary';
                switch($order->order_status) {
                    case 'pending':
                        $statusClass = 'bg-warning';
                        break;
                    case 'processing':
                        $statusClass = 'bg-info';
                        break;
                    case 'completed':
                        $statusClass = 'bg-success';
                        break;
                    case 'cancelled':
                        $statusClass = 'bg-danger';
                        break;
                }
                return '<span class="badge ' . $statusClass . '">' . ucfirst($order->order_status) . '</span>';
            })
            ->addColumn('actions', function($order) {
                $viewButton = '<a href="' . route('admin.invoices.show', $order->id) . '" class="btn btn-info me-1" title="View Invoice">View</a>';
                $downloadButton = $order->invoice_url 
                    ? '<a href="' . $order->invoice_url . '" class="btn btn-primary me-1" title="Download PDF" target="_blank">Download</a>'
                    : '<a href="#" class="btn btn-primary me-1" title="Generate PDF" onclick="generateInvoice(' . $order->id . ')">Generate PDF</a>';
                return '
                <div class="btn-group">
                    ' . $viewButton . '
                    
                    <a href="#" class="btn btn-warning me-1" title="Email Invoice" onclick="emailInvoice(' . $order->id . ')">Email</a>
                    <a href="#" class="btn btn-success" title="Send Order Details" onclick="sendOrderDetailsEmail(' . $order->id . ')">Order Email</a>
                </div>
                ';
            })
            ->rawColumns(['payment_status', 'order_status', 'actions'])
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(): QueryBuilder
    {
        return \App\Models\Order::query()
            ->with(['address', 'user'])
            ->select([
                'orders.id',
                'orders.user_id',
                'orders.order_status',
                'orders.payment_status',
                'orders.final_amount',
                'orders.created_at',
                'orders.address_id',
                'orders.invoice_url',
            ]);
    }

    /**
     * Optional method if you want to use html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
                    ->setTableId('invoices-table')
                    ->columns($this->getColumns())
                    ->minifiedAjax(route('invoices.data'))
                    ->dom('rtip')
                    ->orderBy(1, 'desc')
                    ->selectStyleSingle()
                    ->buttons([
                        Button::make('excel'),
                        Button::make('csv'),
                        Button::make('pdf'),
                        Button::make('print'),
                        
                    ]);
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [
            Column::make('id')->title('#')->width(50),
            Column::make('invoice_no')->title('Invoice No.')->width(120),
            Column::make('customer_name')->title('Customer')->width(150),
            Column::make('customer_email')->title('Email')->width(180),
            Column::make('order_date')->title('Date')->width(100),
            Column::make('amount')->title('Amount')->width(100),
            Column::make('payment_status')->title('Payment')->width(100),
            Column::make('order_status')->title('Status')->width(100),
            Column::computed('actions')
                  ->exportable(false)
                  ->printable(false)
                  ->width(150)
                  ->addClass('text-center')
                  ->title('Actions'),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'Invoices_' . date('YmdHis');
    }
} 