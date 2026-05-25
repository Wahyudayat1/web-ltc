<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semua Berita - LTC Indonesia</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="/uploads/2024/05/footer-logo.png">
    <link rel="alternate icon" href="/favicon.ico">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google Fonts - Playfair Display & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800;900&family:Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        .font-playfair { font-family: 'Playfair Display', serif; }
        .font-inter { font-family: 'Inter', sans-serif; }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #888; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #555; }
        
        /* Smooth transitions */
        * { transition: all 0.3s ease; }
        
        /* Image hover effects */
        .article-image {
            transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .article-card:hover .article-image {
            transform: scale(1.08);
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
                    <a href="{{ route('home') }}#news" class="text-gray-600">Berita</a>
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

    <!-- Page Header -->
    <section class="pt-32 pb-16 px-6 lg:px-8 bg-gradient-to-b from-gray-50 to-white">
        <div class="max-w-7xl mx-auto text-center">
            <!-- Breadcrumb -->
            <nav class="mb-8">
                <ol class="flex items-center justify-center space-x-2 text-sm text-gray-500">
                    <li><a href="{{ route('home') }}" class="hover:text-black transition-colors">Beranda</a></li>
                    <li><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg></li>
                    <li class="text-black font-medium">Semua Berita</li>
                </ol>
            </nav>

            <h1 class="font-playfair text-5xl md:text-6xl lg:text-7xl font-bold leading-tight mb-6">
                Berita Terkini
            </h1>
            <div class="w-24 h-1 bg-black mx-auto mb-6"></div>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Ikuti perkembangan terbaru kegiatan dan program LTC Indonesia
            </p>
        </div>
    </section>

    <!-- Articles Grid -->
    <section class="py-16 px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            @if(isset($articles) && $articles->count() > 0)
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8" id="articles-grid">
                    @foreach($articles as $index => $article)
                        <article class="article-card group cursor-pointer bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-500 hover:-translate-y-2">
                            <div class="relative overflow-hidden h-64">
                                <img src="{{ $article->image_url }}" 
                                     alt="{{ $article->post_title }}" 
                                     class="w-full h-full object-cover article-image"
                                     onerror="this.src='/uploads/2024/04/{{ ($index % 10) + 1 }}.jpeg'">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                                <div class="absolute top-4 left-4">
                                    <span class="inline-flex items-center px-3 py-1 bg-white/90 text-black text-sm font-medium rounded-full">
                                        {{ $article->formatted_date }}
                                    </span>
                                </div>
                            </div>
                            <div class="p-6">
                                <h3 class="font-playfair text-xl font-bold mb-3 group-hover:text-gray-600 transition-colors line-clamp-2">
                                    {{ $article->post_title }}
                                </h3>
                                <p class="text-gray-600 text-sm leading-relaxed mb-4 line-clamp-3">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($article->post_excerpt ?: $article->post_content), 150) }}
                                </p>
                                <a href="{{ route('article.detail', $article->post_name ?: $article->ID) }}" class="inline-flex items-center text-black font-medium hover:text-gray-600 group-hover:translate-x-1 transition-all">
                                    Baca Selengkapnya
                                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>

                <!-- Load More Button -->
                <div class="text-center mt-16">
                    <button id="load-more-btn" class="inline-flex items-center px-8 py-4 bg-black text-white text-lg font-medium hover:bg-gray-800 transition-colors rounded-full">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        <span id="load-more-text">Muat Lebih Banyak</span>
                    </button>
                </div>
            @else
                <div class="text-center py-20">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Belum Ada Berita</h3>
                    <p class="text-gray-500 text-lg">Berita terbaru akan segera hadir di sini.</p>
                </div>
            @endif
        </div>
    </section>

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
                        <li><a href="{{ route('news') }}" class="hover:text-white transition-colors">Berita</a></li>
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
        let currentPage = 1;
        let isLoading = false;

        // Load more articles
        document.getElementById('load-more-btn').addEventListener('click', function() {
            if (isLoading) return;
            
            isLoading = true;
            const btn = this;
            const btnText = document.getElementById('load-more-text');
            
            // Update button state
            btnText.textContent = 'Memuat...';
            btn.disabled = true;
            
            // Make AJAX request
            fetch(`{{ route('api.articles') }}?page=${currentPage + 1}&limit=9`)
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.data.length > 0) {
                        const grid = document.getElementById('articles-grid');
                        
                        data.data.forEach((article, index) => {
                            const articleHtml = `
                                <article class="article-card group cursor-pointer bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-500 hover:-translate-y-2">
                                    <div class="relative overflow-hidden h-64">
                                        <img src="${article.image_url}" 
                                             alt="${article.post_title}" 
                                             class="w-full h-full object-cover article-image"
                                             onerror="this.src='/uploads/2024/04/${((currentPage * 9 + index) % 10) + 1}.jpeg'">
                                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                                        <div class="absolute top-4 left-4">
                                            <span class="inline-flex items-center px-3 py-1 bg-white/90 text-black text-sm font-medium rounded-full">
                                                ${article.formatted_date}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="p-6">
                                        <h3 class="font-playfair text-xl font-bold mb-3 group-hover:text-gray-600 transition-colors line-clamp-2">
                                            ${article.post_title}
                                        </h3>
                                        <p class="text-gray-600 text-sm leading-relaxed mb-4 line-clamp-3">
                                            ${article.post_excerpt}
                                        </p>
                                        <a href="/artikel/${article.post_name || article.ID}" class="inline-flex items-center text-black font-medium hover:text-gray-600 group-hover:translate-x-1 transition-all">
                                            Baca Selengkapnya
                                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                            </svg>
                                        </a>
                                    </div>
                                </article>
                            `;
                            grid.insertAdjacentHTML('beforeend', articleHtml);
                        });
                        
                        currentPage++;
                        
                        // Hide button if no more articles
                        if (!data.has_more) {
                            btn.style.display = 'none';
                        }
                    } else {
                        btn.style.display = 'none';
                    }
                })
                .catch(error => {
                    console.error('Error loading articles:', error);
                })
                .finally(() => {
                    isLoading = false;
                    btnText.textContent = 'Muat Lebih Banyak';
                    btn.disabled = false;
                });
        });

        // Mobile menu toggle
        function toggleMobileMenu() {
            const mobileMenu = document.getElementById('mobile-menu');
            if (mobileMenu) {
                mobileMenu.classList.toggle('hidden');
            }
        }
    </script>

</body>
</html>