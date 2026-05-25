<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Metodologi Penciptaan - LTC Indonesia</title>
    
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
        .methodology-content {
            line-height: 1.5;
            text-align: justify;
        }
        
        .methodology-content p {
            margin-bottom: 1.5rem;
        }
        
        .methodology-content h2 {
            line-height: 1.5;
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
    <section class="pt-32 pb-8 px-6 lg:px-8 bg-gray-50">
        <div class="max-w-5xl mx-auto">
            <!-- Breadcrumb -->
            <div class="mb-8">
                <a href="{{ route('home') }}" class="text-gray-600 hover:text-black transition-colors">{{ __('messages.nav.home') }}</a>
                <span class="mx-2 text-gray-400">/</span>
                <a href="{{ route('home') }}#about" class="text-gray-600 hover:text-black transition-colors">{{ __('messages.nav.about') }}</a>
                <span class="mx-2 text-gray-400">/</span>
                <span class="text-black">Metodologi Penciptaan</span>
            </div>

            <!-- Title -->
            <h1 class="font-playfair text-4xl md:text-5xl lg:text-6xl font-bold mb-6 text-gray-900">
                Metodologi Penciptaan
            </h1>
        </div>
    </section>

    <!-- Content Section -->
    <section class="py-8 px-6 lg:px-8 bg-white">
        <div class="max-w-5xl mx-auto">
            <div class="methodology-content text-lg text-gray-800">
                <p>
                    Metodologi penciptaan di Dapur Lab Teater Ciputat dibangun sebagai sebuah roadmap artistik yang menempatkan proses teater bukan sekadar latihan teknis pertunjukan, melainkan sebagai perjalanan intelektual, sosial, dan estetik menuju kemandirian kreatif dalam semangat kolegial. Dalam konteks kebudayaan kontemporer yang semakin didominasi oleh logika instan, reproduksi tren, dan industrialisasi kreativitas, Dapur LTC berupaya menghadirkan model pendidikan teater yang berbasis riset, eksperimentasi, refleksi kritis, dan kerja kolektif. Setiap tahapan kelas dirancang sebagai fase evolusi seorang aktor untuk membangun kesadaran atas tubuh, ingatan, pengetahuan, dan posisi sosialnya di tengah masyarakat.
                </p>

                <!-- Tahap 1 -->
                <div class="mt-12 mb-8">
                    <h2 class="font-playfair text-3xl font-bold text-gray-900 mb-6">
                        Tahap 1: Napak Tilas - Akar dan Identitas
                    </h2>
                    <p>
                        Tahap pertama, <strong>Napak Tilas: Akar dan Identitas</strong>, berangkat dari keyakinan bahwa teater yang kuat selalu memiliki hubungan organik dengan konteks sosial dan memori kolektif masyarakatnya. Dalam fase ini, aktor diposisikan sebagai etnografer budaya yang menelusuri mitos, legenda, sejarah lokal, dan narasi keseharian sebagai sumber penciptaan artistik. Proses tersebut bukan hanya melatih sensitivitas artistik, tetapi juga membangun kemampuan membaca realitas sosial secara lebih mendalam dan empatik.
                    </p>
                </div>

                <!-- Tahap 2 -->
                <div class="mb-8">
                    <h2 class="font-playfair text-3xl font-bold text-gray-900 mb-6">
                        Tahap 2: Bongkar Muat - Dekonstruksi Maestro
                    </h2>
                    <p>
                        Tahap kedua, <strong>Bongkar Muat: Dekonstruksi Maestro</strong>, mengajak aktor untuk berhadapan secara kritis dengan naskah-naskah kanonik dunia. Shakespeare, Beckett, maupun Arifin C. Noer tidak ditempatkan sebagai otoritas yang harus disembah secara tekstual, melainkan sebagai medan dialog yang dapat dipertanyakan, dibongkar, dan ditafsir ulang sesuai keresahan zaman. Pada titik ini, aktor dilatih menjadi subjek kreatif yang memiliki keberanian intelektual untuk melakukan reinterpretasi secara personal dan kontekstual.
                    </p>
                </div>

                <!-- Tahap 3 -->
                <div class="mb-8">
                    <h2 class="font-playfair text-3xl font-bold text-gray-900 mb-6">
                        Tahap 3: Silang Teks - Dialektika dan Intertekstualitas
                    </h2>
                    <p>
                        Selanjutnya, dalam tahap <strong>Silang Teks: Dialektika dan Intertekstualitas</strong>, aktor memasuki ruang eksplorasi yang lebih kompleks dengan mempertemukan berbagai teks, gagasan, dan perspektif yang berbeda untuk menghasilkan kemungkinan makna baru. Pendekatan ini menempatkan aktor sebagai kurator wacana yang tidak hanya menguasai teknik peran, tetapi juga memiliki kedalaman literasi dan kemampuan berpikir dialektis. Dari benturan ide tersebut lahir karya-karya yang berlapis, reflektif, dan memiliki daya baca sosial yang lebih luas.
                    </p>
                </div>

                <!-- Tahap 4 -->
                <div class="mb-8">
                    <h2 class="font-playfair text-3xl font-bold text-gray-900 mb-6">
                        Tahap 4: Jalin Karya - Sintesis Kolektif Kolegial
                    </h2>
                    <p>
                        Keseluruhan proses itu kemudian bermuara pada tahap <strong>Jalin Karya: Sintesis Kolektif Kolegial</strong>, yakni ruang di mana seluruh gagasan individu dinegosiasikan menjadi visi artistik bersama. Di sini, teater dipahami sebagai praktik kolektif yang menuntut kemampuan mendengar, berbagi ruang, dan merawat keberagaman perspektif dalam satu kesatuan organik. Produksi utama LTC lahir bukan dari dominasi satu suara, melainkan dari simfoni kreatif lintas pengalaman dan disiplin.
                    </p>
                </div>

                <!-- Tahap 5 -->
                <div class="mb-8">
                    <h2 class="font-playfair text-3xl font-bold text-gray-900 mb-6">
                        Tahap 5: Alih Medium - Transformasi Lintas Platform
                    </h2>
                    <p>
                        Tahap terakhir, <strong>Alih Medium</strong>, menjadi perluasan horizon penciptaan dengan mendorong karya teater untuk melintasi batas medium konvensional menuju film, media digital, instalasi, arsip visual, maupun platform multimedia lainnya. Prinsip ini menegaskan bahwa teater tidak berhenti di panggung, tetapi terus bertransformasi mengikuti perkembangan teknologi, budaya visual, dan pola konsumsi masyarakat kontemporer.
                    </p>
                </div>

                <!-- Kesimpulan -->
                <div class="mt-12 p-8 bg-gray-50 rounded-lg border border-gray-200">
                    <p class="text-lg leading-relaxed">
                        Dengan demikian, metodologi penciptaan Dapur LTC tidak hanya bertujuan mencetak aktor yang piawai secara teknis, tetapi juga membentuk kreator yang memiliki kesadaran sosial, keberanian intelektual, sensitivitas budaya, dan kemampuan kolaboratif untuk menjadikan seni sebagai medium refleksi sekaligus transformasi sosial.
                    </p>
                </div>
            </div>

            <!-- Back Button -->
            <div class="mt-12 pt-8 border-t border-gray-200">
                <a href="{{ route('home') }}#about" class="inline-flex items-center text-black font-medium hover:text-gray-600 transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali ke Tentang Kami
                </a>
            </div>
        </div>
    </section>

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
