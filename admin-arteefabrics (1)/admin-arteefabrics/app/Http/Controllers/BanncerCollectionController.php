<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\BanncerCollection;

class BanncerCollectionController extends Controller
{
    public function index()
    {
        $bannerCollections = BanncerCollection::first();
        return view('admin.bannercollection.index', compact('bannerCollections'));
    }
    public function create()
    {
        return view('admin.bannercollection.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            // 'left_image' => 'required',
            // 'right_image' => 'required',
            'right_image_title' => 'required',
            'right_image_description' => 'required',
        ]);
        
        if ($request->hasFile('left_image')) {
            $file = $request->file('left_image');
            $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $request->left_image = $filename;
            $destinationPath = public_path('banner_images');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            $file->move($destinationPath, $filename);
            $file_left = 'banner_images/' . $filename;
        }
        if ($request->hasFile('right_image')) {
            $file = $request->file('right_image');
            $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $request->right_image = $filename;
            $destinationPath = public_path('banner_images');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            $file->move($destinationPath, $filename);
            $file_right = 'banner_images/' . $filename;
        }   

        $bannerCollection = BanncerCollection::first();
        if($bannerCollection){
            $bannerCollection->title = $request->title;
            $bannerCollection->description = $request->description;
            if($request->hasFile('left_image')){
                $bannerCollection->left_image = $file_left;
            }
            if($request->hasFile('right_image')){
                $bannerCollection->right_image = $file_right;
            }
            $bannerCollection->right_image_title = $request->right_image_title;
            $bannerCollection->right_image_description = $request->right_image_description;
            $bannerCollection->save();
        }else{
            $bannerCollection = new BanncerCollection();
            $bannerCollection->title = $request->title;
            $bannerCollection->description = $request->description;
            $bannerCollection->left_image = $file_left;
            $bannerCollection->right_image = $file_right;
            $bannerCollection->right_image_title = $request->right_image_title;
            $bannerCollection->right_image_description = $request->right_image_description;
            $bannerCollection->save();
        }
        return redirect()->route('admin.bannercollection.index')->with('success', 'Banner Collection created successfully');
    }
    public function edit($id){
        $bannerCollection = BanncerCollection::find($id);
        return view('admin.bannercollection.create', compact('bannerCollection'));
    }
    
}
