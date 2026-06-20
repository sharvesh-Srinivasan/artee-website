<?php

namespace App\Http\Controllers;

use App\Models\ShippingZone;
use Illuminate\Http\Request;
use App\DataTables\ShippingZoneDataTable;
use Yajra\DataTables\Facades\DataTables;

class ShippingZoneController extends Controller
{
    public function index(\App\DataTables\ShippingZoneDataTable $dataTable)
    {
        return $dataTable->render('admin.shipping_zones.index');
    }

    /**
     * Display a listing of shipping zones with DataTables.
     */
    public function indexDataTable(ShippingZoneDataTable $dataTable)
    {
        return $dataTable->render('admin.shipping_zones.index');
    }
    

    public function create()
    {
        return view('admin.shipping_zones.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'regions' => 'required|string', // comma-separated regions
            'rate' => 'required|numeric|min:0',
            'method' => 'nullable|string', // optional: shipping method, default "Flat"
            'free_shipping_over' => 'nullable|numeric|min:0',
        ]);
    
        // Create shipping zone first
        $zone = ShippingZone::create([
            'name' => $request->name,
            'regions' =>
                array_filter(array_map('trim', explode(',', $request->input('regions')))),
        ]);
    
        // Create related shipping rate record
        $zone->rate()->create([
            'method' => $request->method ?? 'Flat',
            'rate' => $request->rate,
            'free_shipping_over' => $request->free_shipping_over,
        ]);
    
        return redirect()->route('shipping-zones.index')->with('success', 'Shipping zone and rates created successfully.');
    }
    

    public function edit(ShippingZone $shippingZone)
    {
        return view('admin.shipping_zones.edit', compact('shippingZone'));
    }
    
    public function update(Request $request, ShippingZone $shippingZone)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'regions' => 'required|string',
            'rate' => 'required|numeric|min:0',
        ]);
    
        // Update zone fields
        $shippingZone->update([
            'name' => $request->name,
            'regions' => json_encode(array_filter(array_map('trim', explode(',', $request->regions)))),
        ]);
    
        // Update or create shipping rate (assuming 1 rate per zone)
        $shippingRate = $shippingZone->shippingRates()->first();
    
        if ($shippingRate) {
            $shippingRate->update([
                'rate' => $request->rate,
            ]);
        } else {
            $shippingZone->shippingRates()->create([
                'method' => 'Flat', // or whatever default
                'rate' => $request->rate,
            ]);
        }
    
        return redirect()->route('shipping-zones.index')->with('success', 'Shipping zone updated successfully.');
    }
    

    public function destroy(ShippingZone $shippingZone)
    {
        $shippingZone->delete();
        return redirect()->route('shipping-zones.index')->with('success', 'Shipping zone deleted.');
    }
}
