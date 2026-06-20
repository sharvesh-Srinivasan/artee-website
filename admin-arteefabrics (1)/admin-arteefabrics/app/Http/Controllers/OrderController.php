<?php

namespace App\Http\Controllers;

use App\Models\OrderTracking;
use App\Models\OrderTrackingLog;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Models\CartItem;
use App\Models\Product;
use App\DataTables\OrderDataTable;
use Yajra\DataTables\Facades\DataTables;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Models\Tax;

class OrderController extends Controller
{
    public function incomplete()
    {
        $cartItems = CartItem::with(['product', 'user'])
            ->whereHas('product')
            ->whereHas('user')
            ->latest()
            ->get();
    
        return view('incomplete', compact('cartItems'));
    }
    
    public function edit($id)
    {
        $cartItem = CartItem::with(['user', 'product'])->findOrFail($id);
        $products = Product::all();
        return view('admin.cart.edit', compact('cartItem', 'products'));
    }

    /**
     * Update the specified cart item in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
            'product_id' => 'required|exists:products,id',
        ]);

        $cartItem = CartItem::findOrFail($id);
        $cartItem->update([
            'product_id' => $request->product_id,
            'quantity' => $request->quantity,
        ]);

        return redirect()->route('admin.cart.index')->with('success', 'Cart item updated successfully.');
    }

    /**
     * Remove the specified cart item from storage.
     */
    public function destroy($id)
    {
        $cartItem = CartItem::findOrFail($id);
        $cartItem->delete();

        return redirect()->route('admin.cart.index')->with('success', 'Cart item deleted successfully.');
    }

    public function getCart(Request $request)
    {
        $cartItems = CartItem::with('product')
            ->where('user_id', $request->user()->id)
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'productId' => $item->id,
                    'title' => $item->product->title,
                    'imgSrc' => $item->product->img_src,
                    'price' => $item->product->price,
                    'quantity' => $item->quantity,
                ];
            });

        return response()->json($cartItems);
    }
    public function removeItem($id, Request $request)
    {
        $item = CartItem::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->first();

        if (!$item) {
            return response()->json(['message' => 'Item not found'], 404);
        }

        $item->delete();
        return response()->json(['message' => 'Item removed successfully']);
    }

    public function orders(\App\DataTables\OrderDataTable $dataTable)
    {
        return $dataTable->render('orders');
    }

    public function updateStatus(Request $request, $id)
    {
        \DB::table('orders')->where('id', $id)->update([
            'order_status' => $request->order_status,
        ]);

        return response()->json(['success' => true]);
    }


    public function getOrderDetails($id)
    {
        $data['order'] = Order::with(['address', 'orderDetails.product' , 'tax' , 'coupon' , 'orderTracking' , 'orderTrackingLog'])->findOrFail($id);
        $data['transaction'] = Transaction::where('order_id', $id)->first();
        return view('orderdetails' , $data);
    }

    /**
     * Display orders with DataTables
     */
    public function datatable(OrderDataTable $dataTable)
    {
        

        return $dataTable->render('orders');
    }

    /**
     * Get orders data for DataTables AJAX request
     */
    public function getData(OrderDataTable $dataTable)
    {
        return $dataTable->ajax();
    }

    public function exportCsv()
    {
        $orders = \App\Models\Order::with(['address', 'orderDetails.product'])->get();
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="orders.csv"',
        ];
        $columns = ['ID', 'Customer', 'City', 'Products', 'Total', 'Status', 'Date'];
        $callback = function() use ($orders, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            foreach ($orders as $order) {
                fputcsv($file, [
                    $order->id,
                    $order->address->first_name ?? '',
                    $order->address->city ?? '',
                    $order->orderDetails->map(fn($d) => $d->product->title)->implode(', '),
                    $order->total_amount,
                    $order->order_status,
                    $order->created_at,
                ]);
            }
            fclose($file);
        };
        return new StreamedResponse($callback, 200, $headers);
    }

    public function storeOrUpdate(Request $request, $orderId)
    {
        $data = $request->validate([
            'shipping_method' => 'nullable|string|max:255',
            'carrier' => 'nullable|string|max:255',
            'tracking_number' => 'nullable|string|max:255',
            'tracking_link' => 'nullable|string|max:255',
            'shipping_status' => 'nullable|string|max:255',
            'shipping_date' => 'nullable|date',
            'estimated_delivery' => 'nullable|date',
        ]);

        // Find existing or create new
        $tracking = OrderTracking::firstOrNew(['order_id' => $orderId]);
        $oldStatus = $tracking->shipping_status;

        $tracking->fill($data);
        $tracking->order_id = $orderId;
        $tracking->save();

        // Log status change
        if ($oldStatus !== $tracking->shipping_status && $tracking->shipping_status) {
            OrderTrackingLog::create([
                'order_id' => $orderId,
                'order_tracking_id' => $tracking->id,
                'status' => $tracking->shipping_status,
            ]);
        }

        return redirect()->back()->with('success', 'Shipping & Tracking info saved successfully.')->with('showTrackingModal', true);
    }

    public function adminNote(Request $request, $orderId)
    {
        $data = $request->validate([
            'admin_note' => 'nullable|max:255',
        ]);

\DB::table('orders')
    ->where('id', $orderId)
    ->update(['admin_note' => $data['admin_note'] ?? null]);


        return redirect()->back()->with('success', 'Admin note saved successfully.');
    }
}

