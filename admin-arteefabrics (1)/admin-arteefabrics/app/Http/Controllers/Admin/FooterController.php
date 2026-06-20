<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Footer;
use Illuminate\Http\Request;

class FooterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit()
    {
        $footer = Footer::first();
        return view('admin.footer.edit', compact('footer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $footer = Footer::first();
        if (!$footer) {
            $footer = new Footer();
        }
        $data = $request->validate([
            'company_name' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:255',
            'social_links' => 'nullable|array',
            'social_links.*' => 'nullable|url',
            'info_links' => 'nullable|array',
            'info_links.*.label' => 'nullable|string|max:255',
            'info_links.*.url' => 'nullable|url',
            'customer_links' => 'nullable|array',
            'customer_links.*.label' => 'nullable|string|max:255',
            'customer_links.*.url' => 'nullable|url',
            'newsletter_text' => 'nullable|string|max:255',
            'copyright' => 'nullable|string|max:255',
            'footer_color' => 'nullable|string|max:255',
            'header_color' => 'nullable|string|max:255',
            'map_link' => 'nullable|string|max:255',
            'site_name' => 'nullable|string|max:255',
            'site_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        $footer->fill($data);
        if ($request->hasFile('site_logo')) {
            $logoPath = config('app.url') . "/storage/" . $request->file('site_logo')->store('logos', 'public');
            $footer->site_logo = $logoPath;
        }
        $footer->save();
        return redirect()->back()->with('success', 'Footer updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
