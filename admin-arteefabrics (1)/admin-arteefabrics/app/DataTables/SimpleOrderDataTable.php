<?php

namespace App\DataTables;

use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class SimpleOrderDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('order_id', function($order) {
                return '#' . $order->id;
            })
            ->addColumn('customer_name', function($order) {
                return $order->address->first_name ?? 'N/A';
            })
            ->addColumn('total_amount', function($order) {
                return '$' . number_format($order->total_amount, 2);
            })
            ->addColumn('status', function($order) {
                return ucfirst($order->order_status);
            })
            ->rawColumns(['order_id', 'customer_name', 'total_amount', 'status'])
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(): QueryBuilder
    {
        return \App\Models\Order::query()
            ->with(['address'])
            ->select(['id', 'total_amount', 'order_status', 'address_id']);
    }

    /**
     * Optional method if you want to use html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
                    ->setTableId('simple-orders-table')
                    ->columns($this->getColumns())
                    ->minifiedAjax('/simple-test/data')
                    
                    ->orderBy(1, 'desc');
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [
            Column::make('id')->title('ID'),
            Column::make('order_id')->title('Order ID'),
            Column::make('customer_name')->title('Customer'),
            Column::make('total_amount')->title('Total'),
            Column::make('status')->title('Status'),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'SimpleOrders_' . date('YmdHis');
    }
} 