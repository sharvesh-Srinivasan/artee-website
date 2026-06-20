<?php

namespace App\Http\Controllers;

use App\Models\Bunny;
use Illuminate\Http\Request;

class BunnyController extends Controller
{
    public function index()
    {
        $bunny = Bunny::first();
        return view('bunny.index' , compact('bunny'));
    }

    public function save(Request $request)
    {
        $validated = $request->validate([
            'storage_zone' => 'required|string',
            'storage_password' => 'required|string',
            'storage_region' => 'required|string',
            'cdn_url' => 'required|url',
        ]);

        $bunny = Bunny::first();

        if ($bunny) {
            $bunny->update($validated);
        } else {
            Bunny::create($validated);
        }

        return redirect()->back()->with('success', 'BunnyCDN settings saved successfully.');
    }
}
