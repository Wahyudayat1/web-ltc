<?php

namespace App\Helpers;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MediaHelper
{
    /**
     * Ambil semua gambar dari folder uploads
     */
    public static function getAllImages($limit = null)
    {
        $images = [];
        $uploadPath = public_path('uploads');
        
        if (!is_dir($uploadPath)) {
            Log::warning('Upload directory not found: ' . $uploadPath);
            return $images;
        }

        try {
            // Scan semua folder tahun
            $years = File::directories($uploadPath);
            
            foreach ($years as $yearPath) {
                $year = basename($yearPath);
                
                // Skip folder khusus sistem/program/kolom agar tidak masuk ke galeri umum
                if (in_array(strtolower($year), ['logo-ltc', 'program', 'kolom', 'download-manager-files'])) {
                    continue;
                }
                
                // Scan semua folder bulan
                $months = File::directories($yearPath);
                
                if (empty($months)) {
                    // Jika tidak ada subfolder (seperti folder 'Galery Kegiatan' atau folder non-tahun)
                    // Ambil file langsung dari folder ini
                    $files = File::glob($yearPath . '/*.{jpg,jpeg,png,gif,webp,JPG,JPEG,PNG,GIF,WEBP,bmp,BMP,tiff,TIFF}', GLOB_BRACE);
                    
                    foreach ($files as $file) {
                        $relativePath = str_replace(public_path(), '', $file);
                        $relativePath = str_replace('\\', '/', $relativePath);
                        
                        $fileSize = filesize($file);
                        if ($fileSize < 1024) {
                            continue;
                        }
                        
                        $images[] = [
                            'path' => $relativePath,
                            'full_path' => $file,
                            'name' => basename($file),
                            'size' => self::formatBytes($fileSize),
                            'date' => date('Y-m-d H:i:s', filemtime($file)),
                            'year' => $year,
                            'month' => '',
                            'extension' => strtolower(pathinfo($file, PATHINFO_EXTENSION))
                        ];
                    }
                } else {
                    foreach ($months as $monthPath) {
                        $month = basename($monthPath);
                        
                        // Ambil semua file gambar dengan ekstensi yang lebih lengkap
                        $files = File::glob($monthPath . '/*.{jpg,jpeg,png,gif,webp,JPG,JPEG,PNG,GIF,WEBP,bmp,BMP,tiff,TIFF}', GLOB_BRACE);
                        
                        foreach ($files as $file) {
                            $relativePath = str_replace(public_path(), '', $file);
                            $relativePath = str_replace('\\', '/', $relativePath);
                            
                            // Skip jika file terlalu kecil (kemungkinan thumbnail atau corrupt)
                            $fileSize = filesize($file);
                            if ($fileSize < 1024) { // Skip file kurang dari 1KB
                                continue;
                            }
                            
                            $images[] = [
                                'path' => $relativePath,
                                'full_path' => $file,
                                'name' => basename($file),
                                'size' => self::formatBytes($fileSize),
                                'date' => date('Y-m-d H:i:s', filemtime($file)),
                                'year' => $year,
                                'month' => $month,
                                'extension' => strtolower(pathinfo($file, PATHINFO_EXTENSION))
                            ];
                        }
                    }
                }
            }
            
            // Urutkan berdasarkan tanggal terbaru
            usort($images, function($a, $b) {
                return strtotime($b['date']) - strtotime($a['date']);
            });
            
            // Limit jika diperlukan
            if ($limit) {
                $images = array_slice($images, 0, $limit);
            }
            
        } catch (\Exception $e) {
            Log::error('Error scanning upload directory: ' . $e->getMessage());
        }
        
        return $images;
    }

    /**
     * Ambil semua dokumen dari folder uploads
     */
    public static function getAllDocuments($limit = null)
    {
        $documents = [];
        $uploadPath = public_path('uploads');
        
        if (!is_dir($uploadPath)) {
            return $documents;
        }

        try {
            $years = File::directories($uploadPath);
            
            foreach ($years as $yearPath) {
                $year = basename($yearPath);
                $months = File::directories($yearPath);
                
                foreach ($months as $monthPath) {
                    $month = basename($monthPath);
                    
                    // Ambil semua file dokumen
                    $files = File::glob($monthPath . '/*.{pdf,doc,docx,xls,xlsx,ppt,pptx,txt,PDF,DOC,DOCX,XLS,XLSX,PPT,PPTX,TXT}', GLOB_BRACE);
                    
                    foreach ($files as $file) {
                        $relativePath = str_replace(public_path(), '', $file);
                        $relativePath = str_replace('\\', '/', $relativePath);
                        
                        $documents[] = [
                            'path' => $relativePath,
                            'full_path' => $file,
                            'name' => basename($file),
                            'size' => self::formatBytes(filesize($file)),
                            'date' => date('Y-m-d H:i:s', filemtime($file)),
                            'year' => $year,
                            'month' => $month,
                            'type' => strtolower(pathinfo($file, PATHINFO_EXTENSION))
                        ];
                    }
                }
            }
            
            // Urutkan berdasarkan tanggal terbaru
            usort($documents, function($a, $b) {
                return strtotime($b['date']) - strtotime($a['date']);
            });
            
            if ($limit) {
                $documents = array_slice($documents, 0, $limit);
            }
            
        } catch (\Exception $e) {
            Log::error('Error scanning documents: ' . $e->getMessage());
        }
        
        return $documents;
    }

    /**
     * Ambil gambar untuk artikel berdasarkan ID atau fallback
     */
    public static function getArticleImage($articleId, $fallbackIndex = 0)
    {
        try {
            // Coba ambil dari wp_postmeta
            $thumbnailId = DB::table('wp_postmeta')
                ->where('post_id', $articleId)
                ->where('meta_key', '_thumbnail_id')
                ->value('meta_value');
            
            if ($thumbnailId) {
                $imageUrl = DB::table('wp_posts')
                    ->where('ID', $thumbnailId)
                    ->value('guid');
                
                if ($imageUrl && self::imageExists($imageUrl)) {
                    return $imageUrl;
                }
            }
            
            // Fallback ke gambar dari uploads dengan rotasi berdasarkan artikel ID
            $images = self::getAllImages();
            if (!empty($images)) {
                // Gunakan kombinasi artikel ID dan fallback index untuk variasi
                $index = ($articleId + $fallbackIndex) % count($images);
                return $images[$index]['path'];
            }
            
        } catch (\Exception $e) {
            Log::error('Error getting article image: ' . $e->getMessage());
        }
        
        // Ultimate fallback - gunakan artikel ID untuk variasi
        $fallbackImages = [
            '/uploads/2024/04/1.jpeg',
            '/uploads/2024/04/2.jpeg',
            '/uploads/2024/04/3.jpeg',
            '/uploads/2024/04/4.jpeg',
            '/uploads/2024/04/5.jpeg',
            '/uploads/2024/04/6.jpeg',
            '/uploads/2024/04/7.jpeg',
            '/uploads/2024/04/8.jpeg',
            '/uploads/2024/04/9.jpeg',
            '/uploads/2024/04/10.jpeg',
            '/uploads/2024/05/1com.jpg',
            '/uploads/2024/05/1.-Berita-Un-Loading.png'
        ];
        
        $index = ($articleId + $fallbackIndex) % count($fallbackImages);
        return $fallbackImages[$index];
    }

    /**
     * Cek apakah gambar exists
     */
    public static function imageExists($imagePath)
    {
        if (filter_var($imagePath, FILTER_VALIDATE_URL)) {
            // Jika URL external, cek dengan curl
            $ch = curl_init($imagePath);
            curl_setopt($ch, CURLOPT_NOBODY, true);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 5);
            curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            return $httpCode === 200;
        } else {
            // Jika path lokal
            return file_exists(public_path($imagePath));
        }
    }

    /**
     * Format bytes ke KB, MB, GB
     */
    public static function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= pow(1024, $pow);
        
        return round($bytes, $precision) . ' ' . $units[$pow];
    }

    /**
     * Buat placeholder image jika tidak ada
     */
    public static function createPlaceholder()
    {
        $placeholderPath = public_path('uploads/placeholder.jpg');
        
        if (!file_exists($placeholderPath)) {
            // Buat folder jika belum ada
            $uploadDir = dirname($placeholderPath);
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            
            // Buat gambar placeholder sederhana
            $width = 800;
            $height = 600;
            $image = imagecreate($width, $height);
            
            // Warna
            $bg_color = imagecolorallocate($image, 240, 240, 240);
            $text_color = imagecolorallocate($image, 100, 100, 100);
            
            // Text
            $text = 'No Image Available';
            $font_size = 5;
            $text_width = imagefontwidth($font_size) * strlen($text);
            $text_height = imagefontheight($font_size);
            
            $x = ($width - $text_width) / 2;
            $y = ($height - $text_height) / 2;
            
            imagestring($image, $font_size, $x, $y, $text, $text_color);
            
            // Save
            imagejpeg($image, $placeholderPath, 80);
            imagedestroy($image);
        }
        
        return '/uploads/placeholder.jpg';
    }

    /**
     * Ambil statistik media
     */
    public static function getMediaStats()
    {
        $images = self::getAllImages();
        $documents = self::getAllDocuments();
        
        $stats = [
            'total_images' => count($images),
            'total_documents' => count($documents),
            'total_files' => count($images) + count($documents),
            'image_types' => [],
            'document_types' => [],
            'total_size' => 0
        ];
        
        // Hitung tipe gambar
        foreach ($images as $image) {
            $ext = $image['extension'];
            $stats['image_types'][$ext] = ($stats['image_types'][$ext] ?? 0) + 1;
        }
        
        // Hitung tipe dokumen
        foreach ($documents as $doc) {
            $type = $doc['type'];
            $stats['document_types'][$type] = ($stats['document_types'][$type] ?? 0) + 1;
        }
        
        return $stats;
    }
}