<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * API Controller for Media Management
 *
 * Provides endpoints for browsing, uploading, renaming, and deleting
 * files and folders in the public storage disk. Designed for integration
 * with admin file managers or rich text editors.
 */
class MediaController extends Controller
{
    /**
     * List folders and files in a specified directory.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        $folder = $request->input('folder', 'uploads');
        $files = Storage::disk('public')->files($folder);
        $fileDetails = array_map(function ($path) {
            return [
                'path' => $path,
                'last_modified' => Storage::disk('public')->lastModified($path),
            ];
        }, $files);

        return response()->json([
            'folders' => Storage::disk('public')->directories($folder),
            'files'   => $files,
            'file_details' => $fileDetails,
        ]);
    }

    /**
     * Create a new folder inside the specified parent directory.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function createFolder(Request $request)
    {
        $request->validate(['name' => 'required|string']);
        $parent = $request->input('parent', 'uploads');
        $path   = $parent . '/' . $request->name;

        Storage::disk('public')->makeDirectory($path);

        return response()->json(['message' => 'Folder created', 'path' => $path]);
    }

    /**
     * Rename an existing folder.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function renameFolder(Request $request)
    {
        $request->validate([
            'old_path' => 'required|string',
            'new_name' => 'required|string'
        ]);

        $oldPath = $request->old_path;
        $newPath = dirname($oldPath) . '/' . $request->new_name;

        Storage::disk('public')->move($oldPath, $newPath);

        return response()->json(['message' => 'Folder renamed', 'path' => $newPath]);
    }

    /**
     * Delete a folder and all its contents.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function deleteFolder(Request $request)
    {
        $request->validate(['path' => 'required|string']);
        Storage::disk('public')->deleteDirectory($request->path);

        return response()->json(['message' => 'Folder deleted']);
    }

    /**
     * Upload a file to the specified folder.
     *
     * Generates a safe, unique filename to prevent conflicts.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function upload(Request $request)
    {
        $allowedExtensions = [
            // Images
            'jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'bmp', 'ico', 'tiff', 'avif',
            // Videos
            'mp4', 'mov', 'avi', 'mkv', 'webm', 'ogg', 'wmv', 'flv', 'm4v', '3gp',
            // Audio
            'mp3', 'wav', 'm4a', 'aac', 'flac',
            // Documents
            'pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'csv', 'rtf', 'odt', 'ods', 'odp',
            // Archives
            'zip', 'rar', '7z', 'tar', 'gz'
        ];

        $request->validate([
            'file'   => [
                'required',
                'file',
                'max:512000', // 500MB
                function ($attribute, $value, $fail) use ($allowedExtensions) {
                    $ext = strtolower($value->getClientOriginalExtension());
                    if (!in_array($ext, $allowedExtensions)) {
                        $fail("The {$attribute} format (.{$ext}) is not supported.");
                    }
                },
            ],
            'folder' => 'nullable|string'
        ]);

        $folder = $request->input('folder', 'uploads');

        $originalName = pathinfo($request->file('file')->getClientOriginalName(), PATHINFO_FILENAME);
        $extension    = strtolower($request->file('file')->getClientOriginalExtension());

        $safeName = preg_replace('/\s+/', '-', $originalName);
        $safeName = preg_replace('/[^A-Za-z0-9_\-]/', '', $safeName);

        $uniqueSuffix = time();
        $newFileName  = $safeName . '_' . $uniqueSuffix . '.' . $extension;

        $path = $request->file('file')->storeAs($folder, $newFileName, 'public');

        return response()->json([
            'message'       => 'File uploaded successfully',
            'path'          => $path,
            'url'           => Storage::url($path),
            'original_name' => $request->file('file')->getClientOriginalName(),
            'stored_name'   => $newFileName,
            'type'          => $extension,
            'last_modified' => Storage::disk('public')->lastModified($path),
        ]);
    }

    /**
     * Delete a file from public storage.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function deleteFile(Request $request)
    {
        $request->validate(['path' => 'required|string']);
        Storage::disk('public')->delete($request->path);

        return response()->json(['message' => 'File deleted']);
    }

    /**
     * Rename an existing file.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function renameFile(Request $request)
    {
        $request->validate([
            'old_path' => 'required|string',
            'new_name' => 'required|string'
        ]);

        $oldPath = $request->old_path;
        $folder  = dirname($oldPath);
        $newPath = $folder . '/' . $request->new_name;

        Storage::disk('public')->move($oldPath, $newPath);

        return response()->json([
            'message'  => 'File renamed',
            'old_path' => $oldPath,
            'new_path' => $newPath,
            'url'      => Storage::url($newPath)
        ]);
    }
}
