<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageUrl;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PageUrlController extends Controller
{
    public function pageUrls()
    {
        $urls = PageUrl::all();
        return response()->json(['urls' => $urls]);
    }

    public function index()
    {
        $urls = PageUrl::orderBy('type')->get();
        
        return view('admin.page_urls.index', compact('urls'));
    }

    /**
     * Get single URL
     */
    public function edit($id)
    {
        $url = PageUrl::findOrFail($id);
        
        return view('admin.page_urls.edit', compact('url'));
    }

    /**
     * Update URL
     */
    public function update(Request $request, $id)
    {
        $url = PageUrl::findOrFail($id);


        $request->validate([
            'url' => ['required', 'string', 'max:255', 'regex:/^\/about-us$/']
        ]);

        $url->update($request->only('url'));

        return redirect()->route('page-urls.index')->with('success', 'Page URL updated successfully.');
    }

}
