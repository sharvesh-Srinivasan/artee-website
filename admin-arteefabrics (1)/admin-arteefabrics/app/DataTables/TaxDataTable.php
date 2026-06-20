<?php

namespace App\DataTables;

use App\Models\Tax;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class TaxDataTable extends DataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('actions', function($tax) {
                return view('admin.taxes.partials.actions', compact('tax'))->render();
            })
            ->editColumn('created_at', function($row){

                return $row->created_at->format("d-m-Y H:i:s a");
            })
            ->rawColumns(['actions'])
            ->setRowId('id');
    }

    public function query(Tax $model): QueryBuilder
    {
        return $model->newQuery();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('taxes-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(0, 'desc')
            ->selectStyleSingle();
            
    }

    public function getColumns(): array
    {
        return [
            Column::make('id')->title('#'),
            Column::make('state')->title('State'),
            Column::make('tax')->title('Tax (%)'),
            Column::make('created_at')->title('Created At'),
            Column::computed('actions')
                ->exportable(false)
                ->printable(false)
                ->width(120)
                ->addClass('text-center')
                ->title('Actions'),
        ];
    }

    protected function filename(): string
    {
        return 'Taxes_' . date('YmdHis');
    }
} 