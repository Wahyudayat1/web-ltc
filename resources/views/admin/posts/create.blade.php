@extends('admin.layouts.app')

@section('title', 'Tambah Artikel')

@section('content')
<div class="mb-8">
    <div class="flex items-center space-x-4 mb-4">
        <a href="{{ route('admin.posts.index') }}" class="text-gray-500 hover:text-gray-700">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <h1 class="text-3xl font-bold text-gray-900">Tambah Artikel Baru</h1>
    </div>
    <p class="text-gray-600">Buat artikel atau berita baru untuk website</p>
</div>

<form method="POST" action="{{ route('admin.posts.store') }}" class="space-y-6">
    @csrf
    
    <div class="bg-white rounded-lg shadow p-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <div>
                    <label for="post_title" class="block text-sm font-medium text-gray-700 mb-2">Judul Artikel *</label>
                    <input type="text" 
                           id="post_title" 
                           name="post_title" 
                           value="{{ old('post_title') }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent"
                           placeholder="Masukkan judul artikel..."
                           required>
                    @error('post_title')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="post_excerpt" class="block text-sm font-medium text-gray-700 mb-2">Ringkasan (Opsional)</label>
                    <textarea id="post_excerpt" 
                              name="post_excerpt" 
                              rows="3"
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent"
                              placeholder="Ringkasan singkat artikel...">{{ old('post_excerpt') }}</textarea>
                    @error('post_excerpt')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="post_content" class="block text-sm font-medium text-gray-700 mb-2">Konten Artikel *</label>
                    <textarea id="post_content" 
                              name="post_content" 
                              rows="15"
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent"
                              placeholder="Tulis konten artikel di sini..."
                              required>{{ old('post_content') }}</textarea>
                    @error('post_content')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <div class="bg-gray-50 rounded-lg p-4">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Pengaturan Publikasi</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label for="post_status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                            <select id="post_status" 
                                    name="post_status" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500">
                                <option value="draft" {{ old('post_status') === 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="publish" {{ old('post_status') === 'publish' ? 'selected' : '' }}>Publish</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="bg-blue-50 rounded-lg p-4">
                    <h4 class="text-sm font-medium text-blue-900 mb-2">💡 Tips Menulis Artikel</h4>
                    <ul class="text-sm text-blue-800 space-y-1">
                        <li>• Gunakan judul yang menarik dan deskriptif</li>
                        <li>• Tulis ringkasan yang menggambarkan isi artikel</li>
                        <li>• Gunakan paragraf pendek untuk kemudahan baca</li>
                        <li>• Simpan sebagai draft dulu untuk review</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex justify-between items-center pt-6 border-t border-gray-200 mt-6">
            <a href="{{ route('admin.posts.index') }}" class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                Batal
            </a>
            
            <div class="flex space-x-3">
                <button type="submit" 
                        name="post_status" 
                        value="draft"
                        class="px-6 py-3 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
                    Simpan Draft
                </button>
                <button type="submit" 
                        name="post_status" 
                        value="publish"
                        class="px-6 py-3 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition-colors">
                    Publikasikan
                </button>
            </div>
        </div>
    </div>
</form>

<script>
// Auto-resize textarea
document.getElementById('post_content').addEventListener('input', function() {
    this.style.height = 'auto';
    this.style.height = this.scrollHeight + 'px';
});
</script>
@endsection