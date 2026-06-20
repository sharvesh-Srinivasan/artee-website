<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageBuilder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PageBuilderController extends Controller
{
    /**
     * Display page builder list
     */
    public function index()
    {
        $pages = PageBuilder::orderBy('id', 'desc')->paginate(10);
        return view('admin.page-builder.index', compact('pages'));
    }

    /**
     * Show the editor (Create OR Edit based on ID)
     */
    public function editor($id = null)
    {
        $page = null;
        
        // Check if ID is provided for editing
        if (isset($id) && !empty($id)) {
            $page = PageBuilder::findOrFail($id);
        }
        
        return view('admin.page-builder.editor', compact('page'));
    }

    /**
     * Save OR Update page (single endpoint)
     */
    public function save(Request $request)
    {
        try {
            // Determine if updating or creating
            $isUpdate = $request->has('id') && !empty($request->id);
            $pageId = $isUpdate ? $request->id : null;

            // Validation rules
            $validated = $request->validate([
                'id' => 'nullable|exists:page_builders,id',
                'title' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('page_builders', 'title')->ignore($pageId),
                ],
                'slug' => [
                    'required',
                    'string',
                    'max:255',
                    'regex:/^[a-z0-9-]+$/',
                    Rule::unique('page_builders', 'slug')->ignore($pageId),
                ],
                'html' => 'required|string',
                'css' => 'nullable|string',
                'components' => 'required|string',
                'styles' => 'required|string',
                'is_published' => 'boolean'
            ], [
                'title.required' => 'Page title is required',
                'title.unique' => 'This title is already taken. Please choose a different title.',
                'slug.required' => 'Slug is required',
                'slug.unique' => 'This slug is already taken. Please choose a different slug.',
                'slug.regex' => 'Slug can only contain lowercase letters, numbers, and hyphens.',
            ]);

            // Create JSON structure
            $content = [
                'html' => $validated['html'],
                'css' => $validated['css'] ?? '',
                'components' => $validated['components'],
                'styles' => $validated['styles']
            ];

            $data = [
                'title' => $validated['title'],
                'slug' => $validated['slug'],
                'content' => $content,
                'is_published' => true,
            ];

            // Check if updating or creating
            if ($isUpdate) {
                // UPDATE existing page
                $page = PageBuilder::findOrFail($validated['id']);
                $page->update($data);
                $message = 'Page updated successfully!';
            } else {
                // CREATE new page
                $page = PageBuilder::create($data);
                $message = 'Page created successfully!';
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => $page,
                'redirect' => route('page-builder.show', $page->slug)
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed!',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show specific page (public view)
     */
    public function show($slug)
    {
        $page = PageBuilder::where('slug', $slug)->firstOrFail();
        return view('admin.page-builder.show', compact('page'));
    }

    /**
     * Delete page
     */
    public function destroy($id)
    {
        try {
            $page = PageBuilder::findOrFail($id);
            $page->delete();

            return response()->json([
                'success' => true,
                'message' => 'Page deleted successfully!'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function delete($id)
    {
        try {
            $page = PageBuilder::findOrFail($id);
            $page->delete();

            return redirect()->back()->with('success', 'Page deleted successfully!');

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getPageData($slug)
    {
        try {
            $page = PageBuilder::where('slug' , $slug)->first();
            return response()->json([
                'success' => true,
                'data' => $page
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }
}