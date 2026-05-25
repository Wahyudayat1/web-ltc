<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index()
    {
        $posts = DB::table('wp_posts')
            ->where('post_type', 'post')
            ->orderBy('post_date', 'desc')
            ->paginate(10);

        return view('admin.posts.index', compact('posts'));
    }

    public function create()
    {
        return view('admin.posts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'post_title' => 'required|max:255',
            'post_content' => 'required',
            'post_excerpt' => 'nullable',
            'post_status' => 'required|in:publish,draft',
        ]);

        $postName = Str::slug($request->post_title);
        
        // Check if slug exists and make it unique
        $originalSlug = $postName;
        $counter = 1;
        while (DB::table('wp_posts')->where('post_name', $postName)->exists()) {
            $postName = $originalSlug . '-' . $counter;
            $counter++;
        }

        $postId = DB::table('wp_posts')->insertGetId([
            'post_author' => 1,
            'post_date' => now(),
            'post_date_gmt' => now(),
            'post_content' => $request->post_content,
            'post_title' => $request->post_title,
            'post_excerpt' => $request->post_excerpt ?? '',
            'post_status' => $request->post_status,
            'comment_status' => 'closed',
            'ping_status' => 'closed',
            'post_password' => '',
            'post_name' => $postName,
            'to_ping' => '',
            'pinged' => '',
            'post_modified' => now(),
            'post_modified_gmt' => now(),
            'post_content_filtered' => '',
            'post_parent' => 0,
            'guid' => url('/artikel/' . $postName),
            'menu_order' => 0,
            'post_type' => 'post',
            'post_mime_type' => '',
            'comment_count' => 0,
        ]);

        return redirect()->route('admin.posts.index')->with('success', 'Artikel berhasil dibuat!');
    }

    public function show($id)
    {
        $post = DB::table('wp_posts')->where('ID', $id)->first();
        
        if (!$post) {
            return redirect()->route('admin.posts.index')->with('error', 'Artikel tidak ditemukan!');
        }

        return view('admin.posts.show', compact('post'));
    }

    public function edit($id)
    {
        $post = DB::table('wp_posts')->where('ID', $id)->first();
        
        if (!$post) {
            return redirect()->route('admin.posts.index')->with('error', 'Artikel tidak ditemukan!');
        }

        return view('admin.posts.edit', compact('post'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'post_title' => 'required|max:255',
            'post_content' => 'required',
            'post_excerpt' => 'nullable',
            'post_status' => 'required|in:publish,draft',
        ]);

        $post = DB::table('wp_posts')->where('ID', $id)->first();
        
        if (!$post) {
            return redirect()->route('admin.posts.index')->with('error', 'Artikel tidak ditemukan!');
        }

        $postName = Str::slug($request->post_title);
        
        // Check if slug exists (excluding current post) and make it unique
        $originalSlug = $postName;
        $counter = 1;
        while (DB::table('wp_posts')->where('post_name', $postName)->where('ID', '!=', $id)->exists()) {
            $postName = $originalSlug . '-' . $counter;
            $counter++;
        }

        DB::table('wp_posts')->where('ID', $id)->update([
            'post_date' => $post->post_date, // Keep original date
            'post_content' => $request->post_content,
            'post_title' => $request->post_title,
            'post_excerpt' => $request->post_excerpt ?? '',
            'post_status' => $request->post_status,
            'post_name' => $postName,
            'post_modified' => now(),
            'post_modified_gmt' => now(),
            'guid' => url('/artikel/' . $postName),
        ]);

        return redirect()->route('admin.posts.index')->with('success', 'Artikel berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $post = DB::table('wp_posts')->where('ID', $id)->first();
        
        if (!$post) {
            return redirect()->route('admin.posts.index')->with('error', 'Artikel tidak ditemukan!');
        }

        DB::table('wp_posts')->where('ID', $id)->delete();
        DB::table('wp_postmeta')->where('post_id', $id)->delete();

        return redirect()->route('admin.posts.index')->with('success', 'Artikel berhasil dihapus!');
    }
}