<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Imports\ProductsImport;
use App\Models\Product;
use App\Exports\ProductsExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class ProductController extends Controller
{

    public function exportCsv()
    {
        return Excel::download(new ProductsExport, env('APP_NAME').'_'.'products.xlsx');
    }


    public function importCsv(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:xlsx,xls'
        ]);

        $tempDir = storage_path('app/temp_imports');
        if (!is_dir($tempDir)) {
            mkdir($tempDir, 0777, true);
        }

        $file = $request->file('csv_file');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $file->move($tempDir, $fileName);

        $fullPath = $tempDir . DIRECTORY_SEPARATOR . $fileName;

        Excel::import(new ProductsImport, $fullPath);

        if (file_exists($fullPath)) {
            unlink($fullPath);
        }

        return back()->with('success', 'Products imported/updated successfully.');
    }



    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:products,slug',
            // ... other validation rules ...
        ]);
        $product = new Product($validated);
        // ... handle other fields and file uploads ...
        $product->save();
        // ... redirect or return ...
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:products,slug,' . $product->id,
            // ... other validation rules ...
        ]);
        $product->fill($validated);
        // ... handle other fields and file uploads ...
        $product->save();
        // ... redirect or return ...
    }
} 