<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HeroSlider;
use Illuminate\Support\Facades\DB;
use App\Services\BunnyCDNService;
use App\DataTables\HeroSliderDataTable;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Storage;



class HeroSliderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
  // app/Http/Controllers/Admin/HeroSliderController.php

  // app/Http/Controllers/Api/HeroSliderController.php
public function apiIndex()
{
    $sliders = HeroSlider::with('image_media')->get();

    $response = $sliders->map(function ($slider) {
        $customProperties = json_decode(optional($slider->image_media)->custom_properties, true) ?? [];
        $cdnUrl = $customProperties['cdn_url'] ?? null;

        return [
            'subheading' => $slider->subheading,
            'heading' => $slider->heading,
            'btnText' => $slider->button_text,
            'imgSrc' => $cdnUrl,
        ];
    });

    return response()->json($response);
}


public function index(\App\DataTables\HeroSliderDataTable $dataTable)
{
    return $dataTable->render('admin.hero_sliders.index');
}

public function create() {
    return view('admin.hero_sliders.create');
}

public function store(Request $request) {
    $data = $request->validate([
        'subheading' => 'nullable|string',
        'heading' => 'required|string',
        'button_text' => 'nullable|string',
        'image_media_id' => 'required',
        'image_alt' => 'nullable|string|max:255',
    ]);

    // Create new HeroSlider
    $slider = HeroSlider::create($data);

    // Optional SEO save
    \SEO\Seo::save($slider, route('hero-sliders.show', $slider->slug), [
        'title' => $slider->heading,
    ]);

    return redirect()->route('hero-sliders.index')->with('success', 'Slider created.');
}


public function edit(HeroSlider $heroSlider) {
    return view('admin.hero_sliders.edit', compact('heroSlider'));
}

public function update(Request $request, HeroSlider $heroSlider) {
    $data = $request->validate([
        'subheading' => 'nullable|string',
        'heading' => 'required|string',
        'button_text' => 'nullable|string',
        'image_media_id' => 'nullable',
        'image_alt' => 'nullable|string|max:255',
    ]);



    $heroSlider->update($data);

    // Save SEO metadata
    \SEO\Seo::save($heroSlider, route('hero-sliders.show', $heroSlider->slug), [
        'title' => $heroSlider->heading
    ]);

    return redirect()->route('hero-sliders.index')->with('success', 'Slider updated.');
}

public function destroy(HeroSlider $heroSlider) {
    if ($heroSlider->image) {
        // Storage::disk('public')->delete($heroSlider->image);
    }
    $heroSlider->delete();
    return redirect()->route('hero-sliders.index')->with('success', 'Slider deleted.');
}

/**
 * Display hero sliders with DataTables
 */
public function datatable(HeroSliderDataTable $dataTable)
{
    return $dataTable->render('admin.hero_sliders.index');
}

public function getData(HeroSliderDataTable $dataTable)
{
    return $dataTable->ajax();
}

/**
 * Display the specified hero slider by slug (for frontend).
 */
public function show($slug)
{
    $slider = HeroSlider::where('slug', $slug)->firstOrFail();

    // Save SEO metadata
    \SEO\Seo::save($slider, route('hero-sliders.show', $slider->slug), [
        'title' => $slider->heading,
        'images' => [
            $slider->getImageUrl()
        ]
    ]);

    // Return view for frontend display
    return view('hero-sliders.show', compact('slider'));
}

}
