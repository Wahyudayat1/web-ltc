<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\MediaController;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/galeri', [HomeController::class, 'gallery'])->name('gallery');
Route::get('/dokumen', [HomeController::class, 'documents'])->name('documents');
Route::get('/berita', [HomeController::class, 'news'])->name('news');
Route::get('/artikel/{slug}', [HomeController::class, 'articleDetail'])->name('article.detail');
Route::get('/kolom/{slug}', [HomeController::class, 'columnDetail'])->name('column.detail');
Route::get('/program/{id}', [HomeController::class, 'programDetail'])->name('program.detail');
Route::get('/metodologi-penciptaan', [HomeController::class, 'methodology'])->name('methodology');

// Language Switch Route
Route::get('/language/{locale}', [LanguageController::class, 'switch'])->name('language.switch');

// API Routes for AJAX
Route::prefix('api')->name('api.')->group(function () {
    Route::get('/articles', [HomeController::class, 'getArticles'])->name('articles');
    Route::get('/gallery', [HomeController::class, 'getGalleryImages'])->name('gallery');
});

// System Test Route
Route::get('/test-system', [HomeController::class, 'testSystem'])->name('test.system');

// Admin Auth Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Protected Admin Routes
    Route::middleware(['admin'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        
        // Programs Management
        Route::resource('programs', \App\Http\Controllers\Admin\ProgramController::class);
        
        // Columns Management
        Route::resource('columns', \App\Http\Controllers\Admin\ColumnController::class);
        
        // Media Management
        Route::get('/media', [MediaController::class, 'index'])->name('media.index');
        Route::post('/media/upload', [MediaController::class, 'upload'])->name('media.upload');
        Route::delete('/media/{id}', [MediaController::class, 'destroy'])->name('media.destroy');
    });
});

// Test database
Route::get('/test-db', function () {
    try {
        $connection = \Illuminate\Support\Facades\DB::connection()->getPdo();
        echo "✅ Koneksi database berhasil!<br><br>";
        
        $tables = \Illuminate\Support\Facades\DB::select('SHOW TABLES');
        echo "<strong>Tabel yang ada di database db_ltc:</strong><br>";
        
        if (empty($tables)) {
            echo "❌ Tidak ada tabel di database!<br><br>";
            echo "<strong>Solusi:</strong><br>";
            echo "1. Pastikan Anda sudah import database WordPress<br>";
            echo "2. Database harus memiliki tabel seperti: wp_posts, wp_postmeta, dll<br>";
        } else {
            echo "<ul>";
            foreach ($tables as $table) {
                $tableName = array_values((array)$table)[0];
                echo "<li>$tableName</li>";
            }
            echo "</ul>";
        }
        
    } catch (\Exception $e) {
        echo "❌ Error: " . $e->getMessage();
    }
});