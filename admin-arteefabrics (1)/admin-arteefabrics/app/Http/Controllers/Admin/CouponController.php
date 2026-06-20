<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Coupon;
use App\DataTables\CouponDataTable;

class CouponController extends Controller
{
    public function index(CouponDataTable $dataTable)
    {
        return $dataTable->render('admin.coupons.index');
    }

    public function create()
    {
        return view('admin.coupons.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|unique:coupons,code',
            'description' => 'required',
            'discount_type' => 'required|in:percent,fixed',
            'discount_value' => 'required|numeric',
            'min_order_amount' => 'nullable|numeric',
            'expires_at' => 'nullable|date',
        ]);
        Coupon::create($validated);
        return redirect()->route('coupons.index')->with('success', 'Coupon created successfully.');
    }

    public function edit($id)
    {
        $coupon = Coupon::findOrFail($id);
        return view('admin.coupons.edit', compact('coupon'));
    }

    public function update(Request $request, $id)
    {
        $coupon = Coupon::findOrFail($id);
        $validated = $request->validate([
            'code' => 'required|unique:coupons,code,' . $coupon->id,
            'description' => 'required',
            'discount_type' => 'required|in:percent,fixed',
            'discount_value' => 'required|numeric',
            'min_order_amount' => 'nullable|numeric',
            'expires_at' => 'nullable|date',
        ]);
        $coupon->update($validated);
        return redirect()->route('coupons.index')->with('success', 'Coupon updated successfully.');
    }

    public function destroy($id)
    {
        Coupon::destroy($id);
        return redirect()->route('coupons.index')->with('success', 'Coupon deleted successfully.');
    }

    public function show($id)
    {
        $coupon = Coupon::findOrFail($id);
        return view('admin.coupons.show', compact('coupon'));
    }
}
