<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\CartItem;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class CouponController extends Controller
{
    /**
     * Apply coupon code to cart
     */
    public function apply(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'code' => 'required|string|max:50',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'error' => true,
                    'message' => 'Please enter a coupon code',
                    'details' => $validator->errors()
                ], 422);
            }

            $user = Auth::user();
            $guestId = $request->guest_token;
            if (!$guestId && !$user) {
                return response()->json([
                    'error' => true,
                    'message' => 'Guest token is required for guest checkout.'
                ], 400);
            }

            $code = strtoupper(trim($request->code));

            // Find coupon (check expiry too)
            $coupon = Coupon::where('code', $code)
                ->where(function ($q) {
                    $q->whereNull('expires_at')->orWhere('expires_at', '>=', Carbon::now());
                })
                ->first();

            if (!$coupon) {
                return response()->json([
                    'error' => true,
                    'message' => 'Invalid or expired coupon code'
                ], 404);
            }

            // Get cart items
            $cartItems = $user
                ? CartItem::where('user_id', $user->id)->with('product')->get()
                : CartItem::where('guest_id', $guestId)->with('product')->get();

            if ($cartItems->isEmpty()) {
                return response()->json([
                    'error' => true,
                    'message' => 'Cart is empty'
                ], 400);
            }

            // Check if already used
            $usageExists = $coupon->couponUsages()
                ->where(function ($query) use ($user, $guestId) {
                    if ($user) {
                        $query->where('user_id', $user->id);
                    } else {
                        $query->where('guest_id', $guestId);
                    }
                })
                ->exists();

            if ($usageExists) {
                return response()->json([
                    'error' => true,
                    'message' => 'Coupon already used'
                ], 400);
            }

            // Subtotal
            $subtotal = $cartItems->sum('total_price');

            // Minimum order check
            if ($coupon->min_order_amount && $subtotal < $coupon->min_order_amount) {
                return response()->json([
                    'error' => true,
                    'message' => "Minimum order amount of $" . $coupon->min_order_amount . " required"
                ], 400);
            }

            // Calculate discount
            if ($coupon->discount_type === 'percent') {
                $discountAmount = ($subtotal * $coupon->discount_value) / 100;
            } else {
                $discountAmount = $coupon->discount_value;
            }

            // Cap discount (shouldn’t exceed subtotal)
            $discountAmount = min($discountAmount, $subtotal);

            // Apply per item discount
            $perItemDiscount = $cartItems->count() > 0 ? $discountAmount / $cartItems->count() : 0;
            foreach ($cartItems as $item) {
                $item->discount_amount = $perItemDiscount;
                $item->total_price = max(0, ($item->product ? $item->product->price : 0) * ($item->quantity ?? 1) - $perItemDiscount);
                $item->save();
            }

            // Save coupon usage
            $coupon->couponUsages()->create([
                'user_id' => $user ? $user->id : null,
                'guest_id' => $guestId,
                'discount_amount' => $discountAmount,
                'used_at' => Carbon::now(),
            ]);

            return response()->json([
                'error' => false,
                'message' => 'Coupon applied successfully',
                'coupon' => [
                    'id' => $coupon->id,
                    'code' => $coupon->code,
                    'name' => $coupon->name,
                    'description' => $coupon->description,
                    'discount_type' => $coupon->discount_type,
                    'discount_value' => $coupon->discount_value,
                    'discount_amount' => $discountAmount,
                    'minimum_order_amount' => $coupon->min_order_amount,
                    'expires_at' => $coupon->expires_at,
                ],
                'cart_summary' => [
                    'subtotal' => $subtotal,
                    'discount' => $discountAmount,
                    'total' => $subtotal - $discountAmount,
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => true,
                'message' => 'Failed to apply coupon',
                'details' => $e->getMessage()
            ], 500);
        }
    }


    /**
     * Remove coupon from cart
     */
    public function remove(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'code' => 'required|string|max:50',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'error' => true,
                    'message' => 'Validation failed',
                    'details' => $validator->errors()
                ], 422);
            }

            $user = Auth::user();
            $guestId = $request->guest_token; // should ideally come from request

            $code = strtoupper(trim($request->code));

            // Find coupon
            $coupon = Coupon::where('code', $code)->first();
            if (!$coupon) {
                return response()->json([
                    'error' => true,
                    'message' => 'Invalid coupon code'
                ], 404);
            }

            // Get cart items
            if ($user) {
                $cartItems = CartItem::where('user_id', $user->id)->with('product')->get();
            } else {
                $cartItems = CartItem::where('guest_id', $guestId)->with('product')->get();
            }

            if ($cartItems->isEmpty()) {
                return response()->json([
                    'error' => true,
                    'message' => 'Cart is empty'
                ], 400);
            }

            // Find coupon usage
            $usage = $coupon->couponUsages()
                ->where(function ($query) use ($user, $guestId) {
                    if ($user) {
                        $query->where('user_id', $user->id);
                    } else {
                        $query->where('guest_id', $guestId);
                    }
                })
                ->first();

            if (!$usage) {
                return response()->json([
                    'error' => true,
                    'message' => 'Coupon not applied to this cart'
                ], 400);
            }

            // Reset discounts on cart items
            foreach ($cartItems as $item) {
                $item->discount_amount = 0;
                $item->total_price = ($item->product ? $item->product->price : 0) * ($item->quantity ?? 1);
                $item->save();
            }

            // Delete coupon usage
            $usage->delete();

            // Recalculate subtotal after removal
            $subtotal = $cartItems->sum('total_price');

            return response()->json([
                'error' => false,
                'message' => 'Coupon removed successfully',
                'coupon' => [
                    'id' => $coupon->id,
                    'code' => $coupon->code,
                    'name' => $coupon->name,
                ],
                'cart_summary' => [
                    'subtotal' => $subtotal,
                    'discount' => 0,
                    'total' => $subtotal,
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => true,
                'message' => 'Failed to remove coupon',
                'details' => $e->getMessage()
            ], 500);
        }
    }


    /**
     * Get available coupons for user or guest
     */
    public function available(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();
            $guestId = $request->input('guest_token');
            if (!$guestId && !$user) {
                return response()->json([
                    'error' => true,
                    'message' => 'Guest token is required for guest checkout.'
                ], 400);
            }
            
            $coupons = Coupon::where('expires_at', '>=', Carbon::now())
                
                ->get()
                ->filter(function ($coupon) use ($user, $guestId) {
                    // If user is logged in, check by user, else by guest/session
                    if ($user) {
                        return $coupon->canBeUsedByUser($user->id);
                    } else {
                        return method_exists($coupon, 'canBeUsedByGuest') ? $coupon->canBeUsedByGuest($guestId) : true;
                    }
                })
                ->map(function ($coupon) {
                    return [
                        'id' => $coupon->id,
                        'code' => $coupon->code,
                        'name' => $coupon->name,
                        'description' => $coupon->description,
                        'discount_type' => $coupon->discount_type,
                        'discount_value' => $coupon->discount_value,
                        'minimum_order_amount' => $coupon->min_order_amount,
                        'expires_at' => $coupon->expires_at->format('Y-m-d H:i:s'),
                    ];
                });

            return response()->json([
                'error' => false,
                'coupons' => $coupons
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => true,
                'message' => 'Failed to fetch available coupons',
                'details' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Validate coupon code
     */
    public function validateCoupon(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'code' => 'required|string|max:50',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'error' => true,
                    'message' => 'Validation failed',
                    'details' => $validator->errors()
                ], 422);
            }

            $user = Auth::user();
            $guestId = $request->input('guest_token');
            if (!$guestId) {
                return response()->json([
                    'error' => true,
                    'message' => 'Guest token is required for guest checkout.'
                ], 400);
            }
            $code = strtoupper(trim($request->code));

            $coupon = Coupon::where('code', $code)
                ->where('expires_at', '>=', Carbon::now())
                ->first();

            if (!$coupon) {
                return response()->json([
                    'error' => true,
                    'message' => 'Invalid or expired coupon code'
                ], 404);
            }

            $validation = [
                'is_valid' => $coupon->isValid(),
                'can_be_used' => $user ? $coupon->canBeUsedByUser($user->id) : (method_exists($coupon, 'canBeUsedByGuest') ? $coupon->canBeUsedByGuest($guestId) : true),
                'message' => '',
            ];

            if (!$validation['is_valid']) {
                $validation['message'] = 'Coupon is not valid or has expired';
            } elseif (!$validation['can_be_used']) {
                $validation['message'] = 'You have already used this coupon maximum times';
            } else {
                $validation['message'] = 'Coupon is valid';
            }

            return response()->json([
                'error' => false,
                'validation' => $validation,
                'coupon' => [
                    'id' => $coupon->id,
                    'code' => $coupon->code,
                    'name' => $coupon->name,
                    'description' => $coupon->description,
                    'discount_type' => $coupon->discount_type,
                    'discount_value' => $coupon->discount_value,
                    'minimum_order_amount' => $coupon->min_order_amount,
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => true,
                'message' => 'Failed to validate coupon',
                'details' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get the currently applied coupon for the user or guest
     * @param Request $request
     * @return JsonResponse
     */
    public function getApplied(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();
            $guestId = $request->input('guest_token');
            if (!$user && !$guestId) {
                return response()->json([
                    'error' => true,
                    'message' => 'User or guest token required.'
                ], 400);
            }

            $query = \App\Models\CouponUsage::query();
            if ($user) {
                $query->where('user_id', $user->id);
            } else {
                $query->where('guest_id', $guestId);
            }
            $couponUsage = $query->latest('used_at')->with('coupon')->first();

            if (!$couponUsage || !$couponUsage->coupon) {
                return response()->json([
                    'error' => false,
                    'applied_coupon' => null,
                    'message' => 'No coupon currently applied.'
                ]);
            }

            $coupon = $couponUsage->coupon;
            return response()->json([
                'error' => false,
                'applied_coupon' => [
                    'id' => $coupon->id,
                    'code' => $coupon->code,
                    'name' => $coupon->name,
                    'description' => $coupon->description,
                    'discount_type' => $coupon->discount_type,
                    'discount_value' => (float)$coupon->discount_value,
                    'minimum_order_amount' => $coupon->min_order_amount,
                    'used_at' => $couponUsage->used_at,
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => true,
                'message' => 'Failed to get applied coupon',
                'details' => $e->getMessage()
            ], 500);
        }
    }
}