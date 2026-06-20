<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OrderTracking;
use Illuminate\Support\Str;

class OrderTrackingController extends Controller
{
    //
    public function index()
    {
        // Logic to display order tracking page
         $orderTracking = OrderTracking::first();
        // return $orderTracking;
        return view('order-tracking.index',compact('orderTracking'));
    }
    public function store(Request $request)
    {
           

          if ($request->hasFile('order_image')) {
              $order = OrderTracking::first();
            $file = $request->file('order_image');
            $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
             $request->order_image = $filename;
            $destinationPath = public_path('order_images');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            $file->move($destinationPath, $filename);
            $file = 'order_images/' . $filename;
        }else{
            $order = OrderTracking::first();
            $file = $order->order_image;
        }
        if($order){
            $order->delete();
        }
        $order  = OrderTracking::create($request->all());
        $order->order_image = $file ?? null;
        $order->save();


        // return $request->all();

        // Store logic here...

        return redirect()->route('admin.order-tracking.index')->with('success', 'Order tracking created successfully.');
    }
    
    }