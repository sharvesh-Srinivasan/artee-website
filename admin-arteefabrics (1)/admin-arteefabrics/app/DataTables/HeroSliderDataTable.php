<?php

namespace App\DataTables;

use App\Models\HeroSlider;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class HeroSliderDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('image', function($slider) {
                $customProperties = json_decode(optional($slider->image_media)->custom_properties, true) ?? [];
                $imageUrl = $customProperties['cdn_url'] ?? null;

                if ($imageUrl) {
                    return '<img src="' . e($imageUrl) . '" alt="' . e($slider->title) . '" width="80" class="img-thumbnail">';
                }


            })
            ->addColumn('actions', function($slider) {
                return '
                <div class="btn-group">
                    <a href="' . route('hero-sliders.edit', $slider->id) . '" class="btn btn-sm btn-warning me-1">Edit</a>
                    <form action="' . route('hero-sliders.destroy', $slider->id) . '" method="POST" class="d-inline-block" onsubmit="return confirm(\'Are you sure?\')">
                        ' . csrf_field() . '
                        ' . method_field('DELETE') . '
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                    </div>
                ';
            })
            ->rawColumns(['image', 'actions'])
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(HeroSlider $model): QueryBuilder
    {
        return $model->newQuery();
    }

    /**
     * Optional method if you want to use html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
                    ->setTableId('hero-sliders-table')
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
            Column::make('image')->title('Image'),
            Column::make('subheading')->title('Subheading'),
            Column::make('heading')->title('Heading'),
            Column::make('button_text')->title('Button Text'),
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
        return 'HeroSliders_' . date('YmdHis');
    }
} 