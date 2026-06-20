<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\supportSession;

class SupportSessionController extends Controller
{
    
    public function index()
    {
        // Logic to list support sessions
        $menus = supportSession::all();
        return view('support.index', compact('menus'));
    //     return view('support.index');
    }
    public function create()
    {
        // Logic to show form for creating a new support session
        return view('support.create');
    }
    public function store(Request $request)
    {
        // Logic to store a new support session
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'icon' => 'required',
        ]);
       supportSession::create($data);

        return redirect()->route('admin.support.sessions.index')->with('success', 'Support session created successfully.');
    }
    public function edit($id)
    {
        // Logic to show form for editing a support session
        $menu = SupportSession::findOrFail($id);
        return view('support.edit', compact('menu'));
    }
    public function update(Request $request, $id)
    {
        // Logic to update a support session
        $session = SupportSession::findOrFail($id);
       $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'icon' => 'required',
        ]);  
        $session->update($data);
        return redirect()->route('admin.support.sessions.index')->with('success', 'Support session updated successfully.');
    }
    public function destroy($id)
    {
        // Logic to delete a support session
        $session = SupportSession::findOrFail($id);
        $session->delete();
        return redirect()->route('admin.support.sessions.index')->with('success', 'Support session deleted successfully.');
    }
}
