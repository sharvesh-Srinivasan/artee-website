<?php

namespace App\DataTables;

use App\Models\BlogCategory;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class BlogCategoryDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('action', function ($category) {
                $editUrl = route('admin.blog-categories.edit', $category->id);
                $deleteUrl = route('admin.blog-categories.destroy', $category->id);

                return '<div class="btn-group">
                    <a href="' . $editUrl . '" class="btn btn-sm btn-primary">
                        <i class="fas fa-edit me-1"></i>Edit
                    </a>
                    <form action="' . $deleteUrl . '" method="POST" style="display:inline;" onsubmit="return confirm(\'Are you sure you want to delete this category?\')">
                        ' . csrf_field() . method_field('DELETE') . '
                        <button type="submit" class="btn btn-sm btn-danger">
                            <i class="fas fa-trash me-1"></i>Delete
                        </button>
                    </form>
                </div>';
            })
            ->editColumn('name', function ($category) {
                return '<span class="badge" style="background-color: ' . $category->color_code . '; color: white;">' .
                    htmlspecialchars($category->name) . '</span>';
            })
            ->addColumn('parent', function ($category) {
                return $category->parent ? $category->parent->name : '-';
            })
            ->editColumn('status', function ($category) {
                $statusClass = $category->status ? 'bg-success' : 'bg-danger';
                $statusText = $category->status ? 'Active' : 'Inactive';
                return '<span class="badge ' . $statusClass . '">' . $statusText . '</span>';
            })
            ->editColumn('is_featured', function ($category) {
                if ($category->is_featured) {
                    return '<span class="badge bg-warning text-dark"><i class="fas fa-star"></i> Featured</span>';
                }
                return '<span class="text-muted">-</span>';
            })
            ->editColumn('sort_order', function ($category) {
                return '<span class="badge bg-info">' . $category->sort_order . '</span>';
            })
            ->editColumn('created_at', function ($category) {
                return $category->created_at ? $category->created_at->format('M d, Y') : '-';
            })
            ->rawColumns(['name', 'status', 'is_featured', 'sort_order', 'action'])
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(BlogCategory $model): QueryBuilder
    {
        return $model->newQuery()->with('parent')->orderBy('sort_order')->orderBy('name');
    }

    /**
     * Optional method if you want to use html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('blog-categories-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(0, 'asc')
            ->selectStyleSingle()
            ->responsive(true)
            ->autoWidth(false)
            ->parameters([
                'dom' => 'Bfrtip',
                'buttons' => ['reload'],
                'language' => [
                    'search' => 'Search categories:',
                    'lengthMenu' => 'Show _MENU_ categories per page',
                    'info' => 'Showing _START_ to _END_ of _TOTAL_ categories',
                    'paginate' => [
                        'previous' => '<i class="fas fa-chevron-left"></i>',
                        'next' => '<i class="fas fa-chevron-right"></i>'
                    ]
                ]
            ]);
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [
            Column::make('id')->title('#')->width(60),
            Column::make('name')->title('Category Name')->width(200),
            Column::computed('parent')->title('Parent Category')->width(150),
            Column::make('status')->title('Status')->width(100)->addClass('text-center'),
            Column::make('sort_order')->title('Order')->width(70)->addClass('text-center'),
            Column::make('is_featured')->title('Featured')->width(100)->addClass('text-center'),
            Column::make('created_at')->title('Created')->width(120),
            Column::computed('action')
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
        return 'BlogCategories_' . date('YmdHis');
    }
}