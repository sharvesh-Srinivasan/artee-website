<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Spatie\MediaLibrary\MediaCollections\Models\Media as SpatieMedia;
use ZipArchive;
use Illuminate\Http\UploadedFile;

class MediaController extends Controller
{
    public function index(Request $request)
    {
        try {
            $user = User::first();
            $perPage = 15; // Changed from 12 to 15 items per page

            // Build query with search and filters
            $query = $user->media()->where('mime_type', 'like', 'image/%');


            // Apply search filter
            if ($request->filled('search')) {
                $search = $request->get('search');
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%')
                        ->orWhere('file_name', 'like', '%' . $search . '%');
                });
            }

            // Apply file type filter
            if ($request->filled('type')) {
                $type = $request->get('type');
                $query->where('mime_type', 'like', $type . '%');
            }

            // Apply date filter
            if ($request->filled('date_from')) {
                $query->whereDate('created_at', '>=', $request->get('date_from'));
            }

            if ($request->filled('date_to')) {
                $query->whereDate('created_at', '<=', $request->get('date_to'));
            }

            // Get total count before pagination
            $totalCount = $query->count();

            // Get the results with pagination
            $media = $query->orderByDesc('id')->paginate($perPage);

            // // Log pagination details
            // \Log::info('Media pagination info:', [
            //     'total_records' => $totalCount,
            //     'current_page' => $media->currentPage(),
            //     'per_page' => $media->perPage(),
            //     'total_pages' => $media->lastPage(),
            //     'has_more_pages' => $media->hasMorePages(),
            //     'items_in_current_page' => $media->count(),
            //     'from' => $media->firstItem(),
            //     'to' => $media->lastItem()
            // ]);

            return view('admin.media.index', [
                'media' => $media,
                'filters' => $request->only(['search', 'type', 'date_from', 'date_to']),
                'total_count' => $totalCount
            ]);

        } catch (\Exception $e) {
            \Log::error('Error in media index:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return back()->with('error', 'Error loading media: ' . $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {
            // First validate the file presence
            if (!$request->hasFile('file')) {
                throw new \Exception('No file was uploaded.');
            }

            $file = $request->file('file');

            // Log file information for debugging
            \Log::info('Upload attempt:', [
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType(),
                'size' => $file->getSize(),
                'error' => $file->getError(),
                'disk' => config('media-library.disk_name'),
                'bunny_config' => [
                    'storage_zone' => config('filesystems.disks.bunnycdn.storage_zone'),
                    'region' => config('filesystems.disks.bunnycdn.region'),
                    'pullzone_url' => config('filesystems.disks.bunnycdn.pullzone_url'),
                ]
            ]);

            // Check if file was successfully uploaded to temp directory
            if (!$file->isValid()) {
                throw new \Exception('File upload failed: ' . $file->getErrorMessage());
            }

            // Check if it's a zip file
            if ($file->getMimeType() === 'application/zip' || 
                $file->getMimeType() === 'application/x-zip-compressed' ||
                pathinfo($file->getClientOriginalName(), PATHINFO_EXTENSION) === 'zip') {
                return $this->handleZipUpload($file);
            }

            // Handle regular file upload
            return $this->handleSingleFileUpload($file);

        } catch (\Exception $e) {
            \Log::error('Media upload error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'file' => isset($file) ? $file->getClientOriginalName() : null,
                'mime_type' => isset($file) ? $file->getMimeType() : null,
                'size' => isset($file) ? $file->getSize() : null
            ]);

            $message = 'Upload failed: ';
            if (strpos($e->getMessage(), 'max') !== false) {
                $message .= 'File size exceeds the maximum limit of 100MB.';
            } else if (strpos($e->getMessage(), 'mimes') !== false) {
                $message .= 'Invalid file type. Allowed types: JPEG, PNG, GIF, WebP, MP4, MOV, AVI, WMV, ZIP.';
            } else {
                $message .= $e->getMessage();
            }

            return response()->json([
                'success' => false,
                'message' => $message,
                'debug_info' => [
                    'disk' => config('media-library.disk_name'),
                    'bunny_config' => [
                        'storage_zone' => config('filesystems.disks.bunnycdn.storage_zone'),
                        'region' => config('filesystems.disks.bunnycdn.region'),
                        'pullzone_url' => config('filesystems.disks.bunnycdn.pullzone_url'),
                    ]
                ]
            ], 500);
        }
    }

    /**
     * Handle ZIP file upload and extract images
     */
    private function handleZipUpload($zipFile)
    {
        try {
            // Validate zip file size (let's say max 500MB for zip files)
            if ($zipFile->getSize() > 524288000) { // 500MB in bytes
                throw new \Exception('ZIP file size exceeds the maximum limit of 500MB.');
            }

            $zip = new ZipArchive;
            $tempZipPath = $zipFile->getPathname();
            
            \Log::info('Processing ZIP file:', [
                'file' => $zipFile->getClientOriginalName(),
                'size' => $zipFile->getSize(),
                'temp_path' => $tempZipPath
            ]);

            if ($zip->open($tempZipPath) !== TRUE) {
                throw new \Exception('Cannot open ZIP file. Please ensure it is a valid ZIP archive.');
            }

            // Create temporary extraction directory
            $extractPath = storage_path('app/temp/zip_extract_' . uniqid());
            if (!mkdir($extractPath, 0755, true)) {
                throw new \Exception('Failed to create temporary extraction directory.');
            }

            $zip->extractTo($extractPath);
            $zip->close();

            // Get allowed image extensions
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $allowedMimes = [
                'image/jpeg',
                'image/png', 
                'image/gif',
                'image/webp'
            ];

            $extractedFiles = [];
            $errors = [];
            $skippedFiles = [];

            // Recursively scan for image files
            $iterator = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($extractPath, \RecursiveDirectoryIterator::SKIP_DOTS)
            );

            foreach ($iterator as $file) {
                if ($file->isFile()) {
                    $extension = strtolower($file->getExtension());
                    $fileName = $file->getBasename();
                    
                    // Skip hidden files and non-image files
                    if (strpos($fileName, '.') === 0 || strpos($fileName, '__MACOSX') !== false) {
                        continue;
                    }

                    if (in_array($extension, $allowedExtensions)) {
                        try {
                            // Verify it's actually an image by checking mime type
                            $mimeType = mime_content_type($file->getPathname());
                            
                            if (in_array($mimeType, $allowedMimes)) {
                                // Check individual file size (max 50MB per image)
                                if ($file->getSize() > 52428800) {
                                    $errors[] = "File {$fileName} is too large (max 50MB per image)";
                                    continue;
                                }

                                // Create UploadedFile instance for the extracted image
                                $uploadedFile = new UploadedFile(
                                    $file->getPathname(),
                                    $fileName,
                                    $mimeType,
                                    null,
                                    true // Mark as test file to avoid validation issues
                                );

                                // Upload the individual image
                                $result = $this->uploadSingleImage($uploadedFile);
                                if ($result) {
                                    $extractedFiles[] = $result;
                                } else {
                                    $errors[] = "Failed to upload {$fileName}";
                                }
                            } else {
                                $skippedFiles[] = "{$fileName} (not a valid image)";
                            }
                        } catch (\Exception $e) {
                            $errors[] = "Error processing {$fileName}: " . $e->getMessage();
                        }
                    } else {
                        $skippedFiles[] = "{$fileName} (unsupported format)";
                    }
                }
            }

            // Clean up temporary directory
            $this->deleteDirectory($extractPath);

            $responseData = [
                'success' => true,
                'type' => 'zip',
                'extracted_count' => count($extractedFiles),
                'extracted_files' => $extractedFiles,
                'message' => count($extractedFiles) . ' images extracted and uploaded successfully!'
            ];

            if (!empty($errors)) {
                $responseData['errors'] = $errors;
                $responseData['message'] .= ' ' . count($errors) . ' files had errors.';
            }

            if (!empty($skippedFiles)) {
                $responseData['skipped'] = $skippedFiles;
                $responseData['message'] .= ' ' . count($skippedFiles) . ' files were skipped.';
            }

            \Log::info('ZIP extraction completed:', $responseData);

            return response()->json($responseData);

        } catch (\Exception $e) {
            // Clean up temporary directory if it exists
            if (isset($extractPath) && is_dir($extractPath)) {
                $this->deleteDirectory($extractPath);
            }

            throw new \Exception('ZIP processing failed: ' . $e->getMessage());
        }
    }

    /**
     * Handle single file upload (original functionality)
     */
    private function handleSingleFileUpload($file)
    {
        // Validate file type and size
        $allowedMimes = [
            'image/jpeg',
            'image/png',
            'image/gif',
            'image/webp',
            'video/mp4',
            'video/quicktime',
            'video/x-msvideo',
            'video/x-ms-wmv'
        ];

        if (!in_array($file->getMimeType(), $allowedMimes)) {
            throw new \Exception('Invalid file type. Allowed types: JPEG, PNG, GIF, WebP, MP4, MOV, AVI, WMV, ZIP');
        }

        if ($file->getSize() > 102400000) { // 100MB in bytes
            throw new \Exception('File size exceeds the maximum limit of 100MB.');
        }

        $result = $this->uploadSingleImage($file);
        
        return response()->json([
            'success' => true,
            'type' => 'single',
            'media' => $result,
            'message' => 'File uploaded successfully to BunnyCDN!'
        ]);
    }

    /**
     * Upload a single image file
     */
    private function uploadSingleImage($file)
    {
        $user = User::first();
        $mimeType = $file->getMimeType();

        // WordPress-like filename handling
        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $extension = $file->getClientOriginalExtension();
        $finalFileName = $this->generateUniqueFileName($originalName, $extension);

        // WordPress-like folder structure (YYYY/MM)
        $yearMonth = now()->format('Y/m');

        // Get dimensions for images
        $width = null;
        $height = null;
        $duration = null;

        if (strpos($mimeType, 'image/') === 0) {
            try {
                $imageSize = getimagesize($file->getPathname());
                if ($imageSize) {
                    $width = $imageSize[0];
                    $height = $imageSize[1];
                }
            } catch (\Exception $e) {
                \Log::warning('Could not get image dimensions: ' . $e->getMessage());
            }
        }
        // Get video duration if it's a video file
        elseif (strpos($mimeType, 'video/') === 0) {
            try {
                if (class_exists('FFMpeg\FFProbe')) {
                    $ffprobe = \FFMpeg\FFProbe::create();
                    $duration = $ffprobe
                        ->format($file->getPathname())
                        ->get('duration');
                }
            } catch (\Exception $e) {
                \Log::warning('Could not get video duration: ' . $e->getMessage());
            }
        }

        // Add the media to collection with BunnyCDN disk
        try {
            \Log::info('Starting media upload to BunnyCDN', [
                'filename' => $finalFileName,
                'collection' => 'media',
                'disk' => 'bunnycdn'
            ]);

            // Set the disk to bunnycdn explicitly
            $media = $user->addMedia($file)
                ->usingName($originalName)
                ->usingFileName($finalFileName)
                ->storingConversionsOnDisk('bunnycdn')
                ->toMediaCollection('media', 'bunnycdn'); // Specify bunnycdn disk

            \Log::info('Media record created', [
                'media_id' => $media ? $media->id : null,
                'disk_used' => $media ? $media->disk : null
            ]);

            // Verify the media record was created
            if (!$media) {
                throw new \Exception('Failed to create media record.');
            }

            try {
                $mediaUrl = $media->getUrl();
                \Log::info('Got media URL', ['url' => $mediaUrl]);
            } catch (\Exception $e) {
                \Log::error('Failed to get media URL', [
                    'error' => $e->getMessage(),
                    'media_id' => $media->id
                ]);
                $mediaUrl = null;
            }

            // Set custom properties
            $customProperties = [
                'upload_date' => now()->format('Y-m-d H:i:s'),
                'original_filename' => $file->getClientOriginalName(),
                'wordpress_path' => $yearMonth . '/' . $finalFileName,
                'file_type' => strpos($mimeType, 'video/') === 0 ? 'video' : 'image',
                'cdn_url' => $mediaUrl
            ];

            if ($width && $height) {
                $customProperties['width'] = $width;
                $customProperties['height'] = $height;
            }

            if ($duration) {
                $customProperties['duration'] = $duration;
            }

            $media->custom_properties = $customProperties;
            $media->save();

            // Verify media record was updated
            $media->refresh();

            // Log successful upload
            \Log::info('Media uploaded successfully to BunnyCDN:', [
                'id' => $media->id,
                'cdn_url' => $mediaUrl,
                'mime_type' => $media->mime_type,
                'size' => $media->size,
                'disk' => $media->disk,
                'collection_name' => $media->collection_name,
                'custom_properties' => $media->custom_properties
            ]);

            return [
                'id' => $media->id,
                'name' => $media->name,
                'url' => $mediaUrl,
                'mime_type' => $media->mime_type,
                'size' => $media->size,
                'custom_properties' => $media->custom_properties
            ];

        } catch (\Exception $e) {
            \Log::error('BunnyCDN upload error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'file' => $finalFileName,
                'disk' => config('media-library.disk_name'),
                'collection' => 'media'
            ]);
            throw new \Exception('Failed to upload to BunnyCDN: ' . $e->getMessage());
        }
    }

    /**
     * Recursively delete a directory and its contents
     */
    private function deleteDirectory($dir)
    {
        if (!is_dir($dir)) {
            return false;
        }

        $files = array_diff(scandir($dir), array('.', '..'));
        
        foreach ($files as $file) {
            $filePath = $dir . DIRECTORY_SEPARATOR . $file;
            if (is_dir($filePath)) {
                $this->deleteDirectory($filePath);
            } else {
                unlink($filePath);
            }
        }
        
        return rmdir($dir);
    }

    /**
     * Generate unique filename like WordPress (adding numbers for duplicates)
     */
    private function generateUniqueFileName($originalName, $extension)
    {
        $user = User::first();
        $baseFileName = $this->sanitizeFileName($originalName);
        $fileName = $baseFileName . '.' . $extension;
        $counter = 1;

        // Check if filename already exists in database
        while ($this->fileNameExists($fileName)) {
            $fileName = $baseFileName . '-' . $counter . '.' . $extension;
            $counter++;
        }

        return $fileName;
    }

    /**
     * Sanitize filename like WordPress
     */
    private function sanitizeFileName($filename)
    {
        // Convert to lowercase
        $filename = strtolower($filename);

        // Replace spaces and special characters with hyphens
        $filename = preg_replace('/[^a-z0-9-_]/', '-', $filename);

        // Remove multiple consecutive hyphens
        $filename = preg_replace('/-+/', '-', $filename);

        // Trim hyphens from start and end
        $filename = trim($filename, '-');

        return $filename;
    }

    /**
     * Check if filename already exists
     */
    private function fileNameExists($fileName)
    {
        return SpatieMedia::where('file_name', $fileName)
            ->where('collection_name', 'media') // Updated to match the collection name used
            ->exists();
    }

    public function destroy($mediaId)
    {
        try {
            $media = SpatieMedia::findOrFail($mediaId);

            // Log the attempt
            \Log::info('Attempting to delete media ID: ' . $mediaId);

            // Delete the media
            $result = $media->delete();

            // Log the result
            \Log::info('Media deletion result for ID ' . $mediaId . ': ' . ($result ? 'success' : 'failed'));

            if (!$result) {
                throw new \Exception('Failed to delete media file');
            }

            return response()->json([
                'success' => true,
                'message' => 'Media deleted successfully'
            ]);
        } catch (\Exception $e) {
            \Log::error('Media deletion error for ID ' . $mediaId . ': ' . $e->getMessage());
            \Log::error($e->getTraceAsString());

            return response()->json([
                'success' => false,
                'message' => 'Failed to delete media: ' . $e->getMessage()
            ], 500);
        }
    }

public function ajax(Request $request)
{
    try {
        $user = User::first();
        $perPage = 15; // Match the index method
        // Build query with search and filters
        $query = $user->media(); // Remove the 'images' collection filter
        
        // Apply search filter
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('file_name', 'like', '%' . $search . '%');
            });
        }

        // Apply file type filter
        if ($request->filled('type')) {
            $type = $request->get('type');
            $query->where('mime_type', 'like', $type . '%');
        }

        // Apply date filter
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->get('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->get('date_to'));
        }

        $media = $query->orderByDesc('id')->paginate($perPage);

        $items = collect($media->items())->map(function ($item) {
            $isVideo = strpos($item->mime_type, 'video/') === 0;
            $customProps = $item->custom_properties ?? [];
            $url = !empty($customProps['cdn_url']) ? $customProps['cdn_url'] : $item->getUrl();
            
            return [
                'id' => $item->id,
                'url' => $url,
                'name' => $item->name,
                'extension' => $item->extension,
                'size' => $item->size,
                'mime_type' => $item->mime_type,
                'dimensions' => $this->getImageDimensions($item),
                'duration' => $isVideo ? ($customProps['duration'] ?? null) : null,
                'created_at' => $item->created_at->format('M d, Y'),
                'created_at_human' => $item->created_at->diffForHumans(),
                'type' => $isVideo ? 'video' : 'image',
                'custom_properties' => $customProps
            ];
        });

        return response()->json([
            'data' => $items,
            'current_page' => $media->currentPage(),
            'last_page' => $media->lastPage(),
            'per_page' => $media->perPage(),
            'total' => $media->total(),
        ]);

    } catch (\Exception $e) {
        \Log::error('Error in media ajax:', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);

        return response()->json([
            'error' => 'Failed to load media',
            'message' => $e->getMessage()
        ], 500);
    }
}
    /**
     * Bulk delete media items
     */
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'media_ids' => 'required|array',
            'media_ids.*' => 'integer|exists:media,id'
        ]);

        $mediaIds = $request->get('media_ids');
        $deletedCount = 0;

        foreach ($mediaIds as $mediaId) {
            $media = SpatieMedia::find($mediaId);
            if ($media) {
                $media->delete();
                $deletedCount++;
            }
        }

        return response()->json([
            'success' => true,
            'message' => "{$deletedCount} media items deleted successfully.",
            'deleted_count' => $deletedCount
        ]);
    }

    /**
     * Get detailed media information
     */
public function details($mediaId)
{
    try {
        $media = SpatieMedia::findOrFail($mediaId);
        $customProps = $media->custom_properties ?? [];
        $url = !empty($customProps['cdn_url']) ? $customProps['cdn_url'] : $media->getUrl();

        $details = [
            'id' => $media->id,
            'name' => $media->name,
            'file_name' => $media->file_name,
            'url' => $url,
            'extension' => $media->extension,
            'mime_type' => $media->mime_type,
            'size' => $media->size,
            'size_human' => $this->formatBytes($media->size),
            'dimensions' => $this->getImageDimensions($media),
            'created_at' => $media->created_at->format('M d, Y g:i A'),
            'created_at_human' => $media->created_at->diffForHumans(),
            'custom_properties' => $customProps,
            'collection_name' => $media->collection_name,
        ];

        return response()->json($details);
    } catch (\Exception $e) {
        \Log::error('Media details error: ' . $e->getMessage());

        return response()->json([
            'error' => 'Failed to load media details',
            'message' => $e->getMessage()
        ], 500);
    }
}

    /**
     * Update media properties (alt text, caption, etc.)
     */
    public function updateProperties(Request $request, $mediaId)
    {
        $media = SpatieMedia::findOrFail($mediaId);

        $request->validate([
            'alt' => 'nullable|string|max:255',
            'caption' => 'nullable|string|max:500',
            'description' => 'nullable|string|max:1000',
        ]);

        $customProperties = $media->custom_properties;
        $customProperties['alt'] = $request->get('alt');
        $customProperties['caption'] = $request->get('caption');
        $customProperties['description'] = $request->get('description');

        $media->custom_properties = $customProperties;
        $media->save();

        return response()->json([
            'success' => true,
            'message' => 'Media properties updated successfully.',
            'custom_properties' => $customProperties
        ]);
    }

    /**
     * Get image dimensions
     */
    private function getImageDimensions($media)
    {
        if (strpos($media->mime_type, 'image/') === 0) {
            try {
                // Try to get dimensions from custom properties first
                $customProps = $media->custom_properties ?? [];
                if (isset($customProps['width']) && isset($customProps['height'])) {
                    return $customProps['width'] . ' × ' . $customProps['height'] . ' px';
                }

                // For BunnyCDN stored files, we might not have local access
                // Try to get from URL or return a placeholder
                $path = $media->getPath();
                if (file_exists($path)) {
                    $imageSize = getimagesize($path);
                    if ($imageSize) {
                        return $imageSize[0] . ' × ' . $imageSize[1] . ' px';
                    }
                }

                // If we can't get dimensions, return null instead of failing
                return null;
            } catch (\Exception $e) {
                \Log::warning('Could not get image dimensions for media ID ' . $media->id . ': ' . $e->getMessage());
                return null;
            }
        }
        return null;
    }

    /**
     * Format bytes to human readable format
     */
    private function formatBytes($bytes, $precision = 2)
    {
        $units = array('B', 'KB', 'MB', 'GB', 'TB');

        for ($i = 0; $bytes > 1024; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, $precision) . ' ' . $units[$i];
    }
}