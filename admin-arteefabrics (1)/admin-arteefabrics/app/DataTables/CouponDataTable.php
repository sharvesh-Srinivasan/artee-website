<?php

namespace App\DataTables;

use App\Models\Coupon;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class CouponDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->addColumn('actions', function($coupon) {
                return view('admin.coupons.partials.actions', compact('coupon'))->render();
            })
            ->editColumn('expires_at', function($coupon){
                return $coupon->expires_at ? $coupon->expires_at->format("Y-m-d") : '';
            })
            ->rawColumns(['actions']);
            
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(Coupon $model): QueryBuilder
    {
        return $model->newQuery();
    }

    /**
     * Optional method if you want to use html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
                    ->setTableId('coupons-table')
                    ->columns($this->getColumns())
                    ->minifiedAjax(route('coupons.datatable'))
                    ->orderBy(0)
                    ->parameters([
                        'responsive' => true,
                        'initComplete' => 'function(settings, json) {
                            if (json && json.recordsTotal !== undefined) {
                                document.getElementById("total-coupons").textContent = json.recordsTotal;
                            }
                        }'
                    ]);
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')->title('#')->searchable(false)->orderable(false),
            Column::make('code')->title('Code'),
            Column::make('description')->title('Description'),
            Column::make('discount_type')->title('Type'),
            Column::make('discount_value')->title('Value'),
            Column::make('min_order_amount')->title('Min Order'),
            Column::make('expires_at')->title('Expires At'),
            Column::computed('actions')
                  ->exportable(false)
                  ->printable(false)
                  ->width(200)
                  ->addClass('text-center')
                  ->title('Actions'),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'Coupons_' . date('YmdHis');
    }
} 