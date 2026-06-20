<?php

namespace App\DataTables;

use App\Models\Transaction;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class TransactionDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('order_id', function($transaction) {
                return $transaction->order_id ? ('#' . $transaction->order_id) : '-';
            })
            ->addColumn('user', function($transaction) {
                return $transaction->user ? $transaction->user->email : '-';
            })
            ->addColumn('amount', function($transaction) {
                return '$' . number_format($transaction->amount, 2);
            })
            ->addColumn('payment_method', function($transaction) {
                return ucfirst($transaction->payment_method);
            })
            ->addColumn('payment_status', function($transaction) {
                return ucfirst($transaction->payment_status);
            })
            ->addColumn('transaction_reference', function($transaction) {
                return $transaction->transaction_reference ?? '-';
            })
            ->addColumn('created_at', function($transaction) {
                return $transaction->created_at->format('Y-m-d H:i');
            })
            ->addColumn('actions', function($transaction) {
                return '<a href="' . route('admin.transactions.show', $transaction->id) . '" class="btn btn-sm btn-primary">View</a>';
            })
            ->rawColumns(['actions'])
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(): QueryBuilder
    {
        return Transaction::query()->with(['order', 'user']);
    }

    /**
     * Optional method if you want to use html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
                    ->setTableId('transactions-table')
                    ->columns($this->getColumns())
                    ->minifiedAjax()
                    
                    ->orderBy(0, 'desc');
                    
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [
            Column::make('id')->title('#'),
            Column::make('order_id')->title('Order'),
            Column::make('user')->title('User'),
            Column::make('amount')->title('Amount'),
            Column::make('payment_method')->title('Method'),
            Column::make('payment_status')->title('Status'),
            Column::make('transaction_reference')->title('Reference'),
            Column::make('created_at')->title('Date'),
            Column::computed('actions')
                  ->exportable(false)
                  ->printable(false)
                  ->width(80)
                  ->addClass('text-center')
                  ->title('Actions'),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'Transactions_' . date('YmdHis');
    }
} 