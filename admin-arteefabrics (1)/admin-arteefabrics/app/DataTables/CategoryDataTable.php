<?php

namespace App\DataTables;

use App\Models\Category;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class CategoryDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('parent_category', function($category) {
                return $category->parent_category ? $category->parent_category->name : 'No Parent';
            })
            ->filterColumn('parent_category', function($query, $keyword) {
                $query->whereHas('parent_category', function($q) use ($keyword) {
                    $q->where('name', 'like', "%{$keyword}%");
                });
            })
            ->editColumn('image', function($category) {
                if($category->media_id && $category->category_media) {
                    $customProperties = json_decode($category->category_media->custom_properties, true);
                    $imageUrl = $customProperties['cdn_url'] ?? null;
                    
                    if($imageUrl) {
                        return '<img src="' . $imageUrl . '" alt="' . $category->name . '" width="100" class="img-thumbnail">';
                    }
                }
                return 'No Image';
            })
            ->addColumn('actions', function($category) {
                return view('admin.categories.partials.actions', compact('category'))->render();
            })
            ->rawColumns(['image', 'actions'])
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(Category $model): QueryBuilder
    {
        return $model->with('parent_category')->newQuery();
    }

    /**
     * Optional method if you want to use html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('categories-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(0, 'desc')
            ->pageLength(25)
            ->responsive(true)
            ->parameters([
                'language' => [
                    'processing' => '<div class="spinner-border text-success" role="status"><span class="visually-hidden">Loading...</span></div>',
                    'search' => 'Search categories:',
                    'lengthMenu' => 'Show _MENU_ categories per page',
                    'info' => 'Showing _START_ to _END_ of _TOTAL_ categories',
                    'infoEmpty' => 'No categories available',
                    'infoFiltered' => '(filtered from _MAX_ total categories)'
                ],
                'dom' => '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' .
                         '<"row"<"col-sm-12"tr>>' .
                         '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
            ]);
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [
            Column::make('id')->title('ID')->width('10%'),
            Column::make('parent_category')
                ->title('Parent Category')
                ->width('30%')
                ->orderable(false)
                ->searchable(true),
            Column::make('name')->title('Name')->width('30%'),
            Column::make('image')
                ->title('Image')
                ->width('20%')
                ->orderable(false)
                ->searchable(false),
            Column::computed('actions')
                ->title('Actions')
                ->width('10%')
                ->exportable(false)
                ->printable(false)
                ->orderable(false)
                ->searchable(false),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'Categories_' . date('YmdHis');
    }
}