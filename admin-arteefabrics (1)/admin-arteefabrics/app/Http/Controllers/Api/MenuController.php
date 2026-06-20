<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Menu; // Assuming you have a Menu model to interact with the database
use App\Models\OrderTracking; // Assuming you have an OrderTracking model for order tracking
use App\Models\BanncerCollection;
use Validator;
class MenuController extends Controller
{
    
    // This controller will handle menu management functionalities
    // Currently, it is empty and can be extended later as needed.
    
    public function index()
    {
        try {
            // $menus = Menu::get()->select('id', 'title', 'url', 'menu_type', 'submenus')->toArray();
            $menus = Menu::select('id', 'title', 'url', 'menu_type', 'submenus')
            ->get()
            ->map(function ($menu) {
                $menu->submenus = json_decode($menu->submenus, true) ?? [];
                return $menu;
            })
            ->toArray();
            return response()->json($menus);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to fetch menu items'], 500);
        }
        
        // $menuItems = Menu::whereNull('parent_id')->orderBy('order')->get();
        // $menuTree = $menuItems->map(function ($item) {
        //     return [
        //         'title' => $item->title,
        //         'url' => $item->url,
        //         'children' => $item->children->map(function ($child) {
        //             return [
        //                 'title' => $child->title,
        //                 'url' => $child->url,
        //             ];
        //         })
        //     ];
        // });
        // return response()->json($menuTree);
    }
    public function orderTracking(Request $request)
    {

        $validator = Validator::make($request->all() ,[
            'order_id' => 'required|string',
        ]);

        if($validator->fails()){
            return response()->json(['error' => $validator->errors()], 422);
        }

        $orderTracking = OrderTracking::where('order_id', $request->order_id)->first();

        if (!$orderTracking) {
            return response()->json(['error' => 'Order not found'], 404);
        }
        return response()->json($orderTracking);
    }

    public function bannerCollection()
    {
        $bannerCollection = BanncerCollection::first() ?? [];
        $bannerCollection->left_image = url($bannerCollection->left_image) ?? '';
        $bannerCollection->right_image = url($bannerCollection->right_image) ?? '';
        return response()->json($bannerCollection);
    }
    


}
