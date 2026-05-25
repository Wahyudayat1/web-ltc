<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ltcindonesia</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="/uploads/logo-ltc/ltc-logo.png">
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
        
        /* Smooth transitions */
        * { transition: all 0.3s ease; }
        
        /* Hero background - clean */
        .hero-bg {
            background: #ffffff;
            position: relative;
        }
        
        .hero-bg::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            @if(isset($galleryImages) && count($galleryImages) > 0)
                background: url('{{ $galleryImages[0]['path'] }}') center/cover no-repeat;
            @else
                background: url('/uploads/2024/04/1.jpeg') center/cover no-repeat;
            @endif
            z-index: -1;
            opacity: 0.3;
        }
        
        /* Image hover effects */
        .article-image {
            transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .article-card:hover .article-image {
            transform: scale(1.08);
        }
        
        /* Text reveal animations */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes fadeInLeft {
            from { opacity: 0; transform: translateX(-40px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        @keyframes fadeInRight {
            from { opacity: 0; transform: translateX(40px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        .animate-fade-in-up { animation: fadeInUp 0.8s ease-out forwards; }
        .animate-fade-in-left { animation: fadeInLeft 0.8s ease-out forwards; }
        .animate-fade-in-right { animation: fadeInRight 0.8s ease-out forwards; }
        
        /* Animation delays */
        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
        .delay-300 { animation-delay: 0.3s; }
        .delay-400 { animation-delay: 0.4s; }
        .delay-500 { animation-delay: 0.5s; }
        .delay-600 { animation-delay: 0.6s; }
        .delay-700 { animation-delay: 0.7s; }
        .delay-800 { animation-delay: 0.8s; }
        
        /* Glass morphism effect */
        .glass {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        /* Gradient text - black text */
        .gradient-text {
            color: #000000;
        }
        
        /* Custom button styles - black */
        .btn-primary {
            background: #000000;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 35px rgba(255,140,0,0.4);
        }
        
        /* Section backgrounds - clean white */
        .section-bg-1 {
            background: #ffffff;
        }
        
        .section-bg-2 {
            background: #f9fafb;
        }
        
        /* JAFF-inspired color scheme - minimalist and professional */
        .gradient-1 {
            background: #000000;
        }
        
        .gradient-2 {
            background: #1a1a1a;
        }
        
        .gradient-3 {
            background: #f5f5f5;
        }
        
        .gradient-4 {
            background: #e5e5e5;
        }
        
        .gradient-5 {
            background: #000000;
        }
        
        .gradient-6 {
            background: #ffffff;
        }
        
        .gradient-7 {
            background: #f9f9f9;
        }
        
        .gradient-8 {
            background: #eeeeee;
        }
        
        /* Border gradients - simple and clean */
        .border-gradient-1 {
            border: 1px solid #e5e5e5;
        }
        
        .border-gradient-2 {
            border: 1px solid #d1d1d1;
        }
        
        /* Hover effects - subtle */
        .hover-gradient-1:hover {
            background: #f5f5f5;
        }
        
        .hover-gradient-2:hover {
            background: #e5e5e5;
        }
        
        /* Main accent - black for emphasis */
        .orange-gradient {
            background: #000000;
        }
        
        .orange-gradient-subtle {
            background: rgba(0,0,0,0.03);
        }
        
        /* Parallax effect */
        .parallax {
            background-attachment: fixed;
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
        }
    </style>
</head>
<body class="bg-white text-black font-inter antialiased overflow-x-hidden">

    <!-- Navigation -->
    <nav class="fixed top-0 left-0 right-0 z-50 bg-white border-b border-gray-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <a href="{{ route('home') }}" class="flex items-center space-x-3">
                    <img src="/uploads/logo-ltc/ltc-logo.png" alt="LTC Indonesia Logo" class="h-10 w-10 sm:h-12 sm:w-12 object-contain">
                    <span class="font-playfair text-2xl sm:text-3xl font-bold tracking-tight text-black">LTC Indonesia</span>
                </a>
                <div class="hidden md:flex items-center space-x-8 text-sm font-medium text-gray-900">
                    <a href="#home" class="hover:text-gray-600 transition-colors">{{ __('messages.nav.home') }}</a>
                    <a href="#about" class="hover:text-gray-600 transition-colors">{{ __('messages.nav.about') }}</a>
                    <a href="#programs" class="hover:text-gray-600 transition-colors">{{ __('messages.nav.programs') }}</a>
                    <a href="#news" class="hover:text-gray-600 transition-colors">{{ __('messages.nav.news') }}</a>
                    <a href="#gallery" class="hover:text-gray-600 transition-colors">{{ __('messages.nav.gallery') }}</a>
                    <a href="#contact" class="hover:text-gray-600 transition-colors">{{ __('messages.nav.contact') }}</a>
                    
                    <!-- Language Switcher -->
                    <div class="relative group">
                        <button class="flex items-center space-x-2 hover:text-gray-600 transition-colors">
                            @if(app()->getLocale() == 'id')
                                <span>ID</span>
                            @else
                                <span>EN</span>
                            @endif
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div class="absolute top-full right-0 mt-2 bg-white rounded-lg shadow-lg py-2 min-w-[80px] opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 border border-gray-200">
                            <a href="{{ route('language.switch', 'id') }}" class="flex items-center justify-center px-4 py-2 text-gray-700 hover:bg-gray-100 transition-colors">
                                <span>ID</span>
                            </a>
                            <a href="{{ route('language.switch', 'en') }}" class="flex items-center justify-center px-4 py-2 text-gray-700 hover:bg-gray-100 transition-colors">
                                <span>EN</span>
                            </a>
                        </div>
                    </div>
                    
                    <div class="border-l border-gray-300 pl-8">
                        <a href="{{ route('admin.login') }}" class="inline-flex items-center px-4 py-2 bg-black text-white text-sm font-medium hover:bg-gray-800 transition-all duration-300 rounded-full">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </a>
                    </div>
                    

                </div>
                <button class="md:hidden text-black" onclick="toggleMobileMenu()">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
            
            <!-- Mobile Menu -->
            <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-200">
                <div class="px-6 py-4 space-y-4">
                    <a href="#home" class="block text-sm font-medium text-gray-900 hover:text-gray-600 py-2 transition-colors" onclick="closeMobileMenu()">{{ __('messages.nav.home') }}</a>
                    <a href="#about" class="block text-sm font-medium text-gray-900 hover:text-gray-600 py-2 transition-colors" onclick="closeMobileMenu()">{{ __('messages.nav.about') }}</a>
                    <a href="#programs" class="block text-sm font-medium text-gray-900 hover:text-gray-600 py-2 transition-colors" onclick="closeMobileMenu()">{{ __('messages.nav.programs') }}</a>
                    <a href="#news" class="block text-sm font-medium text-gray-900 hover:text-gray-600 py-2 transition-colors" onclick="closeMobileMenu()">{{ __('messages.nav.news') }}</a>
                    <a href="#gallery" class="block text-sm font-medium text-gray-900 hover:text-gray-600 py-2 transition-colors" onclick="closeMobileMenu()">{{ __('messages.nav.gallery') }}</a>
                    <a href="#contact" class="block text-sm font-medium text-gray-900 hover:text-gray-600 py-2 transition-colors" onclick="closeMobileMenu()">{{ __('messages.nav.contact') }}</a>
                    
                    <!-- Mobile Language Switcher -->
                    <div class="border-t border-white/30 pt-4 mt-4">
                        <div class="flex space-x-2 mb-4">
                            <a href="{{ route('language.switch', 'id') }}" class="flex items-center justify-center px-3 py-2 {{ app()->getLocale() == 'id' ? 'bg-white text-black' : 'bg-white/20 text-white' }} rounded-lg transition-colors flex-1">
                                <span class="text-sm">ID</span>
                            </a>
                            <a href="{{ route('language.switch', 'en') }}" class="flex items-center justify-center px-3 py-2 {{ app()->getLocale() == 'en' ? 'bg-white text-black' : 'bg-white/20 text-white' }} rounded-lg transition-colors flex-1">
                                <span class="text-sm">EN</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="min-h-screen flex items-center justify-center hero-bg bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-gray-900">
            <h1 class="font-playfair text-4xl sm:text-5xl md:text-6xl lg:text-7xl xl:text-8xl font-bold leading-none mb-6 sm:mb-8 animate-fade-in-up opacity-0">
                {{ __('messages.hero.title') }}<br/>
                <span class="italic text-gray-700">{{ __('messages.hero.subtitle') }}</span>
            </h1>
            <p class="text-lg sm:text-xl md:text-2xl text-gray-600 max-w-3xl mx-auto mb-8 sm:mb-12 animate-fade-in-up opacity-0 delay-200 leading-relaxed px-4">
                {{ __('messages.hero.description') }}
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center animate-fade-in-up opacity-0 delay-400 px-4">
                <a href="#programs" class="btn-primary px-6 sm:px-8 py-3 sm:py-4 text-white text-base sm:text-lg font-medium rounded-full inline-flex items-center justify-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                    {{ __('messages.hero.explore_programs') }}
                </a>
                <a href="#about" class="px-6 sm:px-8 py-3 sm:py-4 text-gray-900 text-base sm:text-lg font-medium border-2 border-gray-900 hover:bg-gray-900 hover:text-white transition-all duration-300 rounded-full inline-flex items-center justify-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ __('messages.hero.about_us') }}
                </a>
            </div>
        </div>
        
        <!-- Scroll indicator -->
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
            <svg class="w-6 h-6 text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
            </svg>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-16 sm:py-20 lg:py-24 px-4 sm:px-6 lg:px-8 section-bg-1">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-12">
                <h2 class="font-playfair text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold mb-8">
                    {{ __('messages.about.title') }}
                </h2>
                <p class="text-base sm:text-lg text-gray-700 max-w-4xl mx-auto leading-relaxed">
                    {{ __('messages.about.intro') }}
                </p>
            </div>

            <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 mt-16">
                <!-- Vision -->
                <div class="bg-white rounded-lg shadow-lg p-8 border border-gray-200">
                    <h3 class="font-playfair text-2xl sm:text-3xl font-bold mb-6 text-gray-900">
                        {{ __('messages.about.vision_title') }}
                    </h3>
                    <p class="text-base sm:text-lg text-gray-700 leading-relaxed">
                        {{ __('messages.about.vision_text') }}
                    </p>
                </div>

                <!-- Mission -->
                <div class="bg-white rounded-lg shadow-lg p-8 border border-gray-200">
                    <h3 class="font-playfair text-2xl sm:text-3xl font-bold mb-6 text-gray-900">
                        {{ __('messages.about.mission_title') }}
                    </h3>
                    <ul class="space-y-4">
                        <li class="flex items-start">
                            <svg class="w-6 h-6 text-black mr-3 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span class="text-base sm:text-lg text-gray-700">{{ __('messages.about.mission_1') }}</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="w-6 h-6 text-black mr-3 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span class="text-base sm:text-lg text-gray-700">{{ __('messages.about.mission_2') }}</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="w-6 h-6 text-black mr-3 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span class="text-base sm:text-lg text-gray-700">{{ __('messages.about.mission_3') }}</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="w-6 h-6 text-black mr-3 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span class="text-base sm:text-lg text-gray-700">{{ __('messages.about.mission_4') }}</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="w-6 h-6 text-black mr-3 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span class="text-base sm:text-lg text-gray-700">{{ __('messages.about.mission_5') }}</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Metodologi Penciptaan -->
            <div class="mt-16 bg-white rounded-lg shadow-lg p-8 border border-gray-200">
                <h3 class="font-playfair text-2xl sm:text-3xl font-bold mb-6 text-gray-900">
                    {{ __('messages.about.methodology_title') }}
                </h3>
                <p class="text-base sm:text-lg text-gray-700 leading-relaxed text-justify mb-6">
                    Metodologi penciptaan di Dapur Lab Teater Ciputat dibangun sebagai sebuah roadmap artistik yang menempatkan proses teater bukan sekadar latihan teknis pertunjukan, melainkan sebagai perjalanan intelektual, sosial, dan estetik menuju kemandirian kreatif dalam semangat kolegial. Setiap tahapan kelas dirancang sebagai fase evolusi seorang aktor untuk membangun kesadaran atas tubuh, ingatan, pengetahuan, dan posisi sosialnya di tengah masyarakat...
                </p>
                <a href="{{ route('methodology') }}" class="inline-flex items-center text-black font-medium hover:text-gray-600 transition-colors">
                    Baca Selengkapnya
                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </p>
        </div>
    </section>

    <!-- Programs Section -->
    <section id="programs" class="py-16 sm:py-20 lg:py-24 px-4 sm:px-6 lg:px-8 section-bg-2">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-12 sm:mb-16">
                <h2 class="font-playfair text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold mb-6 gradient-text">
                    {{ __('messages.programs.title') }}
                </h2>
                <p class="text-lg sm:text-xl text-gray-700 max-w-3xl mx-auto px-4">
                    {{ __('messages.programs.description') }}
                </p>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-2 gap-6 sm:gap-8">
                @forelse($programs as $program)
                <div class="group border border-gray-200 rounded-lg shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 bg-white">
                    <div class="relative overflow-hidden">
                        @if($program->image)
                            <img src="{{ $program->image }}" alt="{{ app()->getLocale() == 'en' && $program->title_en ? $program->title_en : $program->title }}" class="w-full h-48 sm:h-64 object-cover group-hover:scale-110 transition-transform duration-500">
                        @elseif(isset($galleryImages) && count($galleryImages) > $loop->index)
                            <img src="{{ $galleryImages[$loop->index]['path'] }}" alt="{{ app()->getLocale() == 'en' && $program->title_en ? $program->title_en : $program->title }}" class="w-full h-48 sm:h-64 object-cover group-hover:scale-110 transition-transform duration-500">
                        @else
                            <img src="/uploads/2024/04/{{ $loop->index + 1 }}.jpeg" alt="{{ app()->getLocale() == 'en' && $program->title_en ? $program->title_en : $program->title }}" class="w-full h-48 sm:h-64 object-cover group-hover:scale-110 transition-transform duration-500">
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                        <div class="absolute bottom-4 left-4 text-white">
                            <h3 class="text-lg sm:text-xl font-bold">{{ app()->getLocale() == 'en' && $program->title_en ? $program->title_en : $program->title }}</h3>
                        </div>
                    </div>
                    <div class="p-4 sm:p-6">
                        <p class="text-sm sm:text-base text-gray-700 mb-4">{{ app()->getLocale() == 'en' && $program->description_en ? $program->description_en : $program->description }}</p>
                        <a href="{{ route('program.detail', $program->id) }}" class="inline-flex items-center text-black font-medium hover:text-gray-600 text-sm sm:text-base">
                            {{ __('messages.programs.learn_more') }}
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </div>
                @empty
                <div class="col-span-2 text-center py-12">
                    <p class="text-gray-500">{{ __('messages.programs.no_programs') }}</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Kolom Section -->
    <section id="news" class="py-24 px-6 lg:px-8 section-bg-1">
        <div class="max-w-7xl mx-auto">
            <!-- Section Header -->
            <div class="text-center mb-16">
                <h2 class="font-playfair text-4xl md:text-5xl lg:text-6xl font-bold mb-6 text-gray-900">
                    {{ __('messages.news.title') }}
                </h2>
                <p class="text-lg md:text-xl text-gray-700 max-w-3xl mx-auto">
                    {{ __('messages.news.description') }}
                </p>
            </div>

            <!-- Kolom Grid - 2 Articles -->
            <div class="grid md:grid-cols-2 gap-8">
                @forelse($columns as $column)
                <article class="article-card group cursor-pointer border border-gray-200 rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 bg-white">
                    <div class="relative overflow-hidden h-64">
                        @if($column->slug === 'crossing-text-2-warisan-bunga-hitam')
                            <img src="{{ asset('uploads/kolom/warisan bunga hitam.jpeg') }}" 
                                 alt="{{ $column->title }}" 
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        @elseif($column->image)
                            <img src="{{ $column->image }}" 
                                 alt="{{ $column->title }}" 
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        @elseif(isset($galleryImages) && count($galleryImages) > $loop->index)
                            <img src="{{ $galleryImages[$loop->index]['path'] }}" 
                                 alt="{{ $column->title }}" 
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        @else
                            <img src="/uploads/2024/{{ $loop->index + 1 }}.jpeg" 
                                 alt="{{ $column->title }}" 
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                        <div class="absolute bottom-4 left-4 right-4">
                            <h3 class="font-playfair text-2xl font-bold text-white group-hover:text-gray-200 transition-colors">
                                {{ $column->title }}
                            </h3>
                        </div>
                    </div>
                    <div class="p-6">
                        <p class="text-gray-700 text-base leading-relaxed mb-4">
                            {{ $column->excerpt }}
                        </p>
                        <a href="{{ route('column.detail', $column->slug) }}" class="inline-flex items-center text-black font-medium hover:text-gray-600 group-hover:translate-x-1 transition-all">
                            {{ __('messages.news.read_more') }}
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </article>
                @empty
                <div class="col-span-2 text-center py-12">
                    <p class="text-gray-500">{{ __('messages.news.no_columns') }}</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section id="gallery" class="py-16 sm:py-20 lg:py-24 px-4 sm:px-6 lg:px-8 section-bg-1">
        <div class="max-w-7xl mx-auto">
                <div class="text-center mb-12 sm:mb-16">
                    <h2 class="font-playfair text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold mb-6 gradient-text">
                        {{ __('messages.gallery.title') }}
                    </h2>
                    <p class="text-lg sm:text-xl text-gray-700 max-w-3xl mx-auto px-4">
                        {{ __('messages.gallery.description') }}
                    </p>
                </div>

            <!-- Gallery Grid -->
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-2 sm:gap-4" id="gallery-grid">
                @if(isset($galleryImages) && count($galleryImages) > 0)
                    @foreach($galleryImages as $index => $image)
                        <div class="gallery-item group relative overflow-hidden rounded-lg border-2 border-transparent gradient-{{ ($index % 8) + 1 }} {{ ($index === 0 || $index === 7 || $index === 14) ? 'sm:col-span-2 sm:row-span-2' : '' }} aspect-square cursor-pointer {{ $index >= 30 ? 'hidden' : '' }}" data-index="{{ $index }}">
                            <div class="bg-black/20 m-0.5 rounded-md overflow-hidden h-full">
                                <img src="{{ $image['path'] }}" 
                                     alt="Galeri {{ $index + 1 }}" 
                                     class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                                     loading="{{ $index < 12 ? 'eager' : 'lazy' }}">
                                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/60 transition-all duration-300 flex items-center justify-center">
                                    <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                        <svg class="w-6 sm:w-8 h-6 sm:h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/>
                                        </svg>
                                    </div>
                                </div>
                            <!-- Image info overlay -->
                            <div class="absolute bottom-2 left-2 right-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <div class="bg-black/80 text-white text-xs px-2 py-1 rounded backdrop-blur-sm border border-yellow-500/30">
                                    <div class="font-medium truncate">{{ $image['name'] }}</div>
                                    <div class="text-yellow-300">{{ $image['year'] }}/{{ $image['month'] }}</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <!-- Fallback jika tidak ada gambar dari MediaHelper -->
                    @php
                        $fallbackImages = [
                            '/uploads/2024/04/1.jpeg',
                            '/uploads/2024/04/2.jpeg',
                            '/uploads/2024/04/3.jpeg',
                            '/uploads/2024/04/4.jpeg',
                            '/uploads/2024/04/5.jpeg',
                            '/uploads/2024/04/6.jpeg',
                            '/uploads/2024/04/7.jpeg',
                            '/uploads/2024/04/8.jpeg',
                            '/uploads/2024/04/9.jpeg',
                            '/uploads/2024/04/10.jpeg',
                            '/uploads/2024/05/1com.jpg',
                            '/uploads/2024/05/1.-Berita-Un-Loading.png'
                        ];
                    @endphp
                    @foreach(array_slice($fallbackImages, 0, 20) as $index => $image)
                        <div class="group relative overflow-hidden rounded-lg {{ ($index === 0 || $index === 7 || $index === 14) ? 'sm:col-span-2 sm:row-span-2' : '' }} aspect-square cursor-pointer">
                            <img src="{{ $image }}" alt="Galeri {{ $index + 1 }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/60 transition-all duration-300 flex items-center justify-center">
                                <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                    <svg class="w-6 sm:w-8 h-6 sm:h-8 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>

            <!-- Load More Button (jika ada lebih dari 30 gambar) -->
            @if(isset($galleryImages) && count($galleryImages) > 30)
                <div class="text-center mt-8">
                    <button id="load-more-gallery" 
                            class="inline-flex items-center px-6 sm:px-8 py-3 sm:py-4 gradient-2 text-white text-base sm:text-lg font-medium hover:shadow-lg transition-all rounded-full"
                            data-current="30"
                            data-total="{{ count($galleryImages) }}">>
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        <span>{{ __('messages.gallery.load_more') }} (<span id="remaining-count">{{ count($galleryImages) - 30 }}</span> {{ __('messages.gallery.photos_remaining') }})</span>
                    </button>
                </div>
            @endif

            <!-- View All Gallery Button -->
            <div class="text-center mt-8 sm:mt-12">
                <a href="{{ route('gallery') }}" class="btn-primary px-8 py-4 text-white text-lg font-medium rounded-full inline-flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    {{ __('messages.gallery.view_all') }}
                </a>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-20 lg:py-28 px-6 lg:px-8 bg-neutral-50 relative overflow-hidden">
        <!-- Ambient subtle background decorations -->
        <div class="absolute top-0 right-0 w-[40rem] h-[40rem] bg-neutral-100/70 rounded-full blur-3xl -z-10 opacity-70 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-[40rem] h-[40rem] bg-neutral-100/70 rounded-full blur-3xl -z-10 opacity-70 pointer-events-none"></div>
        
        <div class="max-w-7xl mx-auto">
            <!-- Header -->
            <div class="text-center mb-16 sm:mb-20">
                <span class="text-xs font-bold uppercase tracking-widest text-neutral-400 block mb-3">GET IN TOUCH</span>
                <h2 class="font-playfair text-4xl sm:text-5xl md:text-6xl font-bold mb-6 text-black tracking-tight">
                    {{ __('messages.contact.title') }}
                </h2>
                <div class="w-16 h-1 bg-black mx-auto mb-6"></div>
                <p class="text-lg text-neutral-600 max-w-2xl mx-auto px-4 leading-relaxed font-light">
                    {{ __('messages.contact.description') }}
                </p>
            </div>

            <div class="grid lg:grid-cols-12 gap-12 lg:gap-16 items-start">
                <!-- Contact Info Cards (Left - 5 cols) -->
                <div class="lg:col-span-5 space-y-6">
                    <!-- Address Card -->
                    <div class="group bg-white border border-neutral-100 rounded-3xl p-6 flex items-start space-x-5 hover:shadow-[0_15px_30px_rgba(0,0,0,0.02)] hover:border-black transition-all duration-300 hover:-translate-y-1">
                        <div class="flex-shrink-0 w-14 h-14 bg-neutral-50 rounded-2xl flex items-center justify-center border border-neutral-100 group-hover:border-black group-hover:bg-black group-hover:text-white transition-all duration-300 text-black">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold mb-1 text-gray-900">{{ __('messages.contact.address') }}</h3>
                            <p class="text-neutral-500 font-light leading-relaxed text-sm sm:text-base">{!! __('messages.contact.address_text') !!}</p>
                        </div>
                    </div>

                    <!-- Phone Card -->
                    <div class="group bg-white border border-neutral-100 rounded-3xl p-6 flex items-start space-x-5 hover:shadow-[0_15px_30px_rgba(0,0,0,0.02)] hover:border-black transition-all duration-300 hover:-translate-y-1">
                        <div class="flex-shrink-0 w-14 h-14 bg-neutral-50 rounded-2xl flex items-center justify-center border border-neutral-100 group-hover:border-black group-hover:bg-black group-hover:text-white transition-all duration-300 text-black">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold mb-1 text-gray-900">{{ __('messages.contact.phone') }}</h3>
                            <p class="text-neutral-500 font-light leading-relaxed text-sm sm:text-base">+62 859-6900-1230</p>
                        </div>
                    </div>

                    <!-- Email Card -->
                    <div class="group bg-white border border-neutral-100 rounded-3xl p-6 flex items-start space-x-5 hover:shadow-[0_15px_30px_rgba(0,0,0,0.02)] hover:border-black transition-all duration-300 hover:-translate-y-1">
                        <div class="flex-shrink-0 w-14 h-14 bg-neutral-50 rounded-2xl flex items-center justify-center border border-neutral-100 group-hover:border-black group-hover:bg-black group-hover:text-white transition-all duration-300 text-black">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold mb-1 text-gray-900">{{ __('messages.contact.email') }}</h3>
                            <p class="text-neutral-500 font-light leading-relaxed text-sm sm:text-base">labteaterciputat@ltcindonesia.org</p>
                        </div>
                    </div>

                    <!-- Operating Hours Card -->
                    <div class="group bg-white border border-neutral-100 rounded-3xl p-6 flex items-start space-x-5 hover:shadow-[0_15px_30px_rgba(0,0,0,0.02)] hover:border-black transition-all duration-300 hover:-translate-y-1">
                        <div class="flex-shrink-0 w-14 h-14 bg-neutral-50 rounded-2xl flex items-center justify-center border border-neutral-100 group-hover:border-black group-hover:bg-black group-hover:text-white transition-all duration-300 text-black">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold mb-1 text-gray-900">{{ __('messages.contact.operating_hours') }}</h3>
                            <p class="text-neutral-500 font-light leading-relaxed text-sm sm:text-base">{!! __('messages.contact.operating_hours_text') !!}</p>
                        </div>
                    </div>
                </div>

                <!-- Contact Form Card (Right - 7 cols) -->
                <div class="lg:col-span-7 bg-white border border-neutral-100 rounded-[2.5rem] shadow-xl p-8 lg:p-12 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-neutral-50 rounded-full blur-2xl pointer-events-none"></div>
                    
                    <h3 class="text-2xl font-bold mb-2 text-gray-900">{{ __('messages.contact.send_message') }}</h3>
                    <p class="text-neutral-400 font-light text-sm mb-8">Pesan Anda akan langsung terbuka di aplikasi email untuk dikirim ke labteaterciputat@ltcindonesia.org.</p>
                    
                    <form id="contact-form" class="space-y-6">
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-neutral-400 mb-2">{{ __('messages.contact.full_name') }}</label>
                                <input type="text" id="contact-name" required class="w-full px-5 py-4 bg-neutral-50 border border-neutral-100 rounded-2xl focus:outline-none focus:border-black focus:ring-4 focus:ring-black/5 focus:bg-white text-gray-900 placeholder-neutral-400 transition-all duration-300 text-sm sm:text-base" placeholder="{{ __('messages.contact.full_name_placeholder') }}">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-neutral-400 mb-2">{{ __('messages.contact.email') }}</label>
                                <input type="email" id="contact-email" required class="w-full px-5 py-4 bg-neutral-50 border border-neutral-100 rounded-2xl focus:outline-none focus:border-black focus:ring-4 focus:ring-black/5 focus:bg-white text-gray-900 placeholder-neutral-400 transition-all duration-300 text-sm sm:text-base" placeholder="{{ __('messages.contact.email_placeholder') }}">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-neutral-400 mb-2">{{ __('messages.contact.message') }}</label>
                            <textarea id="contact-message" rows="5" required class="w-full px-5 py-4 bg-neutral-50 border border-neutral-100 rounded-2xl focus:outline-none focus:border-black focus:ring-4 focus:ring-black/5 focus:bg-white text-gray-900 placeholder-neutral-400 transition-all duration-300 resize-none text-sm sm:text-base" placeholder="{{ __('messages.contact.message_placeholder') }}"></textarea>
                        </div>
                        <button type="submit" class="group relative w-full overflow-hidden bg-black text-white py-4 rounded-2xl font-semibold text-lg hover:shadow-[0_8px_30px_rgb(0,0,0,0.12)] transition-all duration-300">
                            <span class="relative z-10 flex items-center justify-center gap-2">
                                {{ __('messages.contact.send') }}
                                <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </span>
                            <div class="absolute inset-0 bg-neutral-800 translate-y-full group-hover:translate-y-0 transition-transform duration-300 ease-out"></div>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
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
                    <div class="flex space-x-4">
                        <!-- Instagram -->
                        <a href="https://instagram.com/labteaterciputat" target="_blank" rel="noopener noreferrer" class="w-12 h-12 bg-white/10 hover:bg-white/20 rounded-lg flex items-center justify-center transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                            </svg>
                        </a>
                        <!-- Facebook -->
                        <a href="https://facebook.com/lab.ciputat" target="_blank" rel="noopener noreferrer" class="w-12 h-12 bg-white/10 hover:bg-white/20 rounded-lg flex items-center justify-center transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                            </svg>
                        </a>
                        <!-- Youtube -->
                        <a href="https://youtube.com/@labteaterciputat" target="_blank" rel="noopener noreferrer" class="w-12 h-12 bg-white/10 hover:bg-white/20 rounded-lg flex items-center justify-center transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                            </svg>
                        </a>
                        <!-- Twitter/X -->
                        <a href="https://x.com/labteaterc?s=21" target="_blank" rel="noopener noreferrer" class="w-12 h-12 bg-white/10 hover:bg-white/20 rounded-lg flex items-center justify-center transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                            </svg>
                        </a>
                    </div>
                </div>
                
                <div>
                    <h4 class="font-semibold text-lg mb-6">{{ __('messages.footer.navigation') }}</h4>
                    <ul class="space-y-3 text-gray-400">
                        <li><a href="#home" class="hover:text-white transition-colors">{{ __('messages.nav.home') }}</a></li>
                        <li><a href="#about" class="hover:text-white transition-colors">{{ __('messages.nav.about') }}</a></li>
                        <li><a href="#programs" class="hover:text-white transition-colors">{{ __('messages.nav.programs') }}</a></li>
                        <li><a href="#news" class="hover:text-white transition-colors">{{ __('messages.nav.news') }}</a></li>
                        <li><a href="{{ route('gallery') }}" class="hover:text-white transition-colors">{{ __('messages.nav.gallery') }}</a></li>
                        <li><a href="{{ route('documents') }}" class="hover:text-white transition-colors">Dokumen</a></li>
                        <li><a href="#contact" class="hover:text-white transition-colors">{{ __('messages.nav.contact') }}</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-800 pt-8">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <p class="text-gray-400 text-sm mb-4 md:mb-0">
                        &copy; {{ date('Y') }} LTC Indonesia. {{ __('messages.footer.all_rights_reserved') }}
                    </p>
                    <div class="flex space-x-6 text-sm text-gray-400">
                        <a href="#" class="hover:text-white transition-colors">{{ __('messages.footer.privacy_policy') }}</a>
                        <a href="#" class="hover:text-white transition-colors">{{ __('messages.footer.terms_of_service') }}</a>
                        <a href="#" class="hover:text-white transition-colors">{{ __('messages.footer.sitemap') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>



    <script>
        // Mobile menu toggle
        function toggleMobileMenu() {
            const mobileMenu = document.getElementById('mobile-menu');
            mobileMenu.classList.toggle('hidden');
        }

        function closeMobileMenu() {
            const mobileMenu = document.getElementById('mobile-menu');
            mobileMenu.classList.add('hidden');
        }

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const mobileMenu = document.getElementById('mobile-menu');
            const menuButton = event.target.closest('button');
            const nav = event.target.closest('nav');
            
            if (!nav && !mobileMenu.classList.contains('hidden')) {
                mobileMenu.classList.add('hidden');
            }
        });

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
                    // Close mobile menu if open
                    closeMobileMenu();
                }
            });
        });

        // Navbar stays white on scroll - no color change needed
        // Navbar already has solid white background with shadow

        // Intersection Observer for animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe all animated elements
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.animate-fade-in-up, .animate-fade-in-left, .animate-fade-in-right').forEach(el => {
                observer.observe(el);
            });
        });

        // Gallery lightbox (simple implementation)
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('#gallery img').forEach(img => {
                img.addEventListener('click', function() {
                    const lightbox = document.createElement('div');
                    lightbox.className = 'fixed inset-0 bg-black/90 flex items-center justify-center z-50 p-4';
                    lightbox.innerHTML = `
                        <div class="relative max-w-4xl max-h-full">
                            <img src="${this.src}" alt="${this.alt}" class="max-w-full max-h-full object-contain">
                            <button class="absolute top-4 right-4 text-white hover:text-gray-300 text-3xl w-10 h-10 flex items-center justify-center bg-black/50 rounded-full">&times;</button>
                        </div>
                    `;
                    
                    document.body.appendChild(lightbox);
                    document.body.style.overflow = 'hidden';
                    
                    // Close lightbox
                    lightbox.addEventListener('click', function(e) {
                        if (e.target === lightbox || e.target.tagName === 'BUTTON') {
                            document.body.removeChild(lightbox);
                            document.body.style.overflow = 'auto';
                        }
                    });
                });
            });
        });

        // Touch gestures for mobile
        let touchStartX = 0;
        let touchEndX = 0;

        document.addEventListener('touchstart', function(e) {
            touchStartX = e.changedTouches[0].screenX;
        });

        document.addEventListener('touchend', function(e) {
            touchEndX = e.changedTouches[0].screenX;
            handleGesture();
        });

        function handleGesture() {
            const mobileMenu = document.getElementById('mobile-menu');
            if (touchEndX < touchStartX - 50) {
                // Swipe left - close menu
                mobileMenu.classList.add('hidden');
            }
        }

        // Optimize images loading
        document.addEventListener('DOMContentLoaded', function() {
            const images = document.querySelectorAll('img');
            images.forEach(img => {
                img.addEventListener('load', function() {
                    this.style.opacity = '1';
                });
                
                img.addEventListener('error', function() {
                    console.log('Image failed to load:', this.src);
                });
            });
        });

        // Responsive font sizing
        function adjustFontSizes() {
            const screenWidth = window.innerWidth;
            const heroTitle = document.querySelector('.hero-bg h1');
            
            if (heroTitle) {
                if (screenWidth < 640) {
                    heroTitle.classList.remove('text-6xl', 'md:text-8xl', 'lg:text-9xl');
                    heroTitle.classList.add('text-4xl');
                } else if (screenWidth < 768) {
                    heroTitle.classList.remove('text-4xl', 'lg:text-9xl');
                    heroTitle.classList.add('text-6xl', 'md:text-8xl');
                } else {
                    heroTitle.classList.remove('text-4xl');
                    heroTitle.classList.add('text-6xl', 'md:text-8xl', 'lg:text-9xl');
                }
            }
        }

        window.addEventListener('resize', adjustFontSizes);
        document.addEventListener('DOMContentLoaded', adjustFontSizes);

        // Load More Gallery functionality
        document.addEventListener('DOMContentLoaded', function() {
            const loadMoreBtn = document.getElementById('load-more-gallery');
            
            if (loadMoreBtn) {
                loadMoreBtn.addEventListener('click', function() {
                    const currentCount = parseInt(this.dataset.current);
                    const totalCount = parseInt(this.dataset.total);
                    const loadAmount = 20; // Load 20 more images at a time
                    
                    // Show next batch of images
                    const hiddenItems = document.querySelectorAll('.gallery-item.hidden');
                    let shown = 0;
                    
                    hiddenItems.forEach(item => {
                        if (shown < loadAmount) {
                            item.classList.remove('hidden');
                            shown++;
                        }
                    });
                    
                    // Update counter
                    const newCurrent = currentCount + shown;
                    this.dataset.current = newCurrent;
                    
                    const remaining = totalCount - newCurrent;
                    document.getElementById('remaining-count').textContent = remaining;
                    
                    // Hide button if all images are shown
                    if (remaining <= 0) {
                        this.style.display = 'none';
                    }
                    
                    // Smooth scroll to first newly shown image
                    if (hiddenItems.length > 0) {
                        const firstNewImage = document.querySelector(`.gallery-item[data-index="${currentCount}"]`);
                        if (firstNewImage) {
                            setTimeout(() => {
                                firstNewImage.scrollIntoView({ behavior: 'smooth', block: 'center' });
                            }, 100);
                        }
                    }
                });
            }
        });
        
        // Contact Form Submission
        document.addEventListener('DOMContentLoaded', function() {
            const contactForm = document.getElementById('contact-form');
            if (contactForm) {
                contactForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const name = document.getElementById('contact-name').value;
                    const email = document.getElementById('contact-email').value;
                    const message = document.getElementById('contact-message').value;
                    
                    const targetEmail = 'labteaterciputat@ltcindonesia.org';
                    const subject = `Pesan Baru dari ${name}`;
                    const body = `Nama Lengkap: ${name}\nEmail: ${email}\n\nPesan:\n${message}`;
                    
                    const mailtoUri = `mailto:${targetEmail}?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
                    window.location.href = mailtoUri;
                });
            }
        });
    </script>

</body>
</html>
