<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu; // Assuming you have a Menu model to interact with the database
class MenuController extends Controller
{
    
    // This controller will handle menu management functionalities
    // Currently, it is empty and can be extended later as needed.
    
    public function index()
    {
        // $menuItems = Menu::whereNull('parent_id')->orderBy('order')->get();
        // $menuTree = $menuItems->map(function ($item) {
        //     return [
        //         'title' => $item->title,
        //         'url' => $item->url,
        //         'children' => $item->children->map(function ($child) {
        //             return [
        //                 'title' => $child->title,
        //                 'url' => $child->url,
        //             ];
        //         })
        //     ];
        // });
        // return response()->json($menuTree);

            $menus = Menu::all();
        return view('menu.index', compact('menus'));


        // Logic to display the menu management page can be added here
        // return view('admin.menu.index');
    }
    public function create()
    {
        // Logic to show the form for creating a new menu item
        return view('menu.create');
    }
    public function store(Request $request)
    {
        // Logic to store a new menu item in the database
        // return $request->all();
        $menu = new Menu();
        $menu->title = $request->input('title');
        $menu->url = $request->input('url');
        $menu->menu_type = $request->input('menu_type');
        $sub_menu = [];
        if($request->input('submenus_title')) {
            $sub = $request->input('submenus_title');
            foreach($sub as $key => $title) {
                $sub_menu[] = [
                    'title' => $title,
                    'url' => $request->input('submenus_url')[$key],
                ];
            }
        }
        $menu->submenus = json_encode($sub_menu);
        $menu->save();
        return redirect()->route('admin.menu.index')->with('success', 'Menu item created successfully.');
    }
    public function edit($id)
    {
        // Logic to show the form for editing an existing menu item
        $menu = Menu::findOrFail($id);
        return view('menu.edit', compact('menu'));
    }
    public function update(Request $request, $id)
    {
        // Logic to update an existing menu item in the database
        $menu = Menu::findOrFail($id);
        $menu->title = $request->input('title');
        $menu->url = $request->input('url');
        $sub_menu = [];
        if($request->input('submenus_title')) {
            $sub = $request->input('submenus_title');
            foreach($sub as $key => $title) {
                $sub_menu[] = [
                    'title' => $title,
                    'url' => $request->input('submenus_url')[$key],
                ];
            }
        }
        $menu->submenus = json_encode($sub_menu);
        $menu->save();

        return redirect()->route('admin.menu.index')->with('success', 'Menu item updated successfully.');
    }
    public function destroy($id)
    {
        // Logic to delete an existing menu item from the database
        $menu = Menu::findOrFail($id);
        $menu->delete();    
        return redirect()->route('admin.menu.index')->with('success', 'Menu item deleted successfully.');
    }


}
