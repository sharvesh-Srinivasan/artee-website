<?php

namespace App\DataTables;

use App\Models\ProductReview;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class ProductReviewDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('product_title', function($review) {
                return $review->product->title ?? 'N/A';
            })
            ->addColumn('rating_stars', function($review) {
                $stars = '';
                for ($i = 1; $i <= 5; $i++) {
                    $stars .= $i <= $review->rating ? '⭐' : '☆';
                }
                return $stars;
            })
            ->addColumn('status_badge', function($review) {
                if ($review->status == 'approved') return '<span class="badge bg-success">Approved</span>';
                if ($review->status == 'pending') return '<span class="badge bg-warning">Pending</span>';
                return '<span class="badge bg-secondary">Rejected</span>';
            })
            ->addColumn('actions', function($review) {
                return '
                    <a href="' . route('admin.reviews.edit', $review->id) . '" class="btn btn-sm btn-primary me-1">Edit</a>
                    <form action="' . route('admin.reviews.destroy', $review->id) . '" method="POST" style="display:inline-block;">'
                        . csrf_field() . method_field('DELETE') .
                        '<button class="btn btn-sm btn-danger">Delete</button>
                    </form>';
            })
            ->rawColumns(['status_badge', 'actions', 'rating_stars'])
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(ProductReview $model): QueryBuilder
    {
        return $model->with('product');
    }

    /**
     * Optional method if you want to use html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
                    ->setTableId('reviews-table')
                    ->columns($this->getColumns())
                    ->minifiedAjax()
                    ->orderBy(0, 'desc')
                    ->selectStyleSingle()
                    ->buttons([
                        Button::make('excel'),
                        Button::make('csv'),
                        Button::make('pdf'),
                        Button::make('print'),
                        
                    ]);
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [
            Column::make('id')->title('#'),
            Column::make('customer_name')->title('Customer'),
            Column::computed('product_title')->title('Product'),
            Column::computed('rating_stars')->title('Rating'),
            Column::make('review')->title('Review'),
            Column::computed('status_badge')->title('Status'),
            Column::make('review_date')->title('Date'),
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
        return 'ProductReviews_' . date('YmdHis');
    }
} 