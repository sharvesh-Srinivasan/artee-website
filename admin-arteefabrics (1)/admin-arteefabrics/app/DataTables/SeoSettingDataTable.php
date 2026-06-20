<?php

namespace App\DataTables;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;

use App\Models\SeoSetting;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\Html\Column;

class SeoSettingDataTable extends DataTable
{
    public function dataTable(QueryBuilder $query)
    {
        return (new EloquentDataTable($query))
            ->addColumn('actions', function($seo) {
                return view('admin.seo.partials.actions', compact('seo'))->render();
            })
            ->rawColumns(['actions']);
    }

    public function query(SeoSetting $model)
    {
        return $model->newQuery();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('seo-settings-table')
            ->columns($this->getColumns())
            ->minifiedAjax(route('admin.seo.data'))
            
            ->orderBy(0)
            ->parameters([
                'responsive' => true,
                'initComplete' => 'function(settings, json) {
                    if (json && json.recordsTotal !== undefined) {
                        document.getElementById("total-seo").textContent = json.recordsTotal;
                    }
                }'
            ]);
    }

    protected function getColumns()
    {

        
return [
    Column::make('id')->title('ID'),
    Column::make('page')->title('Page'),
    Column::make('title')->title('Title'),
    Column::make('description')->title('Description'),
    Column::make('keywords')->title('Keywords'),
    Column::make('canonical')->title('Canonical'),
    Column::computed('actions')
          ->title('Actions')
          ->orderable(false)
          ->searchable(false),
];
    }

    protected function filename(): string
    {
        return 'SeoSettings_' . date('YmdHis');
    }
} 