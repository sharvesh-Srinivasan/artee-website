<?php

namespace App\DataTables;

use App\Models\Page;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\Html\Column;

class PageDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->addColumn('status_badge', function($page) {
                $statusColors = [
                    'published' => 'success',
                    'draft' => 'warning',
                    'archived' => 'secondary'
                ];
                return '<span class="badge bg-' . $statusColors[$page->status] . '">' . ucfirst($page->status) . '</span>';
            })
            ->addColumn('homepage_badge', function($page) {
                return $page->is_homepage 
                    ? '<span class="badge bg-success">Homepage</span>'
                    : '<span class="badge bg-secondary">Regular</span>';
            })
            ->addColumn('menu_badge', function($page) {
                return $page->show_in_menu 
                    ? '<span class="badge bg-info">In Menu</span>'
                    : '<span class="badge bg-secondary">Hidden</span>';
            })
            ->addColumn('actions', function($page) {
                $actions = '<div class="btn-group">';
                $actions .= '<a href="' . route('admin.pages.edit', $page->id) . '" class="btn btn-sm btn-primary me-1" title="Edit"><i class="bi bi-pencil"></i></a>';
                $actions .= '<a href="' . $page->url . '" class="btn btn-sm btn-info me-1" target="_blank" title="View"><i class="bi bi-eye"></i></a>';
                $actions .= '<button type="button" class="btn btn-sm btn-danger" onclick="deletePage(' . $page->id . ')" title="Delete"><i class="bi bi-trash"></i></button>';
                $actions .= '</div>';
                return $actions;
            })
            ->addColumn('created_at_formatted', fn($page) => $page->created_at->format('M d, Y H:i'))
            ->addColumn('updated_at_formatted', fn($page) => $page->updated_at->format('M d, Y H:i'))
            ->rawColumns(['status_badge', 'homepage_badge', 'menu_badge', 'actions']);
    }

    public function query(Page $model)
    {
        return $model->newQuery();
    }

    public function html()
    {
        return $this->builder()
            ->setTableId('pages-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(0, 'desc')
            ->parameters([
                'responsive' => true,
                'pageLength' => 25,
            ]);
    }

    protected function getColumns()
    {
        return [
            Column::make('id')->title('ID'),
            Column::make('title')->title('Title'),
            Column::make('slug')->title('Slug'),
            Column::computed('status_badge')->title('Status')->orderable(false)->searchable(false),
            Column::computed('homepage_badge')->title('Homepage')->orderable(false)->searchable(false),
            Column::computed('menu_badge')->title('Menu')->orderable(false)->searchable(false),
            Column::computed('created_at_formatted')->title('Created'),
            Column::computed('updated_at_formatted')->title('Updated'),
            Column::computed('actions')->title('Actions')->orderable(false)->searchable(false),
        ];
    }

    protected function filename(): string
    {
        return 'Pages_' . date('YmdHis');
    }
} 