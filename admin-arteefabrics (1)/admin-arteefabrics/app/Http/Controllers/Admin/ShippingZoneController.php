<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\DataTables\ShippingZoneDataTable;

class ShippingZoneController extends Controller
{
    /**
     * Display shipping zones with DataTables
     */
    public function datatable(ShippingZoneDataTable $dataTable)
    {
        return $dataTable->render('admin.shipping_zones.index');
    }

    /**
     * DataTable AJAX endpoint for shipping zones
     */
    public function getData(ShippingZoneDataTable $dataTable)
    {
        return $dataTable->ajax();
    }
}
