<?php

namespace App\DataTables;

use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;
use Illuminate\Support\Facades\DB;

class OrderDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('order_id', function($order) {
                return '#' . $order->id;
            })
            ->editColumn('created_at', function($order) {
                return $order->created_at->format('d-m-Y h:i A');
            })
            ->addColumn('customer_name', function($order) {
                return $order->address->first_name ?? 'N/A';
            })
            ->addColumn('city', function($order) {
                return $order->address->city ?? 'N/A';
            })
            ->addColumn('product_names', function($order) {
                return $order->orderDetails->map(function($detail) {
                    return $detail->product->title ?? 'N/A';
                })->implode(', ');
            })
            ->addColumn('product_quantities', function($order) {
                return $order->orderDetails->pluck('quantity')->implode(', ');
            })
            ->addColumn('total_amount_formatted', function($order) {
                return '$' . number_format($order->total_amount, 2);
            })
            ->addColumn('status_badge', function($order) {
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
            ->addColumn('payment_method_formatted', function($order) {
                return ucfirst(str_replace('_', ' ', $order->payment_method));
            })
            ->addColumn('actions', function($order) {
                return '
                <div class="btn-group">
                    <!-- <a href="' . route('admin.orders.edit', $order->id) . '" class="btn btn-sm btn-info me-1">edit</a> -->
                    <a href="' . route('admin.orders.getOrderDetails', $order->id) . '" class="btn btn-sm btn-primary me-1">View</a>
                    <button class="btn btn-sm btn-warning me-1" onclick="updateOrderStatus(' . $order->id . ')">Update Status</button>
                    </div>
                ';
            })
            ->rawColumns(['status_badge', 'actions'])
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(): QueryBuilder
    {

       


        $qeury =  \App\Models\Order::query()
            ->with(['address', 'orderDetails.product'])
            ->select([
                'orders.id',
                'orders.order_status',
                'orders.payment_method',
                'orders.total_amount',
                'orders.created_at',
                'orders.address_id'
            ]);
        //  if (request()->filled('from_date') && request()->filled('to_date')) {
        //     $qeury->whereBetween('created_at', [
        //         request('from_date') . ' 00:00:00',
        //         request('to_date') . ' 23:59:59'
        //     ]);
        // }
        return $qeury;
    }

    /**
     * Optional method if you want to use html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
                    ->setTableId('orders-table')
                    ->columns($this->getColumns())
                    ->minifiedAjax(route('orders.data'))
                    ->dom('rtip')
                    ->orderBy(1, 'desc')
                    ->selectStyleSingle()
                    ->buttons([
                        Button::make('excel'),
                        Button::make('csv'),
                        Button::make('pdf'),
                        Button::make('print'),
                        Button::make('reset'),
                        Button::make('reload')
                    ]);
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [
            Column::make('id')->title('#'),
            Column::make('order_id')->title('Order ID'),
            Column::make('customer_name')->title('Customer'),
            Column::make('city')->title('City'),
            Column::make('product_names')->title('Products'),
            Column::make('product_quantities')->title('Quantities'),
            Column::make('total_amount_formatted')->title('Total Amount'),
            Column::make('payment_method_formatted')->title('Payment'),
            Column::make('status_badge')->title('Status'),
            Column::make('created_at')->title('Date'),
            Column::computed('actions')
                  ->exportable(false)
                  ->printable(false)
                  ->width(300)
                  ->addClass('text-center')
                  ->title('Actions'),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'Orders_' . date('YmdHis');
    }
} 