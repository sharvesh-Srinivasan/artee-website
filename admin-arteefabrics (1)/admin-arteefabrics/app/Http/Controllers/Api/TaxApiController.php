<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tax;
use Illuminate\Http\Request;

class TaxApiController extends Controller
{
    // GET /api/taxes
    public function index()
    {
        $taxes = Tax::all(['id' , 'state', 'tax']);
        return response()->json($taxes);
    }

    // GET /api/taxes/{state}
    public function show($state)
    {
        $tax = Tax::where('state', $state)->first();
        if (!$tax) {
            return response()->json(['message' => 'Tax not found for state'], 404);
        }
        return response()->json([
            'state' => $tax->state,
            'tax' => $tax->tax,
        ]);
    }
} 