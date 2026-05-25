<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Helpers\MediaHelper;

class HomeController extends Controller
{
    /**
     * Menampilkan halaman utama dengan program dan kolom dari database.
     */
    public function index()
    {
        try {
            // Ambil program aktif dari database
            $programs = \App\Models\Program::active()->ordered()->get();
            
            // Ambil kolom aktif dari database
            $columns = \App\Models\Column::active()->latest()->get();
            
            // Ambil SEMUA gambar untuk gallery preview
            $galleryImages = MediaHelper::getAllImages();
            
            // Ambil statistik media
            $mediaStats = MediaHelper::getMediaStats();
            
            return view('welcome', compact('programs', 'columns', 'galleryImages', 'mediaStats'));
            
        } catch (\Exception $e) {
            Log::error('Error in HomeController@index: ' . $e->getMessage());
            
            // Fallback jika ada error
            $programs = collect();
            $columns = collect();
            $galleryImages = [];
            $mediaStats = ['total_images' => 0, 'total_documents' => 0];
            
            return view('welcome', compact('programs', 'columns', 'galleryImages', 'mediaStats'));
        }
    }

    /**
     * Menampilkan halaman galeri dengan semua gambar dari uploads
     */
    public function gallery()
    {
        try {
            // Ambil SEMUA gambar dari folder uploads tanpa limit
            $images = MediaHelper::getAllImages();
            
            // Group by year and month untuk navigasi
            $imagesByDate = [];
            foreach ($images as $image) {
                $year = $image['year'];
                $month = $image['month'];
                $imagesByDate[$year][$month][] = $image;
            }
            
            // Statistik gambar
            $stats = [
                'total' => count($images),
                'by_year' => [],
                'by_extension' => []
            ];
            
            foreach ($images as $image) {
                $year = $image['year'];
                $ext = $image['extension'];
                
                $stats['by_year'][$year] = ($stats['by_year'][$year] ?? 0) + 1;
                $stats['by_extension'][$ext] = ($stats['by_extension'][$ext] ?? 0) + 1;
            }
            
            return view('gallery', compact('images', 'imagesByDate', 'stats'));
            
        } catch (\Exception $e) {
            Log::error('Error in HomeController@gallery: ' . $e->getMessage());
            return view('gallery', ['images' => [], 'imagesByDate' => [], 'stats' => ['total' => 0]]);
        }
    }

    /**
     * Menampilkan halaman dokumen dengan semua file dari uploads
     */
    public function documents()
    {
        try {
            // Ambil semua dokumen dari folder uploads
            $documents = MediaHelper::getAllDocuments();
            
            // Group by type untuk filter
            $documentsByType = [];
            foreach ($documents as $document) {
                $type = $document['type'];
                $documentsByType[$type][] = $document;
            }
            
            return view('documents', compact('documents', 'documentsByType'));
            
        } catch (\Exception $e) {
            Log::error('Error in HomeController@documents: ' . $e->getMessage());
            return view('documents', ['documents' => [], 'documentsByType' => []]);
        }
    }

    /**
     * API endpoint untuk mendapatkan artikel (untuk AJAX)
     */
    public function getArticles(Request $request)
    {
        try {
            $page = $request->get('page', 1);
            $limit = $request->get('limit', 6);
            $offset = ($page - 1) * $limit;

            $articles = DB::table('wp_posts')
                ->select('ID', 'post_title', 'post_content', 'post_excerpt', 'post_date', 'post_name')
                ->where('post_status', 'publish')
                ->where('post_type', 'post')
                ->orderBy('post_date', 'desc')
                ->offset($offset)
                ->limit($limit)
                ->get();

            foreach ($articles as $index => $article) {
                $article->image_url = MediaHelper::getArticleImage($article->ID, $offset + $index);
                $article->formatted_date = \Carbon\Carbon::parse($article->post_date)->translatedFormat('d F Y');
                
                if (empty($article->post_excerpt)) {
                    $article->post_excerpt = \Illuminate\Support\Str::limit(strip_tags($article->post_content), 150);
                }
            }

            return response()->json([
                'success' => true,
                'data' => $articles,
                'page' => $page,
                'has_more' => count($articles) === $limit
            ]);

        } catch (\Exception $e) {
            Log::error('Error in HomeController@getArticles: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error loading articles'], 500);
        }
    }

    /**
     * API endpoint untuk mendapatkan gambar gallery (untuk AJAX)
     */
    public function getGalleryImages(Request $request)
    {
        try {
            $page = $request->get('page', 1);
            $limit = $request->get('limit', 20);
            $year = $request->get('year');
            $month = $request->get('month');

            $images = MediaHelper::getAllImages();
            
            // Filter by year/month jika ada
            if ($year) {
                $images = array_filter($images, function($image) use ($year) {
                    return $image['year'] === $year;
                });
            }
            
            if ($month) {
                $images = array_filter($images, function($image) use ($month) {
                    return $image['month'] === $month;
                });
            }

            // Pagination
            $offset = ($page - 1) * $limit;
            $paginatedImages = array_slice($images, $offset, $limit);

            return response()->json([
                'success' => true,
                'data' => $paginatedImages,
                'page' => $page,
                'total' => count($images),
                'has_more' => count($images) > ($offset + $limit)
            ]);

        } catch (\Exception $e) {
            Log::error('Error in HomeController@getGalleryImages: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error loading images'], 500);
        }
    }

    /**
     * Menampilkan semua berita dengan pagination
     */
    public function news()
    {
        try {
            // Ambil artikel dengan pagination
            $articles = DB::table('wp_posts')
                ->select('ID', 'post_title', 'post_content', 'post_excerpt', 'post_date', 'post_name', 'post_author')
                ->where('post_status', 'publish')
                ->where('post_type', 'post')
                ->orderBy('post_date', 'desc')
                ->limit(9) // Load 9 articles initially
                ->get();

            // Tambahkan gambar untuk setiap artikel
            foreach ($articles as $index => $article) {
                $article->image_url = MediaHelper::getArticleImage($article->ID, $index);
                
                // Format tanggal
                $article->formatted_date = \Carbon\Carbon::parse($article->post_date)->translatedFormat('d F Y');
                
                // Bersihkan excerpt
                if (empty($article->post_excerpt)) {
                    $article->post_excerpt = \Illuminate\Support\Str::limit(strip_tags($article->post_content), 150);
                }
            }

            return view('news', compact('articles'));
            
        } catch (\Exception $e) {
            Log::error('Error in HomeController@news: ' . $e->getMessage());
            
            // Fallback jika ada error
            $articles = collect();
            return view('news', compact('articles'));
        }
    }

    /**
     * Menampilkan detail artikel berdasarkan slug atau ID
     */
    public function articleDetail($slug)
    {
        try {
            // Coba cari berdasarkan post_name (slug) dulu
            $article = DB::table('wp_posts')
                ->select('ID', 'post_title', 'post_content', 'post_excerpt', 'post_date', 'post_name', 'post_author')
                ->where('post_status', 'publish')
                ->where('post_type', 'post')
                ->where(function($query) use ($slug) {
                    $query->where('post_name', $slug)
                          ->orWhere('ID', $slug);
                })
                ->first();

            if (!$article) {
                abort(404, 'Artikel tidak ditemukan');
            }

            // Tambahkan gambar untuk artikel
            $article->image_url = MediaHelper::getArticleImage($article->ID, 0);
            
            // Format tanggal
            $article->formatted_date = \Carbon\Carbon::parse($article->post_date)->translatedFormat('d F Y');
            
            // Bersihkan excerpt jika kosong
            if (empty($article->post_excerpt)) {
                $article->post_excerpt = \Illuminate\Support\Str::limit(strip_tags($article->post_content), 300);
            }

            // Ambil artikel terkait (3 artikel terbaru selain artikel ini)
            $relatedArticles = DB::table('wp_posts')
                ->select('ID', 'post_title', 'post_content', 'post_excerpt', 'post_date', 'post_name')
                ->where('post_status', 'publish')
                ->where('post_type', 'post')
                ->where('ID', '!=', $article->ID)
                ->orderBy('post_date', 'desc')
                ->limit(3)
                ->get();

            // Tambahkan gambar untuk artikel terkait
            foreach ($relatedArticles as $index => $related) {
                $related->image_url = MediaHelper::getArticleImage($related->ID, $index + 1);
                $related->formatted_date = \Carbon\Carbon::parse($related->post_date)->translatedFormat('d F Y');
                
                if (empty($related->post_excerpt)) {
                    $related->post_excerpt = \Illuminate\Support\Str::limit(strip_tags($related->post_content), 150);
                }
            }

            return view('article-detail', compact('article', 'relatedArticles'));
            
        } catch (\Exception $e) {
            Log::error('Error in HomeController@articleDetail: ' . $e->getMessage());
            abort(404, 'Artikel tidak ditemukan');
        }
    }

    /**
     * Menampilkan halaman metodologi penciptaan
     */
    public function methodology()
    {
        try {
            // Ambil gambar dari gallery
            $galleryImages = MediaHelper::getAllImages();
            
            return view('methodology', compact('galleryImages'));
            
        } catch (\Exception $e) {
            Log::error('Error in HomeController@methodology: ' . $e->getMessage());
            return view('methodology', ['galleryImages' => []]);
        }
    }

    /**
     * Menampilkan detail program berdasarkan ID
     */
    public function programDetail($id)
    {
        try {
            // Ambil program dari database berdasarkan ID
            $program = \App\Models\Program::where('id', $id)
                ->where('is_active', true)
                ->firstOrFail();
            
            // Ambil gambar dari gallery
            $galleryImages = MediaHelper::getAllImages();
            
            // Related programs (program lainnya yang aktif, maksimal 3)
            $relatedPrograms = \App\Models\Program::active()
                ->where('id', '!=', $program->id)
                ->ordered()
                ->limit(3)
                ->get();

            return view('program-detail', compact('program', 'relatedPrograms', 'galleryImages'));
            
        } catch (\Exception $e) {
            Log::error('Error in HomeController@programDetail: ' . $e->getMessage());
            abort(404, 'Program tidak ditemukan');
        }
    }

    /**
     * Menampilkan detail kolom berdasarkan slug
     */
    public function columnDetail($slug)
    {
        try {
            // Ambil kolom dari database berdasarkan slug
            $column = \App\Models\Column::where('slug', $slug)
                ->where('is_active', true)
                ->firstOrFail();
            
            // Ambil gambar dari gallery
            $galleryImages = MediaHelper::getAllImages();
            
            // Related columns (kolom lainnya yang aktif, maksimal 3)
            $relatedColumns = \App\Models\Column::active()
                ->where('id', '!=', $column->id)
                ->latest()
                ->limit(3)
                ->get();

            return view('column-detail', compact('column', 'relatedColumns', 'galleryImages'));
            
        } catch (\Exception $e) {
            Log::error('Error in HomeController@columnDetail: ' . $e->getMessage());
            abort(404, 'Kolom tidak ditemukan');
        }
    }

    /**
     * Test koneksi database dan upload folder
     */
    public function testSystem()
    {
        $results = [];
        
        try {
            // Test database connection
            $connection = DB::connection()->getPdo();
            $results['database'] = [
                'status' => 'connected',
                'driver' => DB::connection()->getDriverName(),
                'database' => DB::connection()->getDatabaseName()
            ];
            
            // Test tables
            $tables = DB::select('SHOW TABLES');
            $results['tables'] = array_map(function($table) {
                return array_values((array)$table)[0];
            }, $tables);
            
            // Test wp_posts
            $postCount = DB::table('wp_posts')->where('post_type', 'post')->count();
            $results['posts'] = [
                'total' => $postCount,
                'published' => DB::table('wp_posts')->where('post_type', 'post')->where('post_status', 'publish')->count(),
                'draft' => DB::table('wp_posts')->where('post_type', 'post')->where('post_status', 'draft')->count()
            ];
            
        } catch (\Exception $e) {
            $results['database'] = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
        }
        
        try {
            // Test uploads folder
            $uploadPath = public_path('uploads');
            $results['uploads'] = [
                'path' => $uploadPath,
                'exists' => is_dir($uploadPath),
                'writable' => is_writable($uploadPath)
            ];
            
            // Test media stats
            $mediaStats = MediaHelper::getMediaStats();
            $results['media'] = $mediaStats;
            
        } catch (\Exception $e) {
            $results['uploads'] = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
        }
        
        return response()->json($results, 200, [], JSON_PRETTY_PRINT);
    }
}
