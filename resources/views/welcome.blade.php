<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <title>Lamonte - Paket Usaha & Bisnis Baju Anak Terpercaya #1 Di Indonesia</title>
    <meta name="description" content="Paket usaha baju anak modal mulai 650rb! Untung 40-60% per produk. 12+ tahun terpercaya, 700+ mitra sukses. Sistem lengkap, bimbingan gratis, produk selalu update.">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-pV4k5zpM0x4g5kYXKqR3S3Ad+vRZ/8v2jQJYDZlwN7R1XhQwGwpG4fG2w+fIWezI1P2o6npO7l+I4kz8H+9Lkg==" crossorigin="anonymous" referrerpolicy="no-referrer" />


    <style>
        * { -webkit-tap-highlight-color: rgba(251, 146, 60, 0.2); }
        html { scroll-behavior: smooth; }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes slideInLeft {
            from { opacity: 0; transform: translateX(-50px); }
            to { opacity: 1; transform: translateX(0); }
        }
        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(50px); }
            to { opacity: 1; transform: translateX(0); }
        }
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        @keyframes shine {
            0% { left: -100%; }
            100% { left: 200%; }
        }
        
        .animate-float { animation: float 3s ease-in-out infinite; }
        .animate-fadeInUp { animation: fadeInUp 0.8s ease-out forwards; }
        .animate-slideInLeft { animation: slideInLeft 0.8s ease-out forwards; }
        .animate-slideInRight { animation: slideInRight 0.8s ease-out forwards; }
        .animate-pulse-custom { animation: pulse 2s ease-in-out infinite; }
        
        .gradient-text {
            background: linear-gradient(135deg, #F59E0B 0%, #D97706 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .gradient-gold {
            background: linear-gradient(135deg, #FCD34D 0%, #F59E0B 50%, #D97706 100%);
        }
        
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        
        @media (max-width: 768px) {
            .card-hover:hover {
                transform: translateY(-5px);
            }
        }
        
        .btn-glow {
            position: relative;
            overflow: hidden;
        }
        .btn-glow::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            transition: left 0.5s;
        }
        .btn-glow:hover::before {
            left: 100%;
        }
        
        .shine-effect {
            position: relative;
            overflow: hidden;
        }
        .shine-effect::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 50%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            animation: shine 3s infinite;
        }
        
        button, a {
            min-height: 44px;
            touch-action: manipulation;
        }
        
        button, .btn-glow {
            -webkit-user-select: none;
            user-select: none;
        }
        
        @media (prefers-reduced-motion: reduce) {
            * {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
        
        .trust-badge {
            background: linear-gradient(145deg, #ffffff, #f3f4f6);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .price-tag {
            position: relative;
            display: inline-block;
        }
        .price-tag::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 2px;
            background: #EF4444;
            transform: rotate(-5deg);
        }
    </style>
</head>
<body class="bg-gray-50 overflow-x-hidden">
    
    <!-- Sticky Top Banner -->
    <div class="bg-gradient-to-r from-green-600 via-green-500 to-green-600 text-white text-center py-2 px-4 text-xs md:text-sm font-semibold">
        🎉 PROMO TERBATAS! Paket Usaha Diskon Hingga 30% - Buruan Ambil Sebelum Kehabisan! 🎉
    </div>

    <!-- Navbar -->
    <nav class="sticky top-0 left-0 right-0 bg-white/95 backdrop-blur-sm shadow-lg z-50">
        <div class="container mx-auto px-4 py-3 md:py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-2">
                    <span class="text-xl md:text-2xl font-bold gradient-text">LAMONTE</span>
                </div>
                
                <!-- Desktop Menu -->
                <div class="hidden md:flex space-x-8">
                    <a href="#paket-usaha" class="text-gray-700 hover:text-amber-600 transition-colors font-medium">Paket Usaha</a>
                    <a href="#keuntungan" class="text-gray-700 hover:text-amber-600 transition-colors font-medium">Keuntungan</a>
                    <a href="#cara-kerja" class="text-gray-700 hover:text-amber-600 transition-colors font-medium">Cara Kerja</a>
                    <a href="#testimoni" class="text-gray-700 hover:text-amber-600 transition-colors font-medium">Testimoni</a>
                </div>
                
                <!-- Desktop CTA Button -->
                <a href="https://api.whatsapp.com/send/?phone=628111099192&text=Halo+Kak+Mika%2C+saya+ingin+daftar+sebagai+Mitra+Agen+Lamonte.+Mohon+informasinya+ya&type=phone_number&app_absent=0" target="_blank" rel="noopener noreferrer" class="hidden md:flex btn-glow bg-gradient-to-r from-green-500 to-green-600 text-white px-6 py-2 rounded-full hover:from-green-600 hover:to-green-700 transition-all items-center space-x-2 font-semibold">
                    <i class="fab fa-whatsapp"></i>
                    <span>Konsultasi Gratis</span>
                </a>
                
                <!-- Mobile Menu Button -->
                <button id="mobileMenuBtn" class="md:hidden text-gray-700 focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path id="menuIcon" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        <path id="closeIcon" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>
        
        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden md:hidden bg-white border-t border-gray-200">
            <div class="container mx-auto px-4 py-4">
                <div class="flex flex-col space-y-4">
                    <a href="#paket-usaha" class="text-gray-700 hover:text-amber-600 transition-colors py-2 border-b border-gray-100 font-medium">Paket Usaha</a>
                    <a href="#keuntungan" class="text-gray-700 hover:text-amber-600 transition-colors py-2 border-b border-gray-100 font-medium">Keuntungan</a>
                    <a href="#cara-kerja" class="text-gray-700 hover:text-amber-600 transition-colors py-2 border-b border-gray-100 font-medium">Cara Kerja</a>
                    <a href="#testimoni" class="text-gray-700 hover:text-amber-600 transition-colors py-2 border-b border-gray-100 font-medium">Testimoni</a>
                    <a href="https://api.whatsapp.com/send/?phone=628111099192&text=Halo+Kak+Mika%2C+saya+ingin+daftar+sebagai+Mitra+Agen+Lamonte.+Mohon+informasinya+ya&type=phone_number&app_absent=0" target="_blank" rel="noopener noreferrer" class="btn-glow bg-gradient-to-r from-green-500 to-green-600 text-white px-6 py-3 rounded-full text-center font-semibold flex items-center justify-center space-x-2">
                        <i class="fab fa-whatsapp mr-2"></i>
                        <span>Konsultasi Gratis</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative min-h-screen flex items-center justify-center bg-gradient-to-br from-amber-50 via-orange-50 to-amber-100 pt-16 md:pt-24 overflow-hidden">
        <!-- Decorative Elements -->
        <div class="absolute top-10 -left-10 w-32 h-32 sm:w-40 sm:h-40 md:w-72 md:h-72 bg-amber-300 rounded-full mix-blend-multiply filter blur-3xl opacity-10 md:opacity-20 animate-float"></div>
        <div class="absolute bottom-10 -right-10 w-40 h-40 sm:w-48 sm:h-48 md:w-96 md:h-96 bg-orange-300 rounded-full mix-blend-multiply filter blur-3xl opacity-10 md:opacity-20 animate-float" style="animation-delay: 1s;"></div>
        
        <div class="container mx-auto px-4 relative z-10 py-8 md:py-0">
            <div class="grid md:grid-cols-2 gap-6 md:gap-12 items-center">
                <div class="animate-slideInLeft text-center md:text-left">
                    <!-- Trust Badges -->
                    <div class="flex flex-wrap justify-center md:justify-start gap-2 mb-4">
                        <span class="inline-flex items-center bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-semibold text-gray-700 shadow">
                            ✅ 12+ Tahun Terpercaya
                        </span>
                        <span class="inline-flex items-center bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-semibold text-gray-700 shadow">
                            👥 700+ Mitra Sukses
                        </span>
                        <span class="inline-flex items-center bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-semibold text-gray-700 shadow">
                            ⭐ Rating 4.9/5.0
                        </span>
                    </div>

                    <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl xl:text-6xl font-bold text-gray-800 mb-3 md:mb-6 leading-tight">
                        PAKET USAHA BAJU ANAK<br/>
                        <span class="gradient-text">MODAL 650RB, UNTUNG JUTAAN!</span>
                    </h1>
                    <p class="text-sm sm:text-base md:text-lg lg:text-xl text-gray-600 mb-4 md:mb-6 leading-relaxed">
                        🎯 Margin Keuntungan 40-60% Per Produk<br/>
                        📦 Produk Selalu Update Mengikuti Trend<br/>
                        🚀 Sistem Lengkap + Bimbingan Bisnis Gratis<br/>
                        ✨ Tanpa Ribet, Langsung Jualan!
                    </p>
                    
                    <!-- ROI Calculator Preview -->
                    <div class="bg-white/90 backdrop-blur-sm rounded-2xl p-4 mb-6 shadow-xl border-2 border-amber-200">
                        <div class="text-center">
                            <p class="text-xs text-gray-600 mb-2">💰 Contoh Perhitungan Keuntungan:</p>
                            <div class="flex justify-around items-center">
                                <div>
                                    <p class="text-xs text-gray-500">Modal</p>
                                    <p class="text-lg font-bold text-gray-800">3.5 Juta</p>
                                </div>
                                <div class="text-2xl text-amber-500">→</div>
                                <div>
                                    <p class="text-xs text-gray-500">Omset Potensial</p>
                                    <p class="text-lg font-bold text-green-600">7.5 Juta</p>
                                </div>
                                <div class="text-2xl text-green-500">=</div>
                                <div>
                                    <p class="text-xs text-gray-500">Untung</p>
                                    <p class="text-lg font-bold gradient-text">4 Juta+</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row flex-wrap gap-2 sm:gap-3 md:gap-4 justify-center md:justify-start">
                        <a href="#paket-usaha" class="btn-glow bg-gradient-to-r from-amber-500 to-orange-600 text-white px-5 sm:px-6 md:px-8 py-2.5 sm:py-3 md:py-4 rounded-full text-sm sm:text-base md:text-lg font-semibold hover:shadow-2xl transform hover:scale-105 transition-all flex items-center justify-center space-x-2">
                            <span>Lihat Paket Usaha</span>
                            <i class="fas fa-arrow-right text-xs sm:text-sm"></i>
                        </a>
                        <a href="https://wa.me/628111189921" target="_blank" 
                            class="bg-white text-amber-600 px-5 sm:px-6 md:px-8 py-2.5 sm:py-3 md:py-4 rounded-full text-sm sm:text-base md:text-lg font-semibold hover:shadow-xl transform hover:scale-105 transition-all flex items-center justify-center space-x-2 border-2 border-amber-600">
                            <i class="fab fa-whatsapp text-xs sm:text-sm"></i>
                            <span>Chat Via WA</span>
                        </a>

                    </div>
                </div>
                
                <div class="relative animate-slideInRight mt-6 md:mt-0">
                    <div class="grid grid-cols-2 gap-2 sm:gap-3 md:gap-4">
                        <div class="space-y-2 sm:space-y-3 md:space-y-4">
                            <div class="bg-white rounded-lg md:rounded-2xl p-1.5 sm:p-2 md:p-4 shadow-xl card-hover">
                                <img src="{{ asset('images/Foto1.jpg') }}" alt="Fashion Anak 1" class="rounded-md md:rounded-xl w-full object-cover h-32 sm:h-40 md:h-64">
                            </div>
                            <div class="bg-gradient-to-br from-amber-400 to-orange-500 rounded-lg md:rounded-2xl p-2.5 sm:p-3 md:p-6 text-white shadow-xl card-hover">
                                <div class="text-lg sm:text-xl md:text-3xl font-bold">700+</div>
                                <div class="text-[10px] sm:text-xs md:text-sm">Mitra Aktif</div>
                            </div>
                        </div>
                        <div class="space-y-2 sm:space-y-3 md:space-y-4 pt-3 sm:pt-4 md:pt-8">
                            <div class="bg-gradient-to-br from-green-400 to-green-600 rounded-lg md:rounded-2xl p-2.5 sm:p-3 md:p-6 text-white shadow-xl card-hover">
                                <div class="text-lg sm:text-xl md:text-3xl font-bold">23K+</div>
                                <div class="text-[10px] sm:text-xs md:text-sm">Happy Customer</div>
                            </div>
                            <div class="bg-white rounded-lg md:rounded-2xl p-1.5 sm:p-2 md:p-4 shadow-xl card-hover">
                                <img src="{{ asset('images/Foto2.jpg') }}" alt="Fashion Anak 2" class="rounded-md md:rounded-xl w-full object-cover h-32 sm:h-40 md:h-64">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Floating Badge -->
                    <div class="absolute -bottom-2 sm:-bottom-4 md:-bottom-6 left-1/2 transform -translate-x-1/2 bg-white rounded-lg md:rounded-xl p-2 sm:p-3 md:p-4 shadow-2xl animate-pulse-custom">
                        <div class="flex items-center space-x-2 md:space-x-3">
                            <div>
                                <div class="font-bold text-gray-800 text-xs sm:text-sm md:text-base">Supplier #1</div>
                                <div class="text-[10px] sm:text-xs text-gray-600">Baju Anak Indonesia</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-12 md:py-16 bg-gradient-to-r from-amber-500 via-orange-500 to-amber-600 relative overflow-hidden">
        <div class="absolute inset-0 bg-black opacity-5"></div>
        <div class="container mx-auto px-4 relative z-10">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-8">
                <div class="text-center text-white card-hover bg-white/10 backdrop-blur-sm rounded-xl md:rounded-2xl p-4 md:p-6">
                    <div class="text-3xl md:text-5xl font-bold mb-1 md:mb-2">500K+</div>
                    <div class="text-sm md:text-lg opacity-90">Produk Terjual</div>
                </div>
                <div class="text-center text-white card-hover bg-white/10 backdrop-blur-sm rounded-xl md:rounded-2xl p-4 md:p-6">
                    <div class="text-3xl md:text-5xl font-bold mb-1 md:mb-2">12+</div>
                    <div class="text-sm md:text-lg opacity-90">Tahun Pengalaman</div>
                </div>
                <div class="text-center text-white card-hover bg-white/10 backdrop-blur-sm rounded-xl md:rounded-2xl p-4 md:p-6">
                    <div class="text-3xl md:text-5xl font-bold mb-1 md:mb-2">23K+</div>
                    <div class="text-sm md:text-lg opacity-90">Happy Customer</div>
                </div>
                <div class="text-center text-white card-hover bg-white/10 backdrop-blur-sm rounded-xl md:rounded-2xl p-4 md:p-6">
                    <div class="text-3xl md:text-5xl font-bold mb-1 md:mb-2">700+</div>
                    <div class="text-sm md:text-lg opacity-90">Mitra Sukses</div>
                </div>
            </div>
        </div>
    </section>

    <!-- PAKET USAHA SECTION - MAIN FOCUS -->
    <section id="paket-usaha" class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <span class="inline-block bg-amber-100 text-amber-600 px-4 py-2 rounded-full text-sm font-semibold mb-4 animate-pulse-custom">
                    ⭐ PALING LARIS! ⭐
                </span>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-6">
                    Pilih <span class="gradient-text">Paket Usaha</span> Sesuai Modal Anda
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Dari modal 650rb sampai 25 juta, semua bisa! Pilih paket yang pas dengan budget dan target bisnis Anda.
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 max-w-7xl mx-auto mb-12">
                <!-- PAKET 1: STARTER -->
                <div class="card-hover bg-white rounded-3xl shadow-2xl overflow-hidden border-2 border-gray-200 transform transition-all relative">
                    <div class="bg-gradient-to-br from-blue-500 to-blue-700 p-6 text-white text-center">
                        <h3 class="text-2xl font-bold mb-2">PAKET STARTER</h3>
                        <p class="text-white/90 text-sm">Cocok Untuk Pemula!</p>
                    </div>
                    <div class="p-6">
                        <div class="text-center mb-6">
                            <div class="text-sm text-gray-500 mb-1">Mulai Dari</div>
                            <div class="text-4xl font-bold gradient-text mb-1">650K</div>
                            <div class="text-xs text-gray-500">~50 pcs mix</div>
                        </div>
                        
                        <div class="space-y-3 mb-6">
                            <div class="flex items-start space-x-2">
                                <span class="text-green-500 mt-1 flex-shrink-0">✅</span>
                                <p class="text-gray-700 text-sm">Isi 50 pcs mix (berbagai model & ukuran)</p>
                            </div>
                            <div class="flex items-start space-x-2">
                                <span class="text-green-500 mt-1 flex-shrink-0">✅</span>
                                <p class="text-gray-700 text-sm">Margin keuntungan 40-50%</p>
                            </div>
                            <div class="flex items-start space-x-2">
                                <span class="text-green-500 mt-1 flex-shrink-0">✅</span>
                                <p class="text-gray-700 text-sm">Panduan bisnis lengkap</p>
                            </div>
                            <div class="flex items-start space-x-2">
                                <span class="text-green-500 mt-1 flex-shrink-0">✅</span>
                                <p class="text-gray-700 text-sm">Materi promosi gratis</p>
                            </div>
                            <div class="flex items-start space-x-2">
                                <span class="text-green-500 mt-1 flex-shrink-0">✅</span>
                                <p class="text-gray-700 text-sm">Support grup WhatsApp</p>
                            </div>
                        </div>


                        <div class="bg-blue-50 rounded-xl p-3 mb-4">
                            <div class="text-xs text-gray-600 mb-1">💡 Potensi Keuntungan:</div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm font-semibold">Modal 650K →</span>
                                <span class="text-lg font-bold text-green-600">Untung 325K+</span>
                            </div>
                        </div>
                        
                        <a href="https://wa.me/628111189921" target="_blank"
                            class="block w-full btn-glow bg-gradient-to-r from-blue-500 to-blue-700 text-white text-center py-3 rounded-full font-semibold hover:shadow-xl transition-all">
                            Pesan Sekarang
                        </a>
                    </div>
                </div>

                <!-- PAKET 2: MINI POPULAR -->
                <div class="card-hover bg-white rounded-3xl shadow-2xl overflow-hidden border-4 border-amber-400 transform transition-all relative">
                    <div class="absolute -top-3 -right-3 bg-red-500 text-white px-4 py-2 rounded-full text-sm font-bold shadow-lg z-10 shine-effect">
                        TERLARIS! 🔥
                    </div>
                    <div class="bg-gradient-to-br from-amber-400 to-orange-500 p-6 text-white text-center">
                        <h3 class="text-2xl font-bold mb-2">PAKET MINI</h3>
                        <p class="text-white/90 text-sm font-bold">PALING POPULER!</p>
                    </div>
                    <div class="p-6">
                        <div class="text-center mb-6">
                            <div class="text-sm text-gray-500 mb-1">Harga Spesial</div>
                            <div class="text-4xl font-bold gradient-text mb-1">3.5JT</div>
                            <div class="text-xs text-gray-500">~200 pcs mix</div>
                        </div>
                        
                        <div class="space-y-3 mb-6">
                            <div class="flex items-start space-x-2">
                                <span class="text-green-500 mt-1 flex-shrink-0">✅</span>
                                <p class="text-gray-700 text-sm font-medium">Isi 200 pcs mix produk terbaru</p>
                            </div>
                            <div class="flex items-start space-x-2">
                                <span class="text-green-500 mt-1 flex-shrink-0">✅</span>
                                <p class="text-gray-700 text-sm">Margin keuntungan 50-60%</p>
                            </div>
                            <div class="flex items-start space-x-2">
                                <span class="text-green-500 mt-1 flex-shrink-0">✅</span>
                                <p class="text-gray-700 text-sm">Bimbingan bisnis 1-on-1</p>
                            </div>
                            <div class="flex items-start space-x-2">
                                <span class="text-green-500 mt-1 flex-shrink-0">✅</span>
                                <p class="text-gray-700 text-sm">Template sosmed + katalog</p>
                            </div>
                            <div class="flex items-start space-x-2">
                                <span class="text-green-500 mt-1 flex-shrink-0">✅</span>
                                <p class="text-gray-700 text-sm">Bonus packaging menarik</p>
                            </div>
                            <div class="flex items-start space-x-2">
                                <span class="text-green-500 mt-1 flex-shrink-0">✅</span>
                                <p class="text-gray-700 text-sm">Priority support</p>
                            </div>
                        </div>


                        <div class="bg-amber-50 rounded-xl p-3 mb-4 border-2 border-amber-200">
                            <div class="text-xs text-gray-600 mb-1">💰 Potensi Keuntungan:</div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm font-semibold">Modal 3.5JT →</span>
                                <span class="text-xl font-bold text-green-600">Untung 4JT+</span>
                            </div>
                        </div>
                        
                        <a href="https://wa.me/628111189921" target="_blank"
                            class="block w-full btn-glow bg-gradient-to-r from-amber-500 to-orange-600 text-white text-center py-3 rounded-full font-semibold hover:shadow-xl transition-all">
                            Ambil Paket Ini!
                        </a>
                    </div>
                </div>

                <!-- PAKET 3: BUKA TOKO -->
                <div class="card-hover bg-white rounded-3xl shadow-2xl overflow-hidden border-2 border-gray-200 transform transition-all relative">
                    <div class="bg-gradient-to-br from-purple-500 to-purple-700 p-6 text-white text-center">
                        <h3 class="text-2xl font-bold mb-2">PAKET BUKA TOKO</h3>
                        <p class="text-white/90 text-sm">Siap Buka Toko Offline!</p>
                    </div>
                    <div class="p-6">
                        <div class="text-center mb-6">
                            <div class="text-sm text-gray-500 mb-1">Investasi</div>
                            <div class="text-4xl font-bold gradient-text mb-1">12.5JT</div>
                            <div class="text-xs text-gray-500">~700 pcs mix</div>
                        </div>
                        
                        <div class="space-y-3 mb-6">
                            <div class="flex items-start space-x-2">
                                <span class="text-green-500 mt-1 flex-shrink-0">✅</span>
                                <p class="text-gray-700 text-sm">Isi 700 pcs (lengkap semua size)</p>
                            </div>
                            <div class="flex items-start space-x-2">
                                <span class="text-green-500 mt-1 flex-shrink-0">✅</span>
                                <p class="text-gray-700 text-sm">Display stand & hanger</p>
                            </div>
                            <div class="flex items-start space-x-2">
                                <span class="text-green-500 mt-1 flex-shrink-0">✅</span>
                                <p class="text-gray-700 text-sm">Branding toko (banner, stiker)</p>
                            </div>
                            <div class="flex items-start space-x-2">
                                <span class="text-green-500 mt-1 flex-shrink-0">✅</span>
                                <p class="text-gray-700 text-sm">Training manajemen toko</p>
                            </div>
                            <div class="flex items-start space-x-2">
                                <span class="text-green-500 mt-1 flex-shrink-0">✅</span>
                                <p class="text-gray-700 text-sm">Software kasir & inventory</p>
                            </div>
                            <div class="flex items-start space-x-2">
                                <span class="text-green-500 mt-1 flex-shrink-0">✅</span>
                                <p class="text-gray-700 text-sm">Dedicated account manager</p>
                            </div>
                        </div>


                        <div class="bg-purple-50 rounded-xl p-3 mb-4">
                            <div class="text-xs text-gray-600 mb-1">🏪 Potensi Keuntungan:</div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm font-semibold">Modal 12.5JT →</span>
                                <span class="text-xl font-bold text-green-600">Untung 18JT+</span>
                            </div>
                        </div>
                        
                        <a href="https://wa.me/628111189921" target="_blank"
                            class="block w-full btn-glow bg-gradient-to-r from-purple-500 to-purple-700 text-white text-center py-3 rounded-full font-semibold hover:shadow-xl transition-all">
                            Konsultasi Paket
                        </a>
                    </div>
                </div>

                <!-- PAKET 4: PREMIUM -->
                <div class="card-hover bg-white rounded-3xl shadow-2xl overflow-hidden border-2 border-gray-200 transform transition-all relative">
                    <div class="bg-gradient-to-br from-pink-500 to-pink-700 p-6 text-white text-center">
                        <h3 class="text-2xl font-bold mb-2">PAKET PREMIUM</h3>
                        <p class="text-white/90 text-sm font-bold">ALL IN ONE!</p>
                    </div>
                    <div class="p-6">
                        <div class="text-center mb-6">
                            <div class="text-sm text-gray-500 mb-1">Investasi Full</div>
                            <div class="text-4xl font-bold gradient-text mb-1">25JT</div>
                            <div class="text-xs text-gray-500">~1500 pcs mix</div>
                        </div>
                        
                        <div class="space-y-3 mb-6">
                            <div class="flex items-start space-x-2">
                                <span class="text-green-500 mt-1 flex-shrink-0">✅</span>
                                <p class="text-gray-700 text-sm">Isi 1500 pcs premium mix</p>
                            </div>
                            <div class="flex items-start space-x-2">
                                <span class="text-green-500 mt-1 flex-shrink-0">✅</span>
                                <p class="text-gray-700 text-sm">Exclusive territory rights</p>
                            </div>
                            <div class="flex items-start space-x-2">
                                <span class="text-green-500 mt-1 flex-shrink-0">✅</span>
                                <p class="text-gray-700 text-sm">Full store setup assistance</p>
                            </div>
                            <div class="flex items-start space-x-2">
                                <span class="text-green-500 mt-1 flex-shrink-0">✅</span>
                                <p class="text-gray-700 text-sm">Marketing campaign support</p>
                            </div>
                            <div class="flex items-start space-x-2">
                                <span class="text-green-500 mt-1 flex-shrink-0">✅</span>
                                <p class="text-gray-700 text-sm">Akses pre-order koleksi baru</p>
                            </div>
                            <div class="flex items-start space-x-2">
                                <span class="text-green-500 mt-1 flex-shrink-0">✅</span>
                                <p class="text-gray-700 text-sm">Reward & bonus menarik</p>
                            </div>
                        </div>


                        <div class="bg-pink-50 rounded-xl p-3 mb-4">
                            <div class="text-xs text-gray-600 mb-1">👑 Potensi Keuntungan:</div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm font-semibold">Modal 25JT →</span>
                                <span class="text-xl font-bold text-green-600">Untung 37JT+</span>
                            </div>
                        </div>
                        
                        <a href="https://wa.me/628111189921" target="_blank"
                            class="block w-full btn-glow bg-gradient-to-r from-pink-500 to-pink-700 text-white text-center py-3 rounded-full font-semibold hover:shadow-xl transition-all">
                            Tanya Premium
                        </a>
                    </div>
                </div>
            </div>

            <!-- Custom Package CTA -->
            <div class="max-w-4xl mx-auto">
                <div class="bg-gradient-to-r from-gray-100 to-gray-200 rounded-3xl p-8 text-center shadow-xl">
                    <h3 class="text-2xl md:text-3xl font-bold text-gray-800 mb-4">
                        💼 Butuh Paket Custom Sesuai Budget?
                    </h3>
                    <p class="text-gray-600 mb-6">
                        Kami bisa sesuaikan paket dengan kebutuhan & budget Anda. Konsultasi GRATIS dengan tim kami!
                    </p>
                    <a href="https://wa.me/628111189921" target="_blank"
                    class="inline-block btn-glow bg-gradient-to-r from-green-500 to-green-600 text-white px-8 py-4 rounded-full text-lg font-bold hover:shadow-2xl transform hover:scale-105 transition-all">
                        <i class="fab fa-whatsapp mr-2"></i>
                        Konsultasi Custom Paket
                    </a>
                </div>
            </div>
        </div>
    </section>

<!-- Comparison Table -->
    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">
                    Bandingkan <span class="gradient-text">Paket Usaha</span>
                </h2>
                <p class="text-gray-600">Pilih yang paling sesuai dengan kebutuhan bisnis Anda</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full bg-white rounded-2xl shadow-xl overflow-hidden">
                    <thead class="bg-gradient-to-r from-amber-500 to-orange-500 text-white">
                        <tr>
                            <th class="px-6 py-4 text-left">Fitur</th>
                            <th class="px-6 py-4 text-center">Starter</th>
                            <th class="px-6 py-4 text-center bg-amber-600">Mini ⭐</th>
                            <th class="px-6 py-4 text-center">Buka Toko</th>
                            <th class="px-6 py-4 text-center">Premium</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <tr>
                            <td class="px-6 py-4 font-medium">Harga</td>
                            <td class="px-6 py-4 text-center">650K</td>
                            <td class="px-6 py-4 text-center bg-amber-50 font-bold">3.5JT</td>
                            <td class="px-6 py-4 text-center">12.5JT</td>
                            <td class="px-6 py-4 text-center">25JT</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 font-medium">Jumlah Produk</td>
                            <td class="px-6 py-4 text-center">~50 pcs</td>
                            <td class="px-6 py-4 text-center bg-amber-50 font-bold">~200 pcs</td>
                            <td class="px-6 py-4 text-center">~700 pcs</td>
                            <td class="px-6 py-4 text-center">~1500 pcs</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 font-medium">Margin Profit</td>
                            <td class="px-6 py-4 text-center">40-50%</td>
                            <td class="px-6 py-4 text-center bg-amber-50 font-bold">50-60%</td>
                            <td class="px-6 py-4 text-center">50-60%</td>
                            <td class="px-6 py-4 text-center">60-70%</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 font-medium">Bimbingan Bisnis</td>
                            <td class="px-6 py-4 text-center">✅</td>
                            <td class="px-6 py-4 text-center bg-amber-50">✔✔</td>
                            <td class="px-6 py-4 text-center">✔✔</td>
                            <td class="px-6 py-4 text-center">⭐</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 font-medium">Marketing Support</td>
                            <td class="px-6 py-4 text-center">Basic</td>
                            <td class="px-6 py-4 text-center bg-amber-50 font-bold">Advanced</td>
                            <td class="px-6 py-4 text-center">Complete</td>
                            <td class="px-6 py-4 text-center">VIP</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 font-medium">Best For</td>
                            <td class="px-6 py-4 text-center text-sm">Pemula</td>
                            <td class="px-6 py-4 text-center bg-amber-50 text-sm font-bold">Online Shop</td>
                            <td class="px-6 py-4 text-center text-sm">Toko Offline</td>
                            <td class="px-6 py-4 text-center text-sm">Serious Business</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- Why Choose Our Package -->
    <section id="keuntungan" class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <span class="inline-block bg-amber-100 text-amber-600 px-4 py-2 rounded-full text-sm font-semibold mb-4">
                    KENAPA PAKET KAMI?
                </span>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-6">
                    <span class="gradient-text">8 Alasan</span> Kenapa Paket Usaha<br/>Lamonte Paling Menguntungkan
                </h2>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="card-hover bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl p-6 border-2 border-blue-200">
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Produk Ready Stock</h3>
                    <p class="text-gray-600 text-sm">
                        Langsung kirim! Tidak perlu tunggu produksi. Stock selalu tersedia dan update mengikuti trend.
                    </p>
                </div>

                <div class="card-hover bg-gradient-to-br from-green-50 to-green-100 rounded-2xl p-6 border-2 border-green-200">
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Margin Super Tinggi</h3>
                    <p class="text-gray-600 text-sm">
                        40-60% profit margin! Harga grosir paling murah se-Indonesia, jual dengan harga normal = cuan besar!
                    </p>
                </div>

                <div class="card-hover bg-gradient-to-br from-purple-50 to-purple-100 rounded-2xl p-6 border-2 border-purple-200">
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Training Lengkap</h3>
                    <p class="text-gray-600 text-sm">
                        Dari cara jualan, marketing, hingga closing! Bimbingan sampai Anda mahir dan omset meningkat.
                    </p>
                </div>

                <div class="card-hover bg-gradient-to-br from-amber-50 to-amber-100 rounded-2xl p-6 border-2 border-amber-200">
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Komunitas Aktif</h3>
                    <p class="text-gray-600 text-sm">
                        Gabung grup WhatsApp 700+ mitra sukses. Sharing tips, trik, dan pengalaman bisnis setiap hari!
                    </p>
                </div>

                <div class="card-hover bg-gradient-to-br from-pink-50 to-pink-100 rounded-2xl p-6 border-2 border-pink-200">
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Konten Marketing</h3>
                    <p class="text-gray-600 text-sm">
                        Template IG, katalog produk, video promosi - semua gratis! Tinggal posting, customer datang sendiri.
                    </p>
                </div>

                <div class="card-hover bg-gradient-to-br from-red-50 to-red-100 rounded-2xl p-6 border-2 border-red-200">
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Update Rutin</h3>
                    <p class="text-gray-600 text-sm">
                        Produk baru setiap minggu! Katalog selalu fresh, customer tidak bosan, jualan makin laris!
                    </p>
                </div>

                <div class="card-hover bg-gradient-to-br from-indigo-50 to-indigo-100 rounded-2xl p-6 border-2 border-indigo-200">
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Kirim Ke Seluruh RI</h3>
                    <p class="text-gray-600 text-sm">
                        Mau di manapun bisa! Pengiriman cepat & aman ke seluruh Indonesia. Subsidi ongkir untuk paket besar.
                    </p>
                </div>

                <div class="card-hover bg-gradient-to-br from-yellow-50 to-yellow-100 rounded-2xl p-6 border-2 border-yellow-200">
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Support 24/7</h3>
                    <p class="text-gray-600 text-sm">
                        Ada masalah? Tim kami siap bantu! Chat, call, atau video call - kami selalu ada untuk Anda.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section id="cara-kerja" class="py-20 bg-gradient-to-br from-amber-50 to-orange-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <span class="inline-block bg-amber-100 text-amber-600 px-4 py-2 rounded-full text-sm font-semibold mb-4">
                    CARA KERJA
                </span>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-6">
                    Hanya <span class="gradient-text">4 Langkah Mudah</span><br/>
                    Bisnis Anda Langsung Jalan!
                </h2>
            </div>

            <div class="max-w-5xl mx-auto">
                <div class="grid md:grid-cols-2 gap-8">
                    <!-- Step 1 -->
                    <div class="card-hover bg-white rounded-3xl p-8 shadow-xl relative">
                        <div class="absolute -top-6 -left-6 w-12 h-12 bg-gradient-to-br from-amber-400 to-orange-500 rounded-full flex items-center justify-center text-white font-bold text-xl shadow-lg">
                            1
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-3">Konsultasi & Pilih Paket</h3>
                        <p class="text-gray-600 mb-4">
                            Hubungi kami via WhatsApp, ceritakan budget dan target Anda. Tim kami akan bantu pilih paket yang pas!
                        </p>
                        <div class="bg-amber-50 rounded-xl p-3 text-sm text-gray-600">
                            ⏱️ Estimasi: 15-30 menit
                        </div>
                    </div>

                    <!-- Step 2 -->
                    <div class="card-hover bg-white rounded-3xl p-8 shadow-xl relative">
                        <div class="absolute -top-6 -left-6 w-12 h-12 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center text-white font-bold text-xl shadow-lg">
                            2
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-3">Transfer & Konfirmasi</h3>
                        <p class="text-gray-600 mb-4">
                            Setelah deal, transfer pembayaran ke rekening resmi. Kirim bukti transfer, kami proses langsung!
                        </p>
                        <div class="bg-blue-50 rounded-xl p-3 text-sm text-gray-600">
                            ⏱️ Estimasi: 5-10 menit
                        </div>
                    </div>

                    <!-- Step 3 -->
                    <div class="card-hover bg-white rounded-3xl p-8 shadow-xl relative">
                        <div class="absolute -top-6 -left-6 w-12 h-12 bg-gradient-to-br from-purple-400 to-purple-600 rounded-full flex items-center justify-center text-white font-bold text-xl shadow-lg">
                            3
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-3">Terima Paket & Training</h3>
                        <p class="text-gray-600 mb-4">
                            Paket dikirim (1-3 hari sampai). Begitu terima, langsung ikut training online gratis dari tim kami!
                        </p>
                        <div class="bg-purple-50 rounded-xl p-3 text-sm text-gray-600">
                            ⏱️ Estimasi: 1-3 hari pengiriman
                        </div>
                    </div>

                    <!-- Step 4 -->
                    <div class="card-hover bg-white rounded-3xl p-8 shadow-xl relative">
                        <div class="absolute -top-6 -left-6 w-12 h-12 bg-gradient-to-br from-green-400 to-green-600 rounded-full flex items-center justify-center text-white font-bold text-xl shadow-lg">
                            4
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-3">Mulai Jualan & Cuan!</h3>
                        <p class="text-gray-600 mb-4">
                            Upload produk, mulai promosi pakai materi dari kami. Customer datang, uang masuk - bisnis jalan!
                        </p>
                        <div class="bg-green-50 rounded-xl p-3 text-sm text-gray-600">
                            💰 Mulai cuan dari hari pertama!
                        </div>
                    </div>
                </div>

                <!-- CTA -->
                <div class="text-center mt-12">
                    <a href="https://wa.me/628111189921" target="_blank"
                    class="inline-block btn-glow bg-gradient-to-r from-amber-500 to-orange-600 text-white px-10 py-4 rounded-full text-lg font-bold hover:shadow-2xl transform hover:scale-105 transition-all">
                        Mulai Langkah 1 Sekarang! <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Success Stories -->
    <section id="testimoni" class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <span class="inline-block bg-amber-100 text-amber-600 px-4 py-2 rounded-full text-sm font-semibold mb-4">
                    BUKTI NYATA
                </span>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-6">
                    <span class="gradient-text">Mitra Sukses</span> Kami<br/>
                    Sudah Raih Omset Jutaan!
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Dari ibu rumah tangga, mahasiswa, sampai pebisnis - semuanya sukses dengan paket usaha Lamonte!
                </p>
            </div>

            <!-- Top Partners Leaderboard -->
            <div class="max-w-5xl mx-auto mb-16 relative">
            <!-- Container slide -->
            <div id="partners-container" class="grid md:grid-cols-3 gap-6 overflow-hidden transition-transform duration-500" style="transform: translateX(0);">
                <!-- Partner 1 -->
                <div class="card-hover bg-gradient-to-br from-yellow-50 to-amber-100 rounded-2xl p-8 text-center border-2 border-yellow-400 relative overflow-hidden">
                <div class="absolute -top-10 -right-10 w-32 h-32 bg-yellow-400 rounded-full opacity-20"></div>
                <div class="relative z-10">
                    <div class="w-20 h-20 bg-gradient-gold rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg text-yellow-600 font-bold text-3xl">
                    1
                    </div>
                    <div class="inline-block bg-yellow-400 text-white px-4 py-1 rounded-full text-sm font-bold mb-3">
                    🏅 Top 1 Mitra Agen
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-2">Adit Firmansyah</h3>
                    <p class="text-gray-600 mb-2 text-sm">ID: MA242</p>
                    <div class="bg-white rounded-xl p-4 mb-3">
                    <p class="text-xs text-gray-500 mb-1">Omset Bulanan</p>
                    <p class="text-2xl font-bold gradient-text">Rp. 152.530.000</p>
                    </div>
                </div>
                </div>

                <!-- Partner 2 -->
                <div class="card-hover bg-gradient-to-br from-gray-50 to-gray-200 rounded-2xl p-8 text-center border-2 border-gray-400">
                <div class="w-20 h-20 rounded-full mx-auto mb-4 flex items-center justify-center border-2 border-gray-400 text-gray-500 text-3xl font-bold select-none">
                    2
                </div>
                <div class="inline-block bg-gray-400 text-white px-4 py-1 rounded-full text-sm font-bold mb-3">
                    🥈 Top 2 Mitra Agen
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-2">Aisyah Fitri</h3>
                <p class="text-gray-600 mb-2 text-sm">ID: MA258</p>
                <div class="bg-white rounded-xl p-4 mb-3">
                    <p class="text-xs text-gray-500 mb-1">Omset Bulanan</p>
                    <p class="text-2xl font-bold gradient-text">Rp. 145.750.000</p>
                </div>
                </div>

                <!-- Partner 3 -->
                <div class="card-hover bg-gradient-to-br from-orange-50 to-orange-200 rounded-2xl p-8 text-center border-2 border-orange-400">
                <div class="w-20 h-20 rounded-full mx-auto mb-4 flex items-center justify-center border-2 border-orange-400 text-orange-600 text-3xl font-bold select-none">
                    3
                </div>
                <div class="inline-block bg-orange-400 text-white px-4 py-1 rounded-full text-sm font-bold mb-3">
                    🥉 Top 3 Mitra Agen
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-2">Alivia Putri</h3>
                <p class="text-gray-600 mb-2 text-sm">ID: MA324</p>
                <div class="bg-white rounded-xl p-4 mb-3">
                    <p class="text-xs text-gray-500 mb-1">Omset Bulanan</p>
                    <p class="text-2xl font-bold gradient-text">Rp. 142.700.000</p>
                </div>
                </div>
            </div>

            <!-- Navigation arrows -->
            <button id="prev-btn" aria-label="Previous" class="absolute top-1/2 -left-8 transform -translate-y-1/2 bg-white border border-orange-400 rounded-full p-3 shadow-md hover:bg-orange-400 hover:text-white transition flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
            </button>

            <button id="next-btn" aria-label="Next" class="absolute top-1/2 -right-8 transform -translate-y-1/2 bg-white border border-orange-400 rounded-full p-3 shadow-md hover:bg-orange-400 hover:text-white transition flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </button>
            </div>

            <script>
            const container = document.getElementById('partners-container');
            const prevBtn = document.getElementById('prev-btn');
            const nextBtn = document.getElementById('next-btn');
            
            let currentIndex = 0;
            const totalItems = container.children.length;
            const itemsPerView = 3;

            prevBtn.addEventListener('click', () => {
                if (currentIndex > 0) {
                currentIndex--;
                updateSlide();
                }
            });

            nextBtn.addEventListener('click', () => {
                if (currentIndex < totalItems - itemsPerView) {
                currentIndex++;
                updateSlide();
                }
            });

            function updateSlide() {
                const gap = 24; // grid gap in px (6 * 4)
                const itemWidth = container.children[0].offsetWidth + gap;
                const translateX = -(currentIndex * itemWidth);
                container.style.transform = `translateX(${translateX}px)`;
            }
            </script>


            <!-- Customer Testimonials Grid -->
            <div class="grid md:grid-cols-3 gap-6 max-w-6xl mx-auto">
                <div class="card-hover bg-white rounded-2xl p-6 shadow-lg">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center text-white font-bold mr-3">
                            RM
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-800">Rina Marlina</h4>
                            <p class="text-xs text-gray-500">Ibu Rumah Tangga - Depok</p>
                        </div>
                    </div>
                    <div class="flex text-yellow-400 mb-3">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="text-gray-600 text-sm mb-3">
                        "Paket Mini 3.5jt langsung balik modal dalam 2 minggu! Sekarang omset 15-20jt/bulan. Alhamdulillah bisa bantu suami 🙏"
                    </p>
                    <span class="text-xs text-amber-600 font-semibold">Paket: Mini 3.5JT</span>
                </div>

                <div class="card-hover bg-white rounded-2xl p-6 shadow-lg">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-green-400 to-green-600 rounded-full flex items-center justify-center text-white font-bold mr-3">
                            AR
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-800">Andi Riswandi</h4>
                            <p class="text-xs text-gray-500">Mahasiswa - Yogyakarta</p>
                        </div>
                    </div>
                    <div class="flex text-yellow-400 mb-3">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="text-gray-600 text-sm mb-3">
                        "Mulai dari paket 650K, sekarang upgrade ke paket 12.5JT. Buat bayar kuliah sendiri & beli motor cash! 🏍️"
                    </p>
                    <span class="text-xs text-amber-600 font-semibold">Paket: Starter → Buka Toko</span>
                </div>

                <div class="card-hover bg-white rounded-2xl p-6 shadow-lg">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-purple-400 to-purple-600 rounded-full flex items-center justify-center text-white font-bold mr-3">
                            SW
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-800">Siti Wahyuni</h4>
                            <p class="text-xs text-gray-500">Reseller Online - Makassar</p>
                        </div>
                    </div>
                    <div class="flex text-yellow-400 mb-3">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="text-gray-600 text-sm mb-3">
                        "Training-nya super detail! Dari nol sampe bisa closing. Sekarang omset stabil 8-12jt/bulan dari rumah aja 💻"
                    </p>
                    <span class="text-xs text-amber-600 font-semibold">Paket: Mini 3.5JT</span>
                </div>
            </div>

            <!-- Screenshot Testimonials -->
            <div class="mt-16">
                <h3 class="text-2xl font-bold text-center text-gray-800 mb-8">
                    Bukti Chat Customer Yang Puas
                </h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 max-w-6xl mx-auto">
                    <div class="card-hover rounded-xl overflow-hidden shadow-lg">
                        <img src="/images/1-768x1365.jpg" alt="Testimoni Customer 1" class="w-full h-64 object-cover">
                    </div>
                    <div class="card-hover rounded-xl overflow-hidden shadow-lg">
                        <img src="/images/3-768x1365.jpg" alt="Testimoni Customer 2" class="w-full h-64 object-cover">
                    </div>
                    <div class="card-hover rounded-xl overflow-hidden shadow-lg">
                        <img src="/images/6-768x1365.jpg" alt="Testimoni Customer 3" class="w-full h-64 object-cover">
                    </div>
                    <div class="card-hover rounded-xl overflow-hidden shadow-lg">
                        <img src="/images/16-768x1365.jpg" alt="Testimoni Customer 4" class="w-full h-64 object-cover">
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-6">
                    <span class="gradient-text">Pertanyaan</span> Yang Sering Ditanyakan
                </h2>
                <p class="text-xl text-gray-600">Masih ragu? Cek jawaban lengkapnya di sini!</p>
            </div>

            <div class="max-w-4xl mx-auto space-y-4">
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                    <button class="faq-button w-full text-left p-6 flex justify-between items-center hover:bg-gray-50 transition-colors">
                        <span class="font-bold text-gray-800">Apakah cocok untuk pemula yang belum pernah bisnis?</span>
                        <i class="fas fa-chevron-down text-amber-600"></i>
                    </button>
                    <div class="faq-content hidden p-6 pt-0 text-gray-600">
                        <p>Sangat cocok! 80% mitra kami adalah pemula yang belum pernah berbisnis sebelumnya. Kami provide training lengkap dari A-Z, mulai dari cara foto produk, buat caption, sampai teknik closing. Plus ada grup support yang selalu siap bantu 24/7.</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                    <button class="faq-button w-full text-left p-6 flex justify-between items-center hover:bg-gray-50 transition-colors">
                        <span class="font-bold text-gray-800">Berapa lama ROI (Return of Investment) nya?</span>
                        <i class="fas fa-chevron-down text-amber-600"></i>
                    </button>
                    <div class="faq-content hidden p-6 pt-0 text-gray-600">
                        <p>Rata-rata mitra kami balik modal dalam 1-3 bulan, tergantung paket dan seberapa aktif promosi. Ada yang bahkan balik modal dalam 2 minggu! Dengan margin 40-60%, jika aktif jualan, balik modal sangat cepat.</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                    <button class="faq-button w-full text-left p-6 flex justify-between items-center hover:bg-gray-50 transition-colors">
                        <span class="font-bold text-gray-800">Apakah ada garansi atau jaminan produk?</span>
                        <i class="fas fa-chevron-down text-amber-600"></i>
                    </button>
                    <div class="faq-content hidden p-6 pt-0 text-gray-600">
                        <p>Ya! Semua produk kami QC ketat sebelum dikirim. Jika ada cacat produksi atau kesalahan pengiriman, bisa tukar/retur 100%. Kami juga provide garansi kualitas - jika produk cacat dalam 7 hari, kami ganti baru.</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                    <button class="faq-button w-full text-left p-6 flex justify-between items-center hover:bg-gray-50 transition-colors">
                        <span class="font-bold text-gray-800">Bagaimana sistem restock produk setelah habis?</span>
                        <i class="fas fa-chevron-down text-amber-600"></i>
                    </button>
                    <div class="faq-content hidden p-6 pt-0 text-gray-600">
                        <p>Sangat mudah! Anda bisa pesan ulang kapan saja dengan harga mitra. Minimal order restock hanya 10 pcs/model. Produk selalu ready stock dan update setiap minggu dengan model terbaru yang trending.</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                    <button class="faq-button w-full text-left p-6 flex justify-between items-center hover:bg-gray-50 transition-colors">
                        <span class="font-bold text-gray-800">Apakah bisa jualan online saja tanpa toko fisik?</span>
                        <i class="fas fa-chevron-down text-amber-600"></i>
                    </button>
                    <div class="faq-content hidden p-6 pt-0 text-gray-600">
                        <p>Tentu saja! Bahkan 70% mitra kami jualan online via Instagram, Facebook, TikTok Shop, Shopee, dan WhatsApp Business. Kami provide semua materi promosi digital yang ready pakai. Modal kecil, untung besar!</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                    <button class="faq-button w-full text-left p-6 flex justify-between items-center hover:bg-gray-50 transition-colors">
                        <span class="font-bold text-gray-800">Apa bedanya dengan supplier/grosir lain?</span>
                        <i class="fas fa-chevron-down text-amber-600"></i>
                    </button>
                    <div class="faq-content hidden p-6 pt-0 text-gray-600">
                        <p>Lamonte bukan cuma supplier biasa! Kami provide: 1) Training bisnis lengkap, 2) Materi marketing ready pakai, 3) Support grup 24/7, 4) Update produk rutin, 5) Harga termurah se-Indonesia, 6) Sistem bisnis yang proven berhasil untuk 700+ mitra.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Final CTA -->
    <section class="py-20 bg-gradient-to-br from-amber-500 via-orange-500 to-red-500 relative overflow-hidden">
        <div class="absolute inset-0">
            <div class="absolute top-0 -left-10 w-40 h-40 sm:w-48 sm:h-48 md:w-96 md:h-96 bg-white rounded-full mix-blend-overlay filter blur-3xl opacity-15 md:opacity-20 animate-float"></div>
            <div class="absolute bottom-0 -right-10 w-40 h-40 sm:w-48 sm:h-48 md:w-96 md:h-96 bg-white rounded-full mix-blend-overlay filter blur-3xl opacity-15 md:opacity-20 animate-float" style="animation-delay: 1.5s;"></div>
        </div>
        
        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-4xl mx-auto text-center">
                <div class="inline-block bg-white/20 backdrop-blur-sm text-white px-6 py-2 rounded-full text-sm font-bold mb-6 animate-pulse-custom">
                    ⚡ PROMO TERBATAS - HANYA UNTUK 50 ORANG PERTAMA! ⚡
                </div>
                <h2 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6">
                    SIAP MULAI BISNIS<br/>
                    BAJU ANAK YANG MENGUNTUNGKAN?
                </h2>
                <p class="text-xl sm:text-2xl md:text-3xl text-white mb-8">
                    Jangan Tunda Lagi!<br/>
                    Ribuan Orang Sudah Duluan Sukses 💰
                </p>

                <!-- Urgency Timer -->
                <div class="bg-white/20 backdrop-blur-sm rounded-2xl p-6 mb-8 inline-block text-center">
                    <p class="text-white font-bold mb-3">⏰ Promo Berakhir Dalam:</p>
                    <div class="flex justify-center space-x-4 text-white">
                        <div class="text-center">
                            <div id="hours" class="text-3xl font-bold">00</div>
                            <div class="text-xs">JAM</div>
                        </div>
                        <div class="text-3xl font-bold">:</div>
                        <div class="text-center">
                            <div id="minutes" class="text-3xl font-bold">00</div>
                            <div class="text-xs">MENIT</div>
                        </div>
                        <div class="text-3xl font-bold">:</div>
                        <div class="text-center">
                            <div id="seconds" class="text-3xl font-bold">00</div>
                            <div class="text-xs">DETIK</div>
                        </div>
                    </div>
                </div>

                <script>
                // Set tanggal target promo (format: Tahun, Bulan-1, Hari, Jam, Menit, Detik)
                const promoEnd = new Date();
                promoEnd.setHours(promoEnd.getHours() + 12); // contoh: 12 jam dari sekarang

                function updateCountdown() {
                    const now = new Date();
                    const distance = promoEnd - now;

                    if (distance <= 0) {
                        document.getElementById('hours').innerText = '00';
                        document.getElementById('minutes').innerText = '00';
                        document.getElementById('seconds').innerText = '00';
                        clearInterval(countdownInterval);
                        return;
                    }

                    const hours = Math.floor(distance / (1000 * 60 * 60));
                    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                    document.getElementById('hours').innerText = String(hours).padStart(2, '0');
                    document.getElementById('minutes').innerText = String(minutes).padStart(2, '0');
                    document.getElementById('seconds').innerText = String(seconds).padStart(2, '0');
                }

                // Update setiap 1 detik
                const countdownInterval = setInterval(updateCountdown, 1000);
                updateCountdown();
                </script>


                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="https://wa.me/628111189921" target="_blank" 
                    class="inline-block btn-glow bg-white text-amber-600 px-10 py-5 rounded-full text-xl font-bold hover:shadow-2xl transform hover:scale-105 transition-all">
                        <i class="fab fa-whatsapp mr-2"></i>
                        CHAT SEKARANG & DAPATKAN BONUS!
                    </a>
                </div>


                <div class="mt-8 flex flex-wrap justify-center gap-4 text-white text-sm">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle mr-2"></i>
                        <span>Gratis Konsultasi</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-check-circle mr-2"></i>
                        <span>Bonus Materi Promosi</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-check-circle mr-2"></i>
                        <span>Support 24/7</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8 mb-8">
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <span class="text-2xl font-bold">LAMONTE</span>
                    </div>
                    <p class="text-gray-400 text-sm mb-4">
                        Lamonte Hadir sebagai mitra terpercaya dalam bisnis pakaian anak & bayi. Koleksi produk trendi, harga kompetitif, 
                        dan peluang besar bagi reseller siap mendukung pertumbuhan bisnis Anda. 
                        Bersama Lamonte, raih kesuksesan dan berkembang lebih jauh! #SayItWithLamonte
                    </p>
                    <div class="flex space-x-3">
                        <!-- Instagram -->
                        <a href="https://www.instagram.com/lamonte.id/#" target="_blank" 
                        class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-amber-600 transition-colors">
                            <i class="fab fa-instagram"></i>
                        </a>

                        <!-- Website -->
                        <a href="https://lamonte.id/" target="_blank" 
                        class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-amber-600 transition-colors">
                            <i class="fas fa-globe"></i>
                        </a>

                        <!-- TikTok -->
                        <a href="https://www.tiktok.com/@lamonteid" target="_blank" 
                        class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-amber-600 transition-colors">
                            <i class="fab fa-tiktok"></i>
                        </a>

                        <!-- YouTube -->
                        <a href="https://www.youtube.com/@LamonteID" target="_blank" 
                        class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-amber-600 transition-colors">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>
                
                <div>
                    <h3 class="font-bold mb-4">Paket Usaha</h3>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li><a href="#paket-usaha" class="hover:text-amber-400 transition-colors">Paket Starter 650K</a></li>
                        <li><a href="#paket-usaha" class="hover:text-amber-400 transition-colors">Paket Mini 3.5JT</a></li>
                        <li><a href="#paket-usaha" class="hover:text-amber-400 transition-colors">Paket Buka Toko 12.5JT</a></li>
                        <li><a href="#paket-usaha" class="hover:text-amber-400 transition-colors">Paket Premium 25JT</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="font-bold mb-4">Navigasi</h3>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li><a href="#paket-usaha" class="hover:text-amber-400 transition-colors">Paket Usaha</a></li>
                        <li><a href="#keuntungan" class="hover:text-amber-400 transition-colors">Keuntungan</a></li>
                        <li><a href="#cara-kerja" class="hover:text-amber-400 transition-colors">Cara Kerja</a></li>
                        <li><a href="#testimoni" class="hover:text-amber-400 transition-colors">Testimoni</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="font-bold mb-4">Hubungi Kami</h3>
                    <div class="space-y-3 text-gray-400 text-sm mb-4">
                        <a href="https://maps.google.com/maps?q=-6.390372276306152%2C106.79654693603516&z=17&hl=id" 
                        target="_blank" 
                        class="flex items-start hover:text-amber-400 transition-colors">
                            <i class="fas fa-map-marker-alt mt-1 mr-2 text-amber-400"></i>
                            <span>JQ5W+VJ3 Mampang, Kota Depok, Jawa Barat</span>
                        </a>
                        <div class="flex items-center">
                            <i class="fas fa-phone mt-1 mr-2 text-amber-400"></i>
                            <span>+62 811-1189-921</span>
                        </div>
                        <a href="https://info.lamonte.id/" target="_blank" 
                            class="flex items-center hover:text-amber-400 transition-colors">
                            <i class="fas fa-envelope mt-1 mr-2 text-amber-400"></i>
                            <span>info@lamonte.id</span>
                        </a>
                    </div>
                    <a href="https://wa.me/628111189921" target="_blank" 
                        class="inline-block btn-glow bg-gradient-to-r from-green-500 to-green-600 text-white px-6 py-2 rounded-full text-sm hover:shadow-xl transition-all">
                        <i class="fab fa-whatsapp mr-2"></i>
                        Chat WhatsApp
                    </a>
                </div>
            </div>
            
            <div class="border-t border-gray-800 pt-8 text-center text-gray-400 text-sm">
                <p>© 2025 Lamonte - Supplier Baju Anak Terpercaya #1 Di Indonesia. All Rights Reserved.</p>
                <p class="mt-2 text-xs">Harga dan promo dapat berubah sewaktu-waktu. Hubungi kami untuk info terbaru.</p>
            </div>
        </div>
    </footer>

    <!-- Floating WhatsApp Button -->
    <a href="https://wa.me/628111189921?text=Halo%20Lamonte,%20saya%20tertarik%20dengan%20Paket%20Usaha%20Baju%20Anak!" target="_blank" 
    class="fixed bottom-4 right-4 md:bottom-8 md:right-8 w-16 h-16 bg-gradient-to-br from-green-500 to-green-600 rounded-full flex items-center justify-center text-white text-2xl shadow-2xl hover:shadow-3xl transform hover:scale-110 transition-all z-50 animate-pulse-custom">
        <span>📞</span>
        <span class="absolute -top-2 -right-2 w-6 h-6 bg-red-500 rounded-full flex items-center justify-center text-xs font-bold">1</span>
    </a>

    <!-- Scroll to Top Button -->
    <button id="scrollTop" class="hidden fixed bottom-4 left-4 md:bottom-8 md:left-8 w-12 h-12 bg-gradient-to-br from-amber-500 to-orange-600 rounded-full flex items-center justify-center text-white shadow-xl hover:shadow-2xl transform hover:scale-110 transition-all z-50">
        <span class="text-xl">⬆️</span>
    </button>

    <script>
        // Mobile Menu Toggle
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        const menuIcon = document.getElementById('menuIcon');
        const closeIcon = document.getElementById('closeIcon');
        
        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
            menuIcon.classList.toggle('hidden');
            closeIcon.classList.toggle('hidden');
        });
        
        // Close mobile menu when clicking on a link
        const mobileMenuLinks = mobileMenu.querySelectorAll('a');
        mobileMenuLinks.forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
                menuIcon.classList.remove('hidden');
                closeIcon.classList.add('hidden');
            });
        });
        
        // Close mobile menu when clicking outside
        document.addEventListener('click', (e) => {
            if (!mobileMenuBtn.contains(e.target) && !mobileMenu.contains(e.target)) {
                mobileMenu.classList.add('hidden');
                menuIcon.classList.remove('hidden');
                closeIcon.classList.add('hidden');
            }
        });
    
        // Scroll to Top functionality
        const scrollTopBtn = document.getElementById('scrollTop');
        
        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                scrollTopBtn.classList.remove('hidden');
            } else {
                scrollTopBtn.classList.add('hidden');
            }
        });
        
        scrollTopBtn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });

        // FAQ Accordion
        const faqButtons = document.querySelectorAll('.faq-button');
        faqButtons.forEach(button => {
            button.addEventListener('click', () => {
                const content = button.nextElementSibling;
                const icon = button.querySelector('i');
                
                // Toggle content
                content.classList.toggle('hidden');
                
                // Rotate icon
                if (content.classList.contains('hidden')) {
                    icon.style.transform = 'rotate(0deg)';
                } else {
                    icon.style.transform = 'rotate(180deg)';
                }
            });
        });

        // Simple countdown timer (for demo purposes)
        function updateCountdown() {
            const hours = document.querySelectorAll('.text-3xl')[0];
            const minutes = document.querySelectorAll('.text-3xl')[2];
            const seconds = document.querySelectorAll('.text-3xl')[4];
            
            let h = parseInt(hours.textContent);
            let m = parseInt(minutes.textContent);
            let s = parseInt(seconds.textContent);
            
            s--;
            if (s < 0) {
                s = 59;
                m--;
                if (m < 0) {
                    m = 59;
                    h--;
                    if (h < 0) {
                        h = 23;
                    }
                }
            }
            
            hours.textContent = h.toString().padStart(2, '0');
            minutes.textContent = m.toString().padStart(2, '0');
            seconds.textContent = s.toString().padStart(2, '0');
        }
        
        setInterval(updateCountdown, 1000);

        // Intersection Observer for fade-in animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -100px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-fadeInUp');
                }
            });
        }, observerOptions);

        // Observe all sections
        document.querySelectorAll('section').forEach(section => {
            observer.observe(section);
        });
    </script>
</body>
</html>