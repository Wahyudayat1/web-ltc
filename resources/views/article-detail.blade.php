<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $article->post_title }} - LTC Indonesia</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="/uploads/2024/05/footer-logo.png">
    <link rel="alternate icon" href="/favicon.ico">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google Fonts - Playfair Display & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800;900&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        .font-playfair { font-family: 'Playfair Display', serif; }
        .font-inter { font-family: 'Inter', sans-serif; }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #888; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #555; }
        
        /* Content styling */
        .article-content {
            line-height: 1.8;
        }
        
        .article-content p {
            margin-bottom: 1.5rem;
        }
        
        .article-content h1, .article-content h2, .article-content h3 {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            margin: 2rem 0 1rem 0;
        }
        
        .article-content h1 { font-size: 2.5rem; }
        .article-content h2 { font-size: 2rem; }
        .article-content h3 { font-size: 1.5rem; }
        
        .article-content ul, .article-content ol {
            margin: 1.5rem 0;
            padding-left: 2rem;
        }
        
        .article-content li {
            margin-bottom: 0.5rem;
        }
        
        .article-content blockquote {
            border-left: 4px solid #000;
            padding-left: 1.5rem;
            margin: 2rem 0;
            font-style: italic;
            color: #666;
        }
        
        .article-content img {
            max-width: 100%;
            height: auto;
            margin: 2rem 0;
            border-radius: 8px;
        }
    </style>
</head>
<body class="bg-white text-black font-inter antialiased">

    <!-- Navigation -->
    <nav class="fixed top-0 left-0 right-0 z-50 bg-white/95 backdrop-blur-md shadow-sm">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <a href="{{ route('home') }}" class="flex items-center space-x-3">
                    <img src="/uploads/logo-ltc/ltc-logo.png" alt="LTC Indonesia Logo" class="h-10 w-10 sm:h-12 sm:w-12 object-contain">
                    <span class="font-playfair text-2xl sm:text-3xl font-bold tracking-tight text-black">LTC Indonesia</span>
                </a>
                <div class="hidden md:flex items-center space-x-8 text-sm font-medium text-black">
                    <a href="{{ route('home') }}#home" class="hover:text-gray-600 transition-colors">Beranda</a>
                    <a href="{{ route('home') }}#about" class="hover:text-gray-600 transition-colors">Tentang</a>
                    <a href="{{ route('home') }}#programs" class="hover:text-gray-600 transition-colors">Program</a>
                    <a href="{{ route('home') }}#news" class="hover:text-gray-600 transition-colors">Berita</a>
                    <a href="{{ route('gallery') }}" class="hover:text-gray-600 transition-colors">Galeri</a>
                    <a href="{{ route('home') }}#contact" class="hover:text-gray-600 transition-colors">Kontak</a>
                    <div class="border-l border-gray-300 pl-8">
                        <a href="{{ route('admin.login') }}" class="inline-flex items-center px-4 py-2 bg-black text-white text-sm font-medium hover:bg-gray-800 transition-all duration-300 rounded-full">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            Admin
                        </a>
                    </div>
                </div>
                <button class="md:hidden text-black" onclick="toggleMobileMenu()">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>
    </nav>

    <!-- Article Header -->
    <section class="pt-32 pb-16 px-6 lg:px-8 bg-gradient-to-b from-gray-50 to-white">
        <div class="max-w-4xl mx-auto">
            <!-- Breadcrumb -->
            <nav class="mb-8">
                <ol class="flex items-center space-x-2 text-sm text-gray-500">
                    <li><a href="{{ route('home') }}" class="hover:text-black transition-colors">Beranda</a></li>
                    <li><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg></li>
                    <li><a href="{{ route('home') }}#news" class="hover:text-black transition-colors">Berita</a></li>
                    <li><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg></li>
                    <li class="text-black font-medium">{{ \Illuminate\Support\Str::limit($article->post_title, 50) }}</li>
                </ol>
            </nav>

            <!-- Article Meta -->
            <div class="flex items-center space-x-4 mb-8">
                <div class="flex items-center text-sm text-gray-600">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ $article->formatted_date }}
                </div>
                <div class="flex items-center text-sm text-gray-600">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    Admin LTC
                </div>
            </div>

            <!-- Article Title -->
            <h1 class="font-playfair text-4xl md:text-5xl lg:text-6xl font-bold leading-tight mb-8">
                {{ $article->post_title }}
            </h1>

            <!-- Article Excerpt -->
            @if($article->post_excerpt)
                <p class="text-xl text-gray-600 leading-relaxed mb-8">
                    {{ $article->post_excerpt }}
                </p>
            @endif
        </div>
    </section>

    <!-- Featured Image -->
    <section class="px-6 lg:px-8 mb-16">
        <div class="max-w-4xl mx-auto">
            <div class="relative overflow-hidden rounded-2xl shadow-2xl">
                <img src="{{ $article->image_url }}" 
                     alt="{{ $article->post_title }}" 
                     class="w-full h-96 md:h-[500px] object-cover"
                     onerror="this.src='/uploads/2024/04/1.jpeg'">
                <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
            </div>
        </div>
    </section>

    <!-- Article Content -->
    <section class="px-6 lg:px-8 pb-16">
        <div class="max-w-4xl mx-auto">
            <div class="article-content text-lg text-gray-800">
                {!! $article->post_content !!}
            </div>
        </div>
    </section>

    <!-- Share & Back Section -->
    <section class="px-6 lg:px-8 pb-16">
        <div class="max-w-4xl mx-auto">
            <div class="border-t border-gray-200 pt-8">
                <div class="flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0">
                    <!-- Back Button -->
                    <a href="{{ route('home') }}#news" class="inline-flex items-center px-6 py-3 bg-black text-white font-medium hover:bg-gray-800 transition-colors rounded-full">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Kembali ke Berita
                    </a>

                    <!-- Share Buttons -->
                    <div class="flex items-center space-x-4">
                        <span class="text-sm text-gray-600">Bagikan:</span>
                        <div class="flex space-x-2">
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->fullUrl()) }}" 
                               target="_blank" 
                               class="w-10 h-10 bg-blue-600 hover:bg-blue-700 text-white rounded-full flex items-center justify-center transition-colors">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                </svg>
                            </a>
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->fullUrl()) }}&text={{ urlencode($article->post_title) }}" 
                               target="_blank" 
                               class="w-10 h-10 bg-blue-400 hover:bg-blue-500 text-white rounded-full flex items-center justify-center transition-colors">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                                </svg>
                            </a>
                            <a href="https://wa.me/?text={{ urlencode($article->post_title . ' - ' . request()->fullUrl()) }}" 
                               target="_blank" 
                               class="w-10 h-10 bg-green-500 hover:bg-green-600 text-white rounded-full flex items-center justify-center transition-colors">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Articles -->
    @if(isset($relatedArticles) && $relatedArticles->count() > 0)
    <section class="px-6 lg:px-8 pb-24 bg-gray-50">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="font-playfair text-4xl md:text-5xl font-bold mb-6">
                    Berita Terkait
                </h2>
                <div class="w-24 h-1 bg-black mx-auto"></div>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($relatedArticles as $index => $related)
                    <article class="group cursor-pointer bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-500 hover:-translate-y-2">
                        <div class="relative overflow-hidden h-48">
                            <img src="{{ $related->image_url }}" 
                                 alt="{{ $related->post_title }}" 
                                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                                 onerror="this.src='/uploads/2024/04/{{ ($index % 10) + 1 }}.jpeg'">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                            <div class="absolute top-4 left-4">
                                <span class="inline-flex items-center px-2 py-1 bg-white/90 text-black text-xs font-medium rounded-full">
                                    {{ \Carbon\Carbon::parse($related->post_date)->translatedFormat('d M') }}
                                </span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="font-playfair text-xl font-bold mb-3 group-hover:text-gray-600 transition-colors line-clamp-2">
                                {{ $related->post_title }}
                            </h3>
                            <p class="text-gray-600 text-sm leading-relaxed mb-4 line-clamp-3">
                                {{ \Illuminate\Support\Str::limit(strip_tags($related->post_excerpt ?: $related->post_content), 120) }}
                            </p>
                            <a href="{{ route('article.detail', $related->post_name ?: $related->ID) }}" class="inline-flex items-center text-black font-medium hover:text-gray-600 group-hover:translate-x-1 transition-all">
                                Baca Selengkapnya
                                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Footer -->
    <footer class="bg-black text-white py-16 px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-12 mb-12">
                <div class="lg:col-span-2">
                    <div class="flex items-center space-x-3 mb-4">
                        <img src="/uploads/logo-ltc/ltc-logo.png" alt="LTC Indonesia Logo" class="h-12 w-12 object-contain">
                        <h3 class="font-playfair text-4xl font-bold">LTC Indonesia</h3>
                    </div>
                    <p class="text-gray-400 text-lg mb-6 max-w-md">
                        {{ __('messages.footer.description') }}
                    </p>
                </div>
                
                <div>
                    <h4 class="font-semibold text-lg mb-6">Navigasi</h4>
                    <ul class="space-y-3 text-gray-400">
                        <li><a href="{{ route('home') }}#home" class="hover:text-white transition-colors">Beranda</a></li>
                        <li><a href="{{ route('home') }}#about" class="hover:text-white transition-colors">Tentang</a></li>
                        <li><a href="{{ route('home') }}#programs" class="hover:text-white transition-colors">Program</a></li>
                        <li><a href="{{ route('home') }}#news" class="hover:text-white transition-colors">Berita</a></li>
                        <li><a href="{{ route('gallery') }}" class="hover:text-white transition-colors">Galeri</a></li>
                        <li><a href="{{ route('home') }}#contact" class="hover:text-white transition-colors">Kontak</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-800 pt-8">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <p class="text-gray-400 text-sm mb-4 md:mb-0">
                        &copy; {{ date('Y') }} LTC Indonesia. All rights reserved.
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        function toggleMobileMenu() {
            const mobileMenu = document.getElementById('mobile-menu');
            if (mobileMenu) {
                mobileMenu.classList.toggle('hidden');
            }
        }

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>

</body>
</html>