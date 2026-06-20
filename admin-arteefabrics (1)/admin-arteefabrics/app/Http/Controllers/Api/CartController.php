<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CartItem;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Product;

class CartController extends Controller
{
    // Get all cart items with product info for logged-in user or guest
 public function index(Request $request)
    {
        $user = Auth::user();

        if ($user) {
            $cartItems = CartItem::with([
                'product',
                'product.productVariants',
                'product.img_src_media',
                'product.category',         
                'product.parent'    
            ])
                ->where('user_id', $user->id)
                ->get();
        } else {
            $guestId = $request->input('guest_token');

            if (!$guestId) {
                return response()->json(['message' => 'Guest token required'], 400);
            }

            $cartItems = CartItem::with([
                'product',
                'product.productVariants',
                'product.img_src_media',
                'product.category',         
                'product.parent'    
            ])
                ->where('guest_id', $guestId)
                ->get();
        }

        foreach ($cartItems as $item) {
            if ($item->product && $item->product->img_src_media) {
                $customProperties = json_decode($item->product->img_src_media->custom_properties, true);
                $item->product->img_src = $customProperties['cdn_url'] ?? null;
            } else {
                $item->product->img_src = null;
            }
        }

        return response()->json(['cartItems' => $cartItems]);
    }


    // Add product to cart or update quantity if exists
    public function add(Request $request)
    {
        $user = Auth::user();
        $guestId = $request->input('guest_token');
        if (!$user && !$guestId) {
            return response()->json(['message' => 'Unauthorized or guest token required'], 401);
        }

        $request->validate([
            'productId' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $where = [
            'product_id' => $request->productId,
            'color' => $request->color,
            'size' => $request->size
        ];

        $product = Product::find($request->productId);
        if ($user) {
            $where['user_id'] = $user->id;
        } else {
            $where['guest_id'] = $guestId;
        }

        $cartItem = CartItem::firstOrNew($where);
        $cartItem->quantity = $cartItem->exists ? $cartItem->quantity + $request->quantity : $request->quantity;
        if ($user) {
            $cartItem->user_id = $user->id;
        } else {
            $cartItem->guest_id = $guestId;
        }
        $cartItem->total_price = $product->price;
        $cartItem->ip_address = $request->ip();
        $cartItem->save();

        return response()->json(['message' => 'Product added to cart successfully']);
    }

    // Update quantity for cart item
public function update(Request $request, $productId)
{
    $user = Auth::user();
    $guestId = $request->query('guest_token'); // 👈 from query
    $quantity = $request->query('quantity');   // 👈 from query

    if (!$user && !$guestId) {
        return response()->json(['message' => 'Unauthorized or guest token required'], 401);
    }

    if (!$quantity || $quantity < 1) {
        return response()->json(['message' => 'Quantity must be at least 1'], 422);
    }

    if ($user) {
        $cartItem = CartItem::where('user_id', $user->id)
            ->where('product_id', $productId)
            ->first();
    } else {
        $cartItem = CartItem::where('guest_id', $guestId)
            ->where('product_id', $productId)
            ->first();
    }

    if (!$cartItem) {
        return response()->json(['message' => 'Product not found in cart'], 404);
    }

    $cartItem->quantity = $quantity;
    $cartItem->save();

    return response()->json(['message' => 'Cart item quantity updated']);
}


    // Remove product from cart
    public function remove(Request $request, $productId)
    {
        $user = Auth::user();
        $guestId = $request->input('guest_token');
        if (!$user && !$guestId) {
            return response()->json(['message' => 'Unauthorized or guest token required'], 401);
        }

        if ($user) {
            $deleted = CartItem::where('user_id', $user->id)->where('product_id', $productId)->delete();
        } else {
            $deleted = CartItem::where('guest_id', $guestId)->where('product_id', $productId)->delete();
        }

        if (!$deleted) {
            return response()->json(['message' => 'Product not found in cart'], 404);
        }

        return response()->json(['message' => 'Product removed from cart']);
    }

    // Clear cart (optional)
    public function clear(Request $request)
    {
        $user = Auth::user();
        $guestId = $request->input('guest_token');
        if (!$user && !$guestId) {
            return response()->json(['message' => 'Unauthorized or guest token required'], 401);
        }

        if ($user) {
            CartItem::where('user_id', $user->id)->delete();
        } else {
            CartItem::where('guest_id', $guestId)->delete();
        }

        return response()->json(['message' => 'Cart cleared']);
    }

    public function placeOrder(Request $request)
    {
        $user = Auth::user();
        $guestId = $request->input('guest_token');

        if (!$user && !$guestId) {
            return response()->json(['message' => 'Unauthorized or guest token required'], 401);
        }

        $address = $request->address;
        $discount = $request->discount ?? 0;

        DB::beginTransaction();

        try {
            $addressQuery = DB::table('user_addresses');
            if ($user) {
                $addressQuery->where('user_id', $user->id);
            } else {
                $addressQuery->where('guest_id', $guestId);
            }

            $existingAddress = $addressQuery
                ->where('first_name', $address['first_name'])
                ->where('last_name', $address['last_name'])
                ->where('email', $address['email'])
                ->where('phone', $address['phone'])
                ->where('country', $address['country'])
                ->where('state', $address['state'])
                ->where('city', $address['city'])
                ->where('street', $address['street'])
                ->where('postal_code', $address['postal_code'])
                ->where('note', $address['note'])
                ->first();

            if ($existingAddress) {
                $addressId = $existingAddress->id;
            } else {
                $addressData = [
                    'first_name'  => $address['first_name'],
                    'last_name'   => $address['last_name'],
                    'email'       => $address['email'],
                    'phone'       => $address['phone'],
                    'country'     => $address['country'],
                    'state'       => $address['state'],
                    'city'        => $address['city'],
                    'street'      => $address['street'],
                    'postal_code' => $address['postal_code'],
                    'note'        => $address['note'],
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ];
                if ($user) {
                    $addressData['user_id'] = $user->id;
                } else {
                    $addressData['guest_id'] = $guestId;
                }
                $addressId = DB::table('user_addresses')->insertGetId($addressData);
            }

            if ($user && $guestId) {
                $guestCartItems = DB::table('cart_items')->where('guest_id', $guestId)->get();
                foreach ($guestCartItems as $item) {
                    $existing = DB::table('cart_items')
                        ->where('user_id', $user->id)
                        ->where('product_id', $item->product_id)
                        ->where('color', $item->color)
                        ->where('size', $item->size)
                        ->first();

                    if ($existing) {
                        DB::table('cart_items')
                            ->where('id', $existing->id)
                            ->update([
                                'quantity' => $existing->quantity + $item->quantity,
                                'updated_at' => now()
                            ]);
                    } else {
                        DB::table('cart_items')->insert([
                            'user_id'    => $user->id,
                            'product_id' => $item->product_id,
                            'quantity'   => $item->quantity,
                            'color'      => $item->color,
                            'size'       => $item->size,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
                DB::table('cart_items')->where('guest_id', $guestId)->delete();
            }

            $cartQuery = DB::table('cart_items')->join('products', 'products.id', '=', 'cart_items.product_id');

            if ($user) {
                $cartItems = $cartQuery->where('cart_items.user_id', $user->id)
                    ->select(
                        'cart_items.id as cart_id',
                        'cart_items.product_id',
                        'cart_items.quantity',
                        'cart_items.color',
                        'cart_items.size',
                        'products.price'
                    )->get();
            } else {
                $cartItems = $cartQuery->where('cart_items.guest_id', $guestId)
                    ->select(
                        'cart_items.id as cart_id',
                        'cart_items.product_id',
                        'cart_items.quantity',
                        'cart_items.color',
                        'cart_items.size',
                        'products.price'
                    )->get();
            }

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
                    'quantity'   => $item->quantity,
                    'price'      => $item->price,
                    'color'      => $item->color,
                    'size'       => $item->size,
                    'total'      => $lineTotal,
                    'created_at' => now(),
                    'updated_at' => now()
                ];
            }

            $discount = $request->discount ?? 0;
            $couponId = $request->coupon_id ?? null;   
            $taxId = $request->tax_id ?? null;         
            $taxAmount = 0;

            // Later, after total calculation
            $shippingAmount = ceil($totalQuantity / 3) * 15;

            // Apply tax if taxId exists
            if ($taxId) {
                $taxRate = DB::table('taxes')->where('id', $taxId)->value('tax');
                $taxAmount = (($totalAmount - $discount + $shippingAmount) * $taxRate) / 100;
            }

            $finalAmount = $totalAmount - $discount + $shippingAmount + $taxAmount;

            $orderData = [
                'address_id'      => $addressId,
                'total_amount'    => $totalAmount,
                'discount'        => $discount,
                'coupon_id'       => $couponId,   
                'shipping_amount' => $shippingAmount,
                'tax_id'          => $taxId,      
                'tax_amount'      => $taxAmount,  
                'final_amount'    => $finalAmount,
                'payment_status'  => 'pending',
                'order_status'    => 'pending',
                'created_at'      => now(),
                'updated_at'      => now(),
            ];

            if ($user) {
                $orderData['user_id'] = $user->id;
            } else {
                $orderData['guest_id'] = $guestId;
            }

            $uniqueCriteria = ['address_id' => $addressId, 'order_status' => 'pending'];
            if ($user) $uniqueCriteria['user_id'] = $user->id;
            else $uniqueCriteria['guest_id'] = $guestId;

            $existingOrder = DB::table('orders')->where($uniqueCriteria)->first();

            if ($existingOrder) {
                DB::table('orders')->where('id', $existingOrder->id)->update($orderData);
                $orderId = $existingOrder->id;
            } else {
                $orderId = DB::table('orders')->insertGetId($orderData);
            }

            foreach ($orderDetails as &$detail) {
                $detail['order_id'] = $orderId;
            }
            DB::table('order_details')->upsert(
                $orderDetails,
                ['order_id', 'product_id'],
                ['quantity', 'price', 'color', 'size', 'updated_at']
            );

            if ($user) {
                DB::table('cart_items')->where('user_id', $user->id)->delete();
            } elseif ($guestId) {
                DB::table('cart_items')->where('guest_id', $guestId)->delete();
            }

            DB::commit();

            $order = DB::table('orders')
                ->where('id', $orderId)
                ->select(
                    'id',
                    'total_amount',
                    'discount',
                    'coupon_id',      // ✅ added
                    'shipping_amount',
                    'tax_id',         // ✅ added
                    'tax_amount',     // ✅ added
                    'final_amount',
                    'payment_status',
                    'order_status',
                    'created_at'
                )
                ->first();

            return response()->json([
                'message'         => 'Order placed successfully',
                'order_id'        => $orderId,
                'discount'        => $discount,       
                'shipping_amount' => $shippingAmount, 
                'order'           => $order
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Order failed', 'error' => $e->getMessage()], 500);
        }
    }



    public function orderPayment(Request $request)
    {
        $user = Auth::user();
        $orderId = $request->order_id;

        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'payment_method' => 'required|string',
        ]);

        try {
            DB::table('orders')
                ->where('id', $orderId)
                ->where('user_id', $user->id)
                ->update([
                    'payment_method' => $request->payment_method,
                    'payment_status' => 1, // Assuming 1 = paid
                    'updated_at' => now(),
                ]);

            return response()->json([
                'message' => 'Payment updated successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update payment',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function myOrders(Request $request)
    {
        try {
            $user = Auth::user();

            $count = Order:: where('user_id', $user->id)->count();
            $page = request()->input('page', 1); // Default to page 1
            $perPage = request()->input('per_page', 10); // Default to 10 items per page
            $skip = ($page - 1) * $perPage;
            // Get orders using Query Builder
            $orders =Order::
                where('user_id', $user->id)
                ->skip($skip)
                ->take($perPage)
                ->orderBy('created_at', 'desc')
                ->get(['id', 'created_at', 'order_status', 'total_amount', 'payment_status', 'payment_method']);

            // Format and add total_items from order_details
            $orders = $orders->map(function ($order) {
                $totalItems = DB::table('order_details')
                    ->where('order_id', $order->id)
                    ->sum('quantity'); // Or ->count() if quantity doesn't exist

                return [
                    'id' => $order->id,
                    'order_date' => date('F j, Y', strtotime($order->created_at)),
                    'status' => ucfirst($order->order_status),
                    'payment_method' => ucfirst($order->payment_method ?? 'N/A'),
                    'payment_status' => ucfirst($order->payment_status ?? 'Pending'),
                    'total_amount' => number_format($order->total_amount, 2),
                    'total_items' => $totalItems,
                ];
            });

            return response()->json([
                'data' => $orders,
                'page' => (int) $page,
                'last_page' => (int) ($count / $perPage),
                'total' => $count, 
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Order fetch failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getOrderDetails($id)
    {
        try {
            $user = Auth::user();

            // 1. Get the main order + joined address
            $order = DB::table('orders')
                ->join('user_addresses', 'orders.address_id', '=', 'user_addresses.id')
                ->where('orders.id', $id)
                ->where('orders.user_id', '26')
                ->select(
                    'orders.id',
                    'orders.created_at',
                    'orders.order_status',
                    'orders.payment_status',
                    'orders.total_amount',
                    'orders.discount',
                    'orders.final_amount',
                    'orders.payment_method',
                    'user_addresses.street',
                    'user_addresses.city',
                    'user_addresses.state',
                    'user_addresses.postal_code'
                )
                ->first();

            if (!$order) {
                return response()->json(['message' => 'Order not found'], 404);
            }

            // 2. Get order items with product names
            $items = DB::table('order_details')
                ->join('products', 'order_details.product_id', '=', 'products.id')
                ->where('order_details.order_id', $id)
                ->select(
                    'products.title as product_name',
                    'order_details.quantity',
                    'order_details.color',
                    'order_details.size',
                    'order_details.product_id',
                )
                ->get();

            return response()->json([
                'order' => [
                    'id' => $order->id,
                    'status' => ucfirst($order->order_status),
                    'payment_status' => ucfirst($order->payment_status),
                    'created_at' => date('F j, Y, g:i A', strtotime($order->created_at)),
                    'total_amount' => number_format($order->total_amount, 2),
                    'discount' => number_format($order->discount, 2),
                    'final_amount' => number_format($order->final_amount, 2),
                    'payment_method' => $order->payment_method,
                    'address' => [
                        'line1' => $order->street,
                        'city' => $order->city,
                        'state' => $order->state,
                        'pincode' => $order->postal_code
                    ],
                    'items' => $items
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Something went wrong',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function updateVariants(Request $request, $product_id)
    {
        $user = Auth::user();
        if (!$user && !$request->guest_token) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $request->validate([
            
            'size' => 'nullable|string',
            'color' => 'nullable|string',
        ]);

        
            // Find cart item by user or guest
            $cartItem = null;
            if ($user) {
                $cartItem = CartItem::where('user_id', $user->id)
                    ->where('product_id', $product_id)
                    ->first();
            }
            if (!$cartItem && $request->guest_token) {
                $cartItem = CartItem::where('guest_id', $request->guest_token)
                    ->where('product_id', $product_id)
                    ->first();
            }

            if ($cartItem) {
                
                $cartItem->size = $request->variants['size'] ?? null;
                $cartItem->color = $request->variants['color']   ?? null;
                $cartItem->save();
            
        }

        return response()->json(['message' => 'Cart items updated successfully']);
    }

    public function merge(Request $request)
    {        $user = Auth::user();

        $cartItem = CartItem::where('guest_id', $request->guest_token)
        
        ->first();
        $cartItem->guest_token = null;
        $cartItem->user_id = $user->id;
        $cartItem->save();
        return response()->json(['message' => 'Cart items updated successfully']);

    }
}
