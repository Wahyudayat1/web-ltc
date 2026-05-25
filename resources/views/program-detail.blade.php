<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ app()->getLocale() == 'en' && $program->title_en ? $program->title_en : $program->title }} - LTC Indonesia</title>
    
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
        
        /* Content styling */
        .program-content {
            line-height: 1.8;
            text-align: justify;
        }
        
        .program-content p {
            margin-bottom: 1.5rem;
        }
    </style>
</head>
<body class="bg-white text-black font-inter antialiased">

    <!-- Navigation -->
    <nav class="fixed top-0 left-0 right-0 z-50 bg-white border-b border-gray-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <a href="{{ route('home') }}" class="flex items-center space-x-3">
                    <img src="/uploads/logo-ltc/ltc-logo.png" alt="LTC Indonesia Logo" class="h-10 w-10 sm:h-12 sm:w-12 object-contain">
                    <span class="font-playfair text-2xl sm:text-3xl font-bold tracking-tight text-black">LTC Indonesia</span>
                </a>
                <div class="hidden md:flex items-center space-x-8 text-sm font-medium text-gray-900">
                    <a href="{{ route('home') }}#home" class="hover:text-gray-600 transition-colors">{{ __('messages.nav.home') }}</a>
                    <a href="{{ route('home') }}#about" class="hover:text-gray-600 transition-colors">{{ __('messages.nav.about') }}</a>
                    <a href="{{ route('home') }}#programs" class="hover:text-gray-600 transition-colors">{{ __('messages.nav.programs') }}</a>
                    <a href="{{ route('home') }}#news" class="hover:text-gray-600 transition-colors">{{ __('messages.nav.news') }}</a>
                    <a href="{{ route('gallery') }}" class="hover:text-gray-600 transition-colors">{{ __('messages.nav.gallery') }}</a>
                    <a href="{{ route('home') }}#contact" class="hover:text-gray-600 transition-colors">{{ __('messages.nav.contact') }}</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="pt-32 pb-16 px-6 lg:px-8 bg-gray-50">
        <div class="max-w-4xl mx-auto">
            <!-- Breadcrumb -->
            <div class="mb-8">
                <a href="{{ route('home') }}" class="text-gray-600 hover:text-black transition-colors">{{ __('messages.nav.home') }}</a>
                <span class="mx-2 text-gray-400">/</span>
                <a href="{{ route('home') }}#programs" class="text-gray-600 hover:text-black transition-colors">{{ __('messages.nav.programs') }}</a>
                <span class="mx-2 text-gray-400">/</span>
                <span class="text-black">{{ app()->getLocale() == 'en' && $program->title_en ? $program->title_en : $program->title }}</span>
            </div>

            <!-- Title -->
            <h1 class="font-playfair text-4xl md:text-5xl lg:text-6xl font-bold mb-6 text-gray-900">
                {{ app()->getLocale() == 'en' && $program->title_en ? $program->title_en : $program->title }}
            </h1>

            <!-- Featured Image -->
            @if($program->image)
            <div class="mb-8 rounded-xl overflow-hidden shadow-lg">
                <img src="{{ $program->image }}" alt="{{ app()->getLocale() == 'en' && $program->title_en ? $program->title_en : $program->title }}" class="w-full h-96 object-cover">
            </div>
            @endif
        </div>
    </section>

    <!-- Content Section -->
    <section class="py-16 px-6 lg:px-8 bg-white">
        <div class="max-w-4xl mx-auto">
            <!-- Program Description -->
            <div class="mb-12">
                <p class="text-xl text-gray-700 leading-relaxed">
                    {{ app()->getLocale() == 'en' && $program->description_en ? $program->description_en : $program->description }}
                </p>
            </div>

            <!-- Detailed Content -->
            @if($program->detail_content || $program->detail_content_en)
            <div class="program-content text-lg text-gray-800">
                <p>{{ app()->getLocale() == 'en' && $program->detail_content_en ? $program->detail_content_en : $program->detail_content }}</p>
            </div>
            @endif

            <div class="mt-12 pt-8 border-t border-gray-200">
                <a href="{{ route('home') }}#programs" class="inline-flex items-center px-6 py-3 bg-black text-white font-medium hover:bg-gray-800 transition-colors rounded-full">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    {{ __('messages.programs.back_to_programs') }}
                </a>
            </div>
        </div>
    </section>

    <!-- Related Programs -->
    @if($relatedPrograms->count() > 0)
    <section class="py-16 px-6 lg:px-8 bg-gray-50">
        <div class="max-w-7xl mx-auto">
            <h2 class="font-playfair text-3xl md:text-4xl font-bold mb-12 text-center">Program Lainnya</h2>
            
            <div class="grid md:grid-cols-3 gap-8">
                @foreach($relatedPrograms as $related)
                <a href="{{ route('program.detail', $related->id) }}" class="group">
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300">
                        @if($related->image)
                        <div class="relative overflow-hidden h-48">
                            <img src="{{ $related->image }}" alt="{{ app()->getLocale() == 'en' && $related->title_en ? $related->title_en : $related->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                        </div>
                        @endif
                        <div class="p-6">
                            <h3 class="font-playfair text-xl font-bold mb-2 text-gray-900 group-hover:text-gray-600 transition-colors">
                                {{ app()->getLocale() == 'en' && $related->title_en ? $related->title_en : $related->title }}
                            </h3>
                            <p class="text-gray-600 text-sm line-clamp-3">
                                {{ app()->getLocale() == 'en' && $related->description_en ? $related->description_en : $related->description }}
                            </p>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Footer -->
    <footer class="bg-black text-white py-12 px-6 lg:px-8">
        <div class="max-w-7xl mx-auto text-center">
            <div class="flex items-center justify-center space-x-3 mb-4">
                <img src="/uploads/logo-ltc/ltc-logo.png" alt="LTC Indonesia Logo" class="h-10 w-10 object-contain">
                <h3 class="font-playfair text-3xl font-bold">LTC Indonesia</h3>
            </div>
            <p class="text-gray-400 mb-6">{{ __('messages.footer.description') }}</p>
            <p class="text-gray-500 text-sm">&copy; {{ date('Y') }} LTC Indonesia. {{ __('messages.footer.all_rights_reserved') }}</p>
        </div>
    </footer>

</body>
</html>
