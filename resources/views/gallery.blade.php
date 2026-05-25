<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri - Yayasan LTC</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800;900&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        .font-playfair { font-family: 'Playfair Display', serif; }
        .font-inter { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-white text-black font-inter antialiased">

    <!-- Navigation -->
    <nav class="fixed top-0 left-0 right-0 z-50 bg-white/90 backdrop-blur-md border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <div class="font-playfair text-3xl font-bold tracking-tight">
                    <a href="{{ route('home') }}">LTC</a>
                </div>
                <div class="hidden md:flex items-center space-x-8 text-sm font-medium">
                    <a href="{{ route('home') }}" class="hover:text-gray-600 transition-colors">Beranda</a>
                    <a href="{{ route('gallery') }}" class="text-black font-semibold">Galeri</a>
                    <a href="{{ route('documents') }}" class="hover:text-gray-600 transition-colors">Dokumen</a>
                    <div class="border-l border-gray-300 pl-8">
                        <a href="{{ route('admin.login') }}" class="inline-flex items-center px-4 py-2 bg-black text-white text-sm font-medium hover:bg-gray-800 transition-colors rounded-full">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            Admin
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Header -->
    <section class="pt-32 pb-16 px-6 lg:px-8 bg-gray-50">
        <div class="max-w-7xl mx-auto text-center">
            <h1 class="font-playfair text-5xl md:text-6xl font-bold mb-6">
                Galeri Kegiatan
            </h1>
            <div class="w-24 h-1 bg-black mx-auto mb-6"></div>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Dokumentasi kegiatan dan program yang telah kami laksanakan untuk kemajuan pendidikan Indonesia
            </p>
        </div>
    </section>

    <!-- Gallery Grid -->
    <section class="py-16 px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            @if(count($images) > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    @foreach($images as $index => $image)
                        <div class="group relative overflow-hidden rounded-lg {{ $index % 7 === 0 ? 'md:col-span-2 md:row-span-2' : '' }} aspect-square cursor-pointer bg-gray-100">
                            <img src="{{ $image['path'] }}" 
                                 alt="{{ $image['name'] }}" 
                                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                                 onclick="openLightbox('{{ $image['path'] }}', '{{ $image['name'] }}')">
                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/40 transition-all duration-300 flex items-center justify-center">
                                <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/60 to-transparent p-4">
                                <p class="text-white text-sm font-medium">{{ $image['name'] }}</p>
                                <p class="text-white/80 text-xs">{{ \Carbon\Carbon::parse($image['date'])->translatedFormat('d F Y') }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-20">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Belum Ada Gambar</h3>
                    <p class="text-gray-500 text-lg">Galeri akan segera diisi dengan dokumentasi kegiatan kami.</p>
                </div>
            @endif
        </div>
    </section>

    <!-- Lightbox -->
    <div id="lightbox" class="hidden fixed inset-0 bg-black/90 flex items-center justify-center z-50 p-4">
        <div class="relative max-w-4xl max-h-full">
            <img id="lightbox-image" src="" alt="" class="max-w-full max-h-full object-contain">
            <button onclick="closeLightbox()" class="absolute top-4 right-4 text-white hover:text-gray-300 text-3xl font-bold">&times;</button>
            <div class="absolute bottom-4 left-4 text-white">
                <p id="lightbox-title" class="text-lg font-medium"></p>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-black text-white py-16 px-6 lg:px-8">
        <div class="max-w-7xl mx-auto text-center">
            <div class="font-playfair text-3xl font-bold mb-4">LTC</div>
            <p class="text-gray-400 mb-8">Yayasan LTC Indonesia</p>
            <div class="flex justify-center space-x-6 text-sm">
                <a href="{{ route('home') }}" class="hover:text-gray-300">Beranda</a>
                <a href="{{ route('gallery') }}" class="hover:text-gray-300">Galeri</a>
                <a href="{{ route('documents') }}" class="hover:text-gray-300">Dokumen</a>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-sm text-gray-400">
                <p>&copy; {{ date('Y') }} Yayasan LTC Indonesia. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        function openLightbox(src, title) {
            document.getElementById('lightbox-image').src = src;
            document.getElementById('lightbox-title').textContent = title;
            document.getElementById('lightbox').classList.remove('hidden');
        }

        function closeLightbox() {
            document.getElementById('lightbox').classList.add('hidden');
        }

        // Close lightbox with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeLightbox();
            }
        });

        // Close lightbox when clicking outside image
        document.getElementById('lightbox').addEventListener('click', function(e) {
            if (e.target === this) {
                closeLightbox();
            }
        });
    </script>

</body>
</html>