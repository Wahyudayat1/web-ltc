@extends('admin.layouts.app')

@section('title', 'Preview Artikel')

@section('content')
<div class="mb-8">
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <a href="{{ route('admin.posts.index') }}" class="text-gray-500 hover:text-gray-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Preview Artikel</h1>
                <p class="text-gray-600">{{ $post->post_title }}</p>
            </div>
        </div>
        
        <div class="flex space-x-3">
            <a href="{{ route('admin.posts.edit', $post->ID) }}" class="px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition-colors">
                Edit Artikel
            </a>
            @if($post->post_status === 'publish')
                <a href="{{ url('/artikel/' . $post->post_name) }}" target="_blank" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    Lihat di Website
                </a>
            @endif
        </div>
    </div>
</div>

<!-- Article Preview -->
<div class="bg-white rounded-lg shadow overflow-hidden">
    <!-- Article Header -->
    <div class="px-8 py-6 border-b border-gray-200">
        <div class="flex items-center justify-between mb-4">
            <span class="px-3 py-1 text-sm rounded-full {{ $post->post_status === 'publish' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                {{ $post->post_status === 'publish' ? 'Published' : 'Draft' }}
            </span>
            <span class="text-sm text-gray-500">
                {{ \Carbon\Carbon::parse($post->post_date)->format('d M Y, H:i') }}
            </span>
        </div>
        
        <h1 class="text-4xl font-bold text-gray-900 mb-4 font-playfair">{{ $post->post_title }}</h1>
        
        @if($post->post_excerpt)
            <p class="text-xl text-gray-600 leading-relaxed">{{ $post->post_excerpt }}</p>
        @endif
    </div>

    <!-- Article Content -->
    <div class="px-8 py-8">
        <div class="prose prose-lg max-w-none">
            {!! nl2br(e($post->post_content)) !!}
        </div>
    </div>

    <!-- Article Meta -->
    <div class="px-8 py-6 bg-gray-50 border-t border-gray-200">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm text-gray-600">
            <div>
                <h4 class="font-medium text-gray-900 mb-2">Informasi Artikel</h4>
                <p><strong>ID:</strong> {{ $post->ID }}</p>
                <p><strong>Slug:</strong> {{ $post->post_name }}</p>
                <p><strong>Status:</strong> {{ $post->post_status }}</p>
                <p><strong>Tipe:</strong> {{ $post->post_type }}</p>
            </div>
            <div>
                <h4 class="font-medium text-gray-900 mb-2">Tanggal</h4>
                <p><strong>Dibuat:</strong> {{ \Carbon\Carbon::parse($post->post_date)->format('d M Y, H:i') }}</p>
                <p><strong>Dimodifikasi:</strong> {{ \Carbon\Carbon::parse($post->post_modified)->format('d M Y, H:i') }}</p>
                @if($post->post_status === 'publish')
                    <p><strong>URL:</strong> <a href="{{ url('/artikel/' . $post->post_name) }}" target="_blank" class="text-blue-600 hover:text-blue-800">{{ url('/artikel/' . $post->post_name) }}</a></p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Actions -->
<div class="mt-6 flex justify-between">
    <form method="POST" action="{{ route('admin.posts.destroy', $post->ID) }}" onsubmit="return confirm('Yakin ingin menghapus artikel ini? Tindakan ini tidak dapat dibatalkan.')">
        @csrf
        @method('DELETE')
        <button type="submit" class="px-6 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
            🗑️ Hapus Artikel
        </button>
    </form>
    
    <div class="flex space-x-3">
        <a href="{{ route('admin.posts.index') }}" class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
            Kembali ke Daftar
        </a>
        <a href="{{ route('admin.posts.edit', $post->ID) }}" class="px-6 py-3 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition-colors">
            Edit Artikel
        </a>
    </div>
</div>

<style>
.prose {
    color: #374151;
    line-height: 1.75;
}

.prose p {
    margin-bottom: 1.25rem;
}

.prose h1, .prose h2, .prose h3, .prose h4, .prose h5, .prose h6 {
    color: #111827;
    font-weight: 600;
    margin-top: 2rem;
    margin-bottom: 1rem;
}

.prose h1 { font-size: 2.25rem; }
.prose h2 { font-size: 1.875rem; }
.prose h3 { font-size: 1.5rem; }
.prose h4 { font-size: 1.25rem; }

.prose ul, .prose ol {
    margin-bottom: 1.25rem;
    padding-left: 1.5rem;
}

.prose li {
    margin-bottom: 0.5rem;
}

.prose blockquote {
    border-left: 4px solid #e5e7eb;
    padding-left: 1rem;
    margin: 1.5rem 0;
    font-style: italic;
    color: #6b7280;
}

.prose strong {
    font-weight: 600;
    color: #111827;
}

.prose em {
    font-style: italic;
}
</style>
@endsection