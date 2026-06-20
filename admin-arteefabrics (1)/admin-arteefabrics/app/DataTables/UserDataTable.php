<?php

namespace App\DataTables;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class UserDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('name', function ($user) {
                return $user->username;
            })
            ->addColumn('phone', function ($user) {
                return '-'; // Add phone field if available in your User model
            })
            ->addColumn('status_badge', function ($user) {
                if ($user->is_blocked) {
                    return '<span class="badge bg-danger">Blocked</span>';
                } else {
                    return '<span class="badge bg-success">Active</span>';
                }
            })
            ->editColumn('created_at', function ($user) {
                return $user->created_at->format('Y-m-d');
            })
            ->addColumn('actions', function ($user) {
                return view('admin.users.partials.actions', compact('user'))->render();
            })
            ->rawColumns(['status_badge', 'actions'])
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(User $model): QueryBuilder
    {
        return $model->newQuery();
    }

    /**
     * Optional method if you want to use html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('users-table')
            ->columns($this->getColumns())
            ->minifiedAjax(route('users.data'))
            ->orderBy(0)
            ->parameters([
                'responsive' => true,
                'initComplete' => 'function(settings, json) {
                            if (json && json.recordsTotal !== undefined) {
                                document.getElementById("total-users").textContent = json.recordsTotal;
                            }
                        }'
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
            Column::make('email')->title('Email'),
            Column::make('phone')->title('Phone'),
            Column::make('status_badge')->title('Status'),
            Column::make('created_at')->title('Joined'),
            Column::computed('actions')
                ->exportable(false)
                ->printable(false)
                ->width(300)
                ->addClass('text-center')
                ->title('Actions'),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'Users_' . date('YmdHis');
    }
}