<?php

namespace App\DataTables;

use App\Models\ShippingZone;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class ShippingZoneDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            
            ->addColumn('shipping_rate', function($zone) {
                if ($zone->shippingRates->isEmpty()) {
                    return '<span class="text-muted">No rates</span>';
                }
                $rate = $zone->shippingRates->first();
                $rateStr = ucfirst($rate->method) . ': $' . number_format($rate->rate ?? 0, 2);
                if ($rate->free_shipping_over) {
                    $rateStr .= '<br><small class="text-success">Free over $' . number_format($rate->free_shipping_over, 2) . '</small>';
                }
                return $rateStr;
            })
            ->editColumn('regions', function($zone) {
                
                
                return implode(', ', $zone->regions);
            })
            ->addColumn('status_badge', function($zone) {
                return '<span class="badge bg-success">Active</span>';
            })
            ->addColumn('actions', function($zone) {
                return '<div class="btn-group">
                    <a href="' . route('shipping-zones.edit', $zone) . '" class="btn btn-warning btn-sm">Edit</a>
                    <form action="' . route('shipping-zones.destroy', $zone) . '" method="POST" class="d-inline">
                        ' . csrf_field() . '
                        ' . method_field('DELETE') . '
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm(\'Are you sure?\')">Delete</button>
                    </form>
                    </div>
                ';
            })
            ->rawColumns(['shipping_rate', 'status_badge', 'actions'])
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(ShippingZone $model): QueryBuilder
    {
        return $model->with('shippingRates');
    }

    /**
     * Optional method if you want to use html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
                    ->setTableId('shipping-zones-table')
                    ->columns($this->getColumns())
                    ->minifiedAjax()
                    
                    ->orderBy(1)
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
            Column::make('id')->title('ID'),
            Column::make('name')->title('Name'),
            Column::make('countries')->title('Countries'),
            Column::make('shipping_rate')->title('Shipping Rate'),
            Column::make('created_at')->title('Created At'),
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
        return 'ShippingZones_' . date('YmdHis');
    }
} 