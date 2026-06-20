<?php

namespace App\DataTables;

use App\Models\BlogPost;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class BlogPostDataTable extends DataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('user', function ($post) {
                return $post->user ? $post->user->username : 'N/A';
            })
            ->addColumn('categories_badges', function ($post) {
                return $post->categories->map(function ($category) {
                    return '<span class="badge bg-primary me-1">'.$category->name.'</span>';
                })->implode('');
            })
            ->editColumn('status', function ($post) {
                $statusClasses = [
                    'draft' => 'bg-warning',
                    'published' => 'bg-success',
                    'archived' => 'bg-secondary'
                ];
                $class = $statusClasses[$post->status] ?? 'bg-secondary';
                return '<span class="badge ' . $class . '">' . ucfirst($post->status) . '</span>';
            })
            ->editColumn('published_at', function ($post) {
                return $post->published_at ? $post->published_at->format('Y-m-d H:i') : '';
            })
            ->addColumn('actions', function ($post) {
                return '<div class="btn-group">
                    <a href="' . route('admin.blog-posts.edit', $post->id) . '" class="btn btn-sm btn-primary">
                        <i class="bi bi-pencil me-1"></i>Edit
                    </a>
                    <form action="' . route('admin.blog-posts.destroy', $post->id) . '" method="POST" style="display:inline;" onsubmit="return confirm(\'Are you sure you want to delete this blog post?\')">
                        ' . csrf_field() . method_field('DELETE') . '
                        <button type="submit" class="btn btn-sm btn-danger">
                            <i class="bi bi-trash me-1"></i>Delete
                        </button>
                    </form>
                </div>';
            })
            ->rawColumns(['actions', 'status', 'categories_badges'])
            ->setRowId('id');
    }

    public function query(BlogPost $model): QueryBuilder
    {
        return $model->newQuery()
            ->with(['user', 'categories']) // Eager load both relationships
            ->latest();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('blog-posts-table')
            ->columns($this->getColumns())
            ->minifiedAjax(route('admin.blog-posts.data'))
            ->orderBy(0, 'desc')
            ->selectStyleSingle()
            ->responsive(true)
            ->autoWidth(false)
            ->initComplete($this->getInitCompleteScript());
    }

    protected function getInitCompleteScript(): string
    {
        return <<<JS
            function() {
                // Add category filter dropdown
                this.api().columns('[data-name=categories]').every(function() {
                    var column = this;
                    var select = $('<select class="form-select form-select-sm"><option value="">All Categories</option></select>')
                        .appendTo($(column.header()).empty())
                        .on('change', function() {
                            var val = $.fn.dataTable.util.escapeRegex($(this).val());
                            column.search(val ? '\\b' + val + '\\b' : '', true, false).draw();
                        });

                    // Get unique categories from the data
                    column.data().toArray().forEach(function(d) {
                        if (d.categories) {
                            d.categories.forEach(function(category) {
                                var name = category.name;
                                if (name && !select.find('option[value="' + name + '"]').length) {
                                    select.append('<option value="' + name + '">' + name + '</option>');
                                }
                            });
                        }
                    });
                });
            }
        JS;
    }

    public function getColumns(): array
    {
        return [
            Column::make('id')->title('#')->width(60),
            Column::make('title')->title('Title'),
            // Column::computed('categories_badges')
            //     ->title('Categories')
            //     ->data('categories') // Points to the relationship data
            //     ->name('categories.name') // For filtering/sorting
            //     ->orderable(false)
            //     ->searchable(true)
            //     ->width(200)
            //     ->addClass('category-column'),
            Column::make('status')->title('Status')->width(100),
            Column::make('published_at')->title('Published At')->width(150),
            Column::computed('user')->title('Author')->width(100),
            Column::computed('actions')
                ->exportable(false)
                ->printable(false)
                ->width(150)
                ->addClass('text-center')
                ->title('Actions'),
        ];
    }

    protected function filename(): string
    {
        return 'BlogPosts_' . date('YmdHis');
    }
}