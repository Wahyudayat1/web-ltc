@extends('admin.layouts.app')

@section('title', 'Edit Program')
@section('page-title', 'Edit Program')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.programs.index') }}" class="text-gray-600 hover:text-gray-900">
        <svg class="w-5 h-5 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Kembali ke Daftar Program
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
    <form action="{{ route('admin.programs.update', $program->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Judul Indonesia -->
            <div>
                <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                    Judul (Indonesia) <span class="text-red-500">*</span>
                </label>
                <input type="text" name="title" id="title" value="{{ old('title', $program->title) }}" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent @error('title') border-red-500 @enderror">
                @error('title')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Judul English -->
            <div>
                <label for="title_en" class="block text-sm font-medium text-gray-700 mb-2">
                    Judul (English)
                </label>
                <input type="text" name="title_en" id="title_en" value="{{ old('title_en', $program->title_en) }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent @error('title_en') border-red-500 @enderror">
                @error('title_en')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Deskripsi Indonesia -->
        <div class="mt-6">
            <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                Deskripsi (Indonesia) <span class="text-red-500">*</span>
            </label>
            <textarea name="description" id="description" rows="4" required
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent @error('description') border-red-500 @enderror">{{ old('description', $program->description) }}</textarea>
            @error('description')
            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <!-- Deskripsi English -->
        <div class="mt-6">
            <label for="description_en" class="block text-sm font-medium text-gray-700 mb-2">
                Deskripsi (English)
            </label>
            <textarea name="description_en" id="description_en" rows="4"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent @error('description_en') border-red-500 @enderror">{{ old('description_en', $program->description_en) }}</textarea>
            @error('description_en')
            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
            <!-- URL Gambar -->
            <div>
                <label for="image" class="block text-sm font-medium text-gray-700 mb-2">
                    URL Gambar
                </label>
                <input type="text" name="image" id="image" value="{{ old('image', $program->image) }}" placeholder="https://example.com/image.jpg"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent @error('image') border-red-500 @enderror">
                <p class="mt-1 text-xs text-gray-500">Masukkan URL gambar atau path relatif (contoh: /uploads/2024/04/image.jpg)</p>
                @error('image')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
                
                @if($program->image)
                <div class="mt-2">
                    <p class="text-xs text-gray-500 mb-1">Preview:</p>
                    <img src="{{ $program->image }}" alt="{{ $program->title }}" class="h-24 w-24 object-cover rounded border border-gray-200">
                </div>
                @endif
            </div>

            <!-- Urutan -->
            <div>
                <label for="order" class="block text-sm font-medium text-gray-700 mb-2">
                    Urutan <span class="text-red-500">*</span>
                </label>
                <input type="number" name="order" id="order" value="{{ old('order', $program->order) }}" min="0" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent @error('order') border-red-500 @enderror">
                <p class="mt-1 text-xs text-gray-500">Angka lebih kecil akan ditampilkan lebih dulu</p>
                @error('order')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Status Aktif -->
        <div class="mt-6">
            <label class="flex items-center">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $program->is_active) ? 'checked' : '' }}
                    class="w-4 h-4 text-yellow-600 border-gray-300 rounded focus:ring-yellow-500">
                <span class="ml-2 text-sm text-gray-700">Program Aktif (tampilkan di website)</span>
            </label>
        </div>

        <!-- Tombol Aksi -->
        <div class="mt-8 flex justify-end space-x-3">
            <a href="{{ route('admin.programs.index') }}" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                Batal
            </a>
            <button type="submit" class="px-6 py-2 bg-gradient-to-r from-yellow-400 to-yellow-600 text-white rounded-lg hover:from-yellow-500 hover:to-yellow-700 transition-all shadow-md">
                <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Update Program
            </button>
        </div>
    </form>
</div>
@endsection
