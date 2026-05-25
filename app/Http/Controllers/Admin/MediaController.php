<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Helpers\MediaHelper;

class MediaController extends Controller
{
    public function index()
    {
        $mediaHelper = new MediaHelper();
        $images = $mediaHelper->getAllImages();
        
        return view('admin.media.index', compact('images'));
    }

    public function upload(Request $request)
    {
        $request->validate([
            'files.*' => 'required|file|mimes:jpeg,jpg,png,gif,pdf,doc,docx|max:10240', // 10MB max
        ]);

        $uploadedFiles = [];
        
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $year = date('Y');
                $month = date('m');
                $uploadPath = "uploads/{$year}/{$month}";
                
                // Create directory if it doesn't exist
                $fullPath = public_path($uploadPath);
                if (!file_exists($fullPath)) {
                    mkdir($fullPath, 0755, true);
                }
                
                // Generate unique filename
                $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                $extension = $file->getClientOriginalExtension();
                $filename = $originalName . '.' . $extension;
                
                // Check if file exists and add counter if needed
                $counter = 1;
                while (file_exists($fullPath . '/' . $filename)) {
                    $filename = $originalName . '-' . $counter . '.' . $extension;
                    $counter++;
                }
                
                // Move file
                $file->move($fullPath, $filename);
                
                $uploadedFiles[] = [
                    'name' => $filename,
                    'path' => '/' . $uploadPath . '/' . $filename,
                    'size' => filesize($fullPath . '/' . $filename),
                    'type' => $file->getClientMimeType(),
                ];
            }
        }

        return response()->json([
            'success' => true,
            'message' => count($uploadedFiles) . ' file(s) berhasil diupload!',
            'files' => $uploadedFiles
        ]);
    }

    public function destroy($filename)
    {
        // Find and delete file from uploads directory
        $uploadsPath = public_path('uploads');
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($uploadsPath)
        );

        foreach ($iterator as $file) {
            if ($file->isFile() && $file->getFilename() === $filename) {
                unlink($file->getPathname());
                return response()->json([
                    'success' => true,
                    'message' => 'File berhasil dihapus!'
                ]);
            }
        }

        return response()->json([
            'success' => false,
            'message' => 'File tidak ditemukan!'
        ], 404);
    }
}