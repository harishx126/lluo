<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;


use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Exception;
use Illuminate\Support\Facades\Auth;

class FileUploadController extends Controller
{
public function getFiles(Request $request)
{
    $threadId  = $request->input('threadId');
    $userId    = $request->input('userId');
    $file_type = $request->input('file_type');

    if (!$userId) {
        return response()->json(['error' => 'Unauthorized'], 401);
    }
$threadSegment = $threadId !== null ? $threadId : 'null';
    if ($file_type == 3) {
        $key = "{$file_type}|{$threadSegment}|{$userId}";
        $value = Cache::get($key, []);

        $files = is_string($value) ? unserialize($value) : $value;

        if (!empty($files) && !empty($files[0]['name'])) {
            $path = "{$userId}/{$threadSegment}/{$file_type}/code.txt";
            $code = $this->get_codes($path);
            return response()->json(['code' => $code]);
        }

        return response()->json(['code' => null]);
    }



    $key = "{$file_type}|{$threadSegment}|{$userId}";
    $files = Cache::get($key, []);
    return response()->json($files);
}

private function get_codes($path)
{
    if (!\Storage::disk('s3')->exists("cache/{$path}")) {
        return null; // or return error
    }

    return \Storage::disk('s3')->get("cache/{$path}");
}


public function store(Request $request)
{
    $userId = auth()->id();

    if (!$userId) {
        return response()->json(['error' => 'Unauthenticated'], 401);
    }

    try {
        $fileType = (int) $request->input('file_type'); 
        // Validate file
        if ($fileType === 1) {
        $request->validate([
            'file' => 'required|mimes:jpg,png,webp,mp4|max:30720'
        ]);
        $storageFolder = 'cache-media';
        $cachePrefix = 'media';
        $filesystem='s3';
          } 
          else if ($fileType === 3) {
        $request->validate([
         'file' => 'required|file|max:3720' 

        ]);
        $storageFolder = 'cache-docs';
        $cachePrefix = 'docs';
        $filesystem='s3';
        }
        else {
        $request->validate([
         'file' => 'required|file|max:3145728' // (3GB)

        ]);
        $storageFolder = 'cache-docs';
        $cachePrefix = 'docs';
        $filesystem='public';
        }
 

        $threadId = $request->input('thread_id');
        $file = $request->file('file');
        // 1 = media, 2 = docs
      if (!$file || !$userId || !in_array($fileType, [1,2,3])) {
        return response()->json(['error' => 'Invalid request'], 400);
    }              
 

        // Storage path
        $cachePath = "cache/{$userId}/{$threadId}/{$fileType}";
        $originalName = $file->getClientOriginalName();
        $nameWithoutExt = pathinfo($originalName, PATHINFO_FILENAME);
        $originalName = $file->getClientOriginalName();
        $sizeFormatted = $this->formatBytes($file->getSize());

        // Cache key
        $key = "{$fileType}|{$threadId}|{$userId}";
$files = Cache::get($key, []);

// Check file limit BEFORE lock
if (count($files) >= 5) {
    return response()->json([
        'error' => 'File limit reached',
        'message' => 'You can only upload up to 5 files for this file type per thread.'
    ], 400);
}

// Use Laravel atomic lock
Cache::lock("upload_lock_{$key}", 5)->block(3, function () use ($key, $originalName, $sizeFormatted, $file, $cachePath, $filesystem, &$files) {
    // Append new file to the already fetched $files array
    $files[] = [
        'name' => $originalName,
        'size' => $sizeFormatted,
        'mime_type' => $file->getClientMimeType(),
    ];

    // Store physical file
    $file->storeAs($cachePath, $originalName, $filesystem);

    // Save updated list back to cache
    Cache::put($key, $files, now()->addMinutes(30));
});



        return response()->json([
    'success' => true,
    'message' => 'File uploaded!',
    'file' => $originalName,
    'size' => $sizeFormatted
]);

    }
    catch (ValidationException $e) {
        return response()->json([
            'error' => 'Validation failed',
            'messages' => $e->errors()
        ], 422);
    }
    catch (Exception $e) {
        return response()->json([
            'error' => $e->getMessage(),
            'trace' => $e->getTrace()
        ], 500);
    }
}

/**
 * Format bytes to KB/MB/GB
 */
private function formatBytes($bytes, $precision = 2)
{
    $units = ['B', 'KB', 'MB', 'GB', 'TB'];

    $bytes = max($bytes, 0);
    $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
    $pow = min($pow, count($units) - 1);

    $bytes /= (1 << (10 * $pow));

    return round($bytes, $precision) . ' ' . $units[$pow];
}



public function deleteFile($file_type, $threadId = null, $userId = null, $index = null)
{
    $userId = auth()->id();

    if (!$userId || !in_array($file_type, [1, 2, 3])) {
        return response()->json(['error' => 'Invalid request'], 400);
    }

    $key = "{$file_type}|{$threadId}|{$userId}";
    $files = Cache::get($key, []);

    // ✅ If no index provided → delete all
    if ($index === null) {
        foreach ($files as $fileInfo) {
            $fileName = $fileInfo['name'];
            $cachePath = "cache/{$userId}/{$threadId}/{$file_type}/{$fileName}";
            
            // 🔥 Use S3 instead of public
            \Storage::disk('s3')->delete($cachePath);
        }
        Cache::forget($key);

        return response()->json([
            'success' => true,
            'message' => 'All files deleted successfully'
        ]);
    }

    // ✅ Delete a single file by index
    if (!isset($files[$index])) {
        return response()->json(['error' => 'File not found in cache'], 404);
    }

    $fileInfo = $files[$index];
    $fileName = $fileInfo['name'];
    $cachePath = "cache/{$userId}/{$threadId}/{$file_type}/{$fileName}";
    
    // 🔥 Use S3 instead of public
    \Storage::disk('s3')->delete($cachePath);

    unset($files[$index]);
    $files = array_values($files);
    Cache::put($key, $files, now()->addMinutes(30));

    return response()->json([
        'success' => true,
        'message' => 'File deleted successfully'
    ]);
}




    public function storeMedia(Request $request)
    {
        try {
            $request->validate([
                'file' => 'required|mimes:jpg,png,jpeg,mp4|max:2048'
            ]);

            $path = $request->file('file')->store('uploads', 'public');

            return back()->with('success', 'File uploaded!')->with('path', $path);
        }
        catch (ValidationException $e) {
            return response()->json([
                'error' => 'Validation failed',
                'messages' => $e->errors()
            ], 422);
        }
        catch (Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
                'trace' => $e->getTrace() // full stack trace
            ], 500);
        }
    }    
    public function Collect_cache( )
    {
    
    }
}
