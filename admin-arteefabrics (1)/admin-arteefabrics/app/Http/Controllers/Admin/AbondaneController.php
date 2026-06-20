<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use Illuminate\Http\Request;

class AbondaneController extends Controller
{
    public function index()
    {
        $data['abondanes'] = CartItem::latest()->paginate(10);
        return view('admin.abondane.index' , $data);
    }
}
