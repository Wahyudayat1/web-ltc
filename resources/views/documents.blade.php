<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dokumen - Yayasan LTC Indonesia</title>
    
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
                    <a href="{{ route('gallery') }}" class="hover:text-gray-600 transition-colors">Galeri</a>
                    <a href="{{ route('documents') }}" class="text-black font-semibold">Dokumen</a>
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
                Dokumen & Publikasi
            </h1>
            <div class="w-24 h-1 bg-black mx-auto mb-6"></div>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Kumpulan dokumen, laporan, dan publikasi resmi Yayasan LTC Indonesia
            </p>
        </div>
    </section>

    <!-- Documents Grid -->
    <section class="py-16 px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            @if(count($documents) > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($documents as $document)
                        <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                            <div class="p-6">
                                <div class="flex items-center mb-4">
                                    <div class="flex-shrink-0 w-12 h-12 rounded-lg flex items-center justify-center
                                        {{ $document['type'] === 'pdf' ? 'bg-red-100 text-red-600' : '' }}
                                        {{ in_array($document['type'], ['doc', 'docx']) ? 'bg-blue-100 text-blue-600' : '' }}
                                        {{ in_array($document['type'], ['xls', 'xlsx']) ? 'bg-green-100 text-green-600' : '' }}
                                    ">
                                        @if($document['type'] === 'pdf')
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                            </svg>
                                        @elseif(in_array($document['type'], ['doc', 'docx']))
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                            </svg>
                                        @elseif(in_array($document['type'], ['xls', 'xlsx']))
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2"/>
                                            </svg>
                                        @else
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                            </svg>
                                        @endif
                                    </div>
                                    <div class="ml-4 flex-1">
                                        <span class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-full
                                            {{ $document['type'] === 'pdf' ? 'bg-red-100 text-red-800' : '' }}
                                            {{ in_array($document['type'], ['doc', 'docx']) ? 'bg-blue-100 text-blue-800' : '' }}
                                            {{ in_array($document['type'], ['xls', 'xlsx']) ? 'bg-green-100 text-green-800' : '' }}
                                        ">
                                            {{ strtoupper($document['type']) }}
                                        </span>
                                    </div>
                                </div>
                                
                                <h3 class="text-lg font-semibold text-gray-900 mb-2 line-clamp-2">
                                    {{ pathinfo($document['name'], PATHINFO_FILENAME) }}
                                </h3>
                                
                                <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
                                    <span>{{ $document['size'] }}</span>
                                    <span>{{ \Carbon\Carbon::parse($document['date'])->translatedFormat('d M Y') }}</span>
                                </div>
                                
                                <div class="flex space-x-2">
                                    <a href="{{ $document['path'] }}" 
                                       target="_blank"
                                       class="flex-1 bg-black text-white py-2 px-4 rounded-lg text-center text-sm font-medium hover:bg-gray-800 transition-colors">
                                        Lihat
                                    </a>
                                    <a href="{{ $document['path'] }}" 
                                       download
                                       class="flex-1 bg-gray-100 text-gray-700 py-2 px-4 rounded-lg text-center text-sm font-medium hover:bg-gray-200 transition-colors">
                                        Download
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-20">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Belum Ada Dokumen</h3>
                    <p class="text-gray-500 text-lg">Dokumen dan publikasi akan segera tersedia di sini.</p>
                </div>
            @endif
        </div>
    </section>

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

</body>
</html>