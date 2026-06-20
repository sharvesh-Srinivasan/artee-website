<?php

namespace App\DataTables;

use App\Models\Product;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class ProductDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))

            ->addColumn('image', function ($product) {
                if ($product->img_src_media_id && $product->img_src_media) {
                    $customProperties = json_decode($product->img_src_media->custom_properties, true);
                    $imageUrl = $customProperties['cdn_url'] ?? null;

                    if ($imageUrl) {
                        return '<img src="' . $imageUrl . '" alt="' . $product->title . '" width="80" class="img-thumbnail">';
                    }
                }
                return 'N/A';
            })
            ->addColumn('price_formatted', function ($product) {
                return '$' . number_format($product->price, 2);
            })
            ->addColumn('old_price_formatted', function ($product) {
                return $product->old_price ? '$' . number_format($product->old_price, 2) : 'N/A';
            })
            ->addColumn('sale_percentage', function ($product) {
                return $product->sale_percentage ? $product->sale_percentage . '%' : 'N/A';
            })
            ->addColumn('stock_editable', function($product) {
                return '<input type="number" 
                            class="form-control form-control-sm stock-input" 
                            data-id="' . $product->id . '" 
                            value="' . $product->stock . '" 
                            min="0" 
                            style="width: 80px; background-color: #fff !important; color: #000 !important;">';
            })
            ->addColumn('status_flags', function ($product) {
                $flags = [];
                if ($product->is_on_sale)
                    $flags[] = '<span class="badge bg-success">On Sale</span>';
                if ($product->hot_sale)
                    $flags[] = '<span class="badge bg-danger">Hot Sale</span>';
                if ($product->countdown)
                    $flags[] = '<span class="badge bg-warning">Countdown</span>';
                if ($product->is_featured)
                    $flags[] = '<span class="badge bg-info">Featured</span>';
                return implode(' ', $flags);
            })
            ->addColumn('category_name', function ($product) {
                return $product->parent ? $product->parent->name : 'N/A';
            })
            ->addColumn('status_badge', function ($product) {
                $badges = [];
                if ($product->is_on_sale)
                    $badges[] = '<span class="badge bg-success">On Sale</span>';
                if ($product->hot_sale)
                    $badges[] = '<span class="badge bg-danger">Hot Sale</span>';
                if ($product->countdown)
                    $badges[] = '<span class="badge bg-warning">Countdown</span>';
                if ($product->is_featured)
                    $badges[] = '<span class="badge bg-info">Featured</span>';
                return implode(' ', $badges) ?: '<span class="badge bg-secondary">Normal</span>';
            })
            ->addColumn('actions', function ($product) {
                return '
                <a href="' . route('product.edit', $product->id) . '" class="btn btn-sm btn-warning me-1">Edit</a>
                <form action="' . route('product.destroy', $product->id) . '" method="POST" style="display:inline-block;">
                    ' . csrf_field() . '
                    ' . method_field('DELETE') . '
                    <button class="btn btn-sm btn-danger" onclick="return confirm(\'Delete this product?\')">Delete</button>
                </form>
            ';
            })
            ->rawColumns(['image', 'stock_editable', 'status_flags', 'status_badge', 'actions'])
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(Product $model): QueryBuilder
    {
        return $model->with(['category', 'productImages', 'productVariants']);
    }

    /**
     * Optional method if you want to use html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('products-table')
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
            Column::make('id')->title('#'),
            Column::make('image')->title('Image'),
            Column::make('title')->title('Name'),
            Column::make('sku')->title('SKU'),
            Column::make('vendor')->title('Vendor'),
            Column::make('price_formatted')->title('Price'),
            Column::make('old_price_formatted')->title('Old Price'),
            Column::make('sale_percentage')->title('Sale %'),
            Column::make('stock_editable')->title('Stock')->orderable(false)->searchable(false),
            Column::make('solds_item')->title('Sold'),
            Column::make('category_name')->title('Category'),
            Column::make('status_badge')->title('Status'),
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
        return 'Products_' . date('YmdHis');
    }
}