@extends('admin.layouts.app')

@section('title', 'Edit Kolom')
@section('page-title', 'Edit Kolom')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.columns.index') }}" class="text-gray-600 hover:text-gray-900">
        <svg class="w-5 h-5 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Kembali ke Daftar Kolom
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
    <form action="{{ route('admin.columns.update', $column->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Judul -->
            <div>
                <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                    Judul <span class="text-red-500">*</span>
                </label>
                <input type="text" name="title" id="title" value="{{ old('title', $column->title) }}" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent @error('title') border-red-500 @enderror">
                @error('title')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Slug -->
            <div>
                <label for="slug" class="block text-sm font-medium text-gray-700 mb-2">
                    Slug (URL)
                </label>
                <input type="text" name="slug" id="slug" value="{{ old('slug', $column->slug) }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent @error('slug') border-red-500 @enderror">
                <p class="mt-1 text-xs text-gray-500">Kosongkan untuk auto-generate dari judul</p>
                @error('slug')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Excerpt -->
        <div class="mt-6">
            <label for="excerpt" class="block text-sm font-medium text-gray-700 mb-2">
                Excerpt (Ringkasan) <span class="text-red-500">*</span>
            </label>
            <textarea name="excerpt" id="excerpt" rows="3" required
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent @error('excerpt') border-red-500 @enderror">{{ old('excerpt', $column->excerpt) }}</textarea>
            <p class="mt-1 text-xs text-gray-500">Ringkasan singkat yang ditampilkan di halaman utama</p>
            @error('excerpt')
            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <!-- Content -->
        <div class="mt-6">
            <label for="content" class="block text-sm font-medium text-gray-700 mb-2">
                Konten Lengkap <span class="text-red-500">*</span>
            </label>
            <textarea name="content" id="content" rows="12" required
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent font-mono text-sm @error('content') border-red-500 @enderror">{{ old('content', $column->content) }}</textarea>
            <p class="mt-1 text-xs text-gray-500">Gunakan HTML untuk formatting (contoh: &lt;p&gt;, &lt;h2&gt;, &lt;ul&gt;, &lt;li&gt;)</p>
            @error('content')
            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
            <!-- URL Gambar -->
            <div>
                <label for="image" class="block text-sm font-medium text-gray-700 mb-2">
                    URL Gambar
                </label>
                <input type="text" name="image" id="image" value="{{ old('image', $column->image) }}" placeholder="/uploads/2024/04/image.jpg"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent @error('image') border-red-500 @enderror">
                <p class="mt-1 text-xs text-gray-500">Path relatif atau URL lengkap gambar</p>
                @error('image')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
                
                @if($column->image)
                <div class="mt-2">
                    <p class="text-xs text-gray-500 mb-1">Preview:</p>
                    <img src="{{ $column->image }}" alt="{{ $column->title }}" class="h-24 w-24 object-cover rounded border border-gray-200">
                </div>
                @endif
            </div>

            <!-- Tanggal Publish -->
            <div>
                <label for="published_date" class="block text-sm font-medium text-gray-700 mb-2">
                    Tanggal Publish <span class="text-red-500">*</span>
                </label>
                <input type="date" name="published_date" id="published_date" value="{{ old('published_date', $column->published_date->format('Y-m-d')) }}" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent @error('published_date') border-red-500 @enderror">
                @error('published_date')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Status Aktif -->
        <div class="mt-6">
            <label class="flex items-center">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $column->is_active) ? 'checked' : '' }}
                    class="w-4 h-4 text-yellow-600 border-gray-300 rounded focus:ring-yellow-500">
                <span class="ml-2 text-sm text-gray-700">Kolom Aktif (tampilkan di website)</span>
            </label>
        </div>

        <!-- Tombol Aksi -->
        <div class="mt-8 flex justify-end space-x-3">
            <a href="{{ route('admin.columns.index') }}" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                Batal
            </a>
            <button type="submit" class="px-6 py-2 bg-gradient-to-r from-yellow-400 to-yellow-600 text-white rounded-lg hover:from-yellow-500 hover:to-yellow-700 transition-all shadow-md">
                <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Update Kolom
            </button>
        </div>
    </form>
</div>
@endsection
