<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;


class OrderController extends Controller
{
    public function placeOrder(Request $request)
    {
        $userId = auth()->id();

        $request->validate([
            'discount' => 'nullable|numeric'
        ]);

        $addressId = DB::table('user_addresses')->insertGetId([
            'user_id' => $userId,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'country' => $request->country,
            'state' => $request->state,
            'city' => $request->city,
            'street' => $request->street,
            'postal_code' => $request->postal_code,
            'note' => $request->note,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $discount = $request->discount ?? 0;

        DB::beginTransaction();

        try {
            $cartItems = DB::table('cart_items')
                ->join('products', 'products.id', '=', 'cart_items.product_id')
                ->where('cart_items.user_id', $userId)
                ->select(
                    'cart_items.id as cart_id',
                    'cart_items.product_id',
                    'cart_items.quantity',
                    'products.price'
                )
                ->get();

            if ($cartItems->isEmpty()) {
                return response()->json(['message' => 'Cart is empty'], 400);
            }

            $totalAmount = 0;
            $totalQuantity = 0;
            $orderDetails = [];

            foreach ($cartItems as $item) {
                $lineTotal = $item->price * $item->quantity;
                $totalAmount += $lineTotal;
                $totalQuantity += $item->quantity;

                $orderDetails[] = [
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                    'total' => $lineTotal
                ];
            }

            // ✅ Shipping cost calculation
            $shippingAmount = ceil($totalQuantity / 3) * 15;

            // ✅ Final amount (subtotal - discount + shipping)
            $finalAmount = $totalAmount - $discount + $shippingAmount;

            $orderId = DB::table('orders')->insertGetId([
                'user_id' => $userId,
                'shipping_address' => $request->shipping_address,
                'address_id' => $addressId,
                'total_amount' => $totalAmount,
                'discount' => $discount,
                'shipping_amount' => $shippingAmount, // ✅ add shipping
                'final_amount' => $finalAmount,
                'payment_status' => 'pending',
                'order_status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($orderDetails as $detail) {
                $detail['order_id'] = $orderId;
                $detail['created_at'] = now();
                $detail['updated_at'] = now();
                DB::table('order_details')->insert($detail);
            }

            DB::table('cart_items')->where('user_id', $userId)->delete();

            DB::commit();

            return response()->json([
                'message' => 'Order placed successfully',
                'order_id' => $orderId,
                'shipping_amount' => $shippingAmount,
                'final_amount' => $finalAmount
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Order failed', 'error' => $e->getMessage()], 500);
        }
    }

}
