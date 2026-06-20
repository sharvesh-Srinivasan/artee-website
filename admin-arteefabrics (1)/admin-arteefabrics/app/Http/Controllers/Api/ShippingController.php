<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use App\DataTables\UserDataTable;
use Yajra\DataTables\Facades\DataTables;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use App\Models\ShippingRate;

class ShippingController extends Controller
{
    public function getShipping()
    {
        $shippings = ShippingRate::with('shippingZone')->get()->toJson();
        return $shippings;
    }
}
