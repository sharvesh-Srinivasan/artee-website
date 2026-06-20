<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OldRedirect;
use Illuminate\Http\Request;

class OldRedirectController extends Controller
{
    public function index()
    {
        $oldRedirects = OldRedirect::latest()->paginate(10);
        return view('admin.old_redirects.index', compact('oldRedirects'));
    }

    public function create()
    {
        return view('admin.old_redirects.old_redirect');
    }

    public function store(Request $request)
    {
        $request->validate([
            'old_url' => 'required',
            'new_url' => 'required',
            'status_code' => 'required|in:301,302',
        ]);

        $store = OldRedirect::create([
            'old_url' => $request->old_url,
            'new_url' => $request->new_url,
            'status_code' => $request->status_code,
        ]);

        return redirect()->route('admin.old-redirects.index')->with('success', 'Old redirect created successfully.');
    }

    public function edit($id)
    {
        $oldRedirect = OldRedirect::findOrFail($id);
        return view('admin.old_redirects.old_redirect', compact('oldRedirect'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'old_url' => 'required',
            'new_url' => 'required',
            'status_code' => 'required|in:301,302',
        ]);

        $redirect = OldRedirect::findOrFail($id);

        $redirect->update([
            'old_url' => $request->old_url,
            'new_url' => $request->new_url,
            'status_code' => $request->status_code,
        ]);

        return redirect()->route('admin.old-redirects.index')->with('success', 'Old redirect updated successfully.');
    }

    public function destroy($id)
    {
        $redirect = OldRedirect::findOrFail($id);
        $redirect->delete();

        return redirect()->route('admin.old-redirects.index')->with('success', 'Old redirect deleted successfully.');
    }
}
