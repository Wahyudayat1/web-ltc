<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Program;
use App\Models\Column;

class DashboardController extends Controller
{
    public function index()
    {
        try {
            // Get statistics
            $totalPrograms = Program::count();
            $activePrograms = Program::where('is_active', true)->count();
            
            $totalColumns = Column::count();
            $activeColumns = Column::where('is_active', true)->count();

            // Count images in uploads folder
            $uploadsPath = public_path('uploads');
            $totalImages = 0;
            $totalDocuments = 0;

            if (is_dir($uploadsPath)) {
                $iterator = new \RecursiveIteratorIterator(
                    new \RecursiveDirectoryIterator($uploadsPath)
                );

                foreach ($iterator as $file) {
                    if ($file->isFile()) {
                        $extension = strtolower($file->getExtension());
                        if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                            $totalImages++;
                        } elseif (in_array($extension, ['pdf', 'doc', 'docx', 'txt'])) {
                            $totalDocuments++;
                        }
                    }
                }
            }

            // Recent columns
            $recentColumns = Column::latest()->limit(5)->get();

            return view('admin.dashboard', compact(
                'totalPrograms',
                'activePrograms',
                'totalColumns',
                'activeColumns',
                'totalImages',
                'totalDocuments',
                'recentColumns'
            ));

        } catch (\Exception $e) {
            return view('admin.dashboard')->with('error', 'Error loading dashboard: ' . $e->getMessage());
        }
    }
}
