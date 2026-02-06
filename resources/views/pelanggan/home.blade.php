@extends('layouts.app')

@section('title', 'Catering Online - Beranda')

@section('content')
<!-- Modern Hero Section -->
<section class="relative overflow-hidden py-20 md:py-28 bg-gradient-to-br from-gray-50 via-white to-emerald-50">
    <!-- Background Gradient Elements -->
    <div class="absolute top-0 left-0 w-72 h-72 bg-emerald-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob"></div>
    <div class="absolute top-0 right-0 w-72 h-72 bg-teal-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000"></div>
    <div class="absolute -bottom-8 left-20 w-72 h-72 bg-emerald-200 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-4000"></div>

    <div class="container mx-auto px-4 relative z-10">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <!-- Left Content -->
            <div class="animate-fade-in-up">
                <!-- Badge -->
                <div class="inline-flex items-center bg-gradient-to-r from-emerald-500 to-teal-600 text-white px-4 py-2 rounded-full text-sm font-semibold mb-6 shadow-lg">
                    <span class="w-2 h-2 bg-white rounded-full mr-2 animate-pulse"></span>
                    🎉 Special Catering Service
                </div>

                <!-- Main Title -->
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-gray-900 mb-6 leading-tight">
                    <span class="block">Hidangan Lezat untuk</span>
                    <span class="relative inline-block">
                        <span class="text-gradient bg-gradient-to-r from-emerald-500 via-teal-500 to-emerald-600">
                            Momen Spesial Anda
                        </span>
                        <svg class="absolute -bottom-2 left-0 w-full" height="8" viewBox="0 0 200 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M0 4C30 4 60 1 90 4C120 7 150 1 180 4C210 7 240 1 270 4C300 7 330 1 360 4C390 7 420 1 450 4C480 7 510 1 540 4C570 7 600 1 630 4C660 7 690 1 720 4C750 7 780 1 810 4C840 7 870 1 900 4C930 7 960 1 990 4C1020 7 1050 1 1080 4C1110 7 1140 1 1170 4C1200 7 1230 1 1260 4C1290 7 1320 1 1350 4C1380 7 1410 1 1440 4C1470 7 1500 1 1530 4C1560 7 1590 1 1620 4C1650 7 1680 1 1710 4C1740 7 1770 1 1800 4C1830 7 1860 1 1890 4C1920 7 1950 1 1980 4L200 4" stroke="url(#paint0_linear)" stroke-width="4" stroke-linecap="round"/>
                            <defs>
                                <linearGradient id="paint0_linear" x1="0" y1="4" x2="200" y2="4" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#10B981"/>
                                    <stop offset="1" stop-color="#0D9488"/>
                                </linearGradient>
                            </defs>
                        </svg>
                    </span>
                </h1>

                <!-- Description -->
                <p class="text-xl text-gray-600 mb-8 leading-relaxed max-w-2xl">
                    Dari pernikahan hingga acara kantor, kami siap menyajikan hidangan terbaik dengan cita rasa autentik dan pelayanan profesional.
                </p>

                <!-- Stats -->
                <div class="flex flex-wrap gap-6 mb-10">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-white rounded-xl shadow-md flex items-center justify-center mr-4">
                            <i class="fas fa-star text-amber-500 text-xl"></i>
                        </div>
                        <div>
                            <div class="text-2xl font-bold text-gray-900">4.9/5</div>
                            <div class="text-sm text-gray-600">Customer Rating</div>
                        </div>
                    </div>
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-white rounded-xl shadow-md flex items-center justify-center mr-4">
                            <i class="fas fa-calendar-check text-emerald-500 text-xl"></i>
                        </div>
                        <div>
                            <div class="text-2xl font-bold text-gray-900">500+</div>
                            <div class="text-sm text-gray-600">Events Catered</div>
                        </div>
                    </div>
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-white rounded-xl shadow-md flex items-center justify-center mr-4">
                            <i class="fas fa-users text-teal-500 text-xl"></i>
                        </div>
                        <div>
                            <div class="text-2xl font-bold text-gray-900">50+</div>
                            <div class="text-sm text-gray-600">Menu Packages</div>
                        </div>
                    </div>
                </div>

                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('paket') }}"
                       class="group relative bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-600 hover:to-teal-700 text-white px-8 py-4 rounded-xl text-lg font-semibold shadow-lg hover:shadow-2xl transition-all duration-500 overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-r from-emerald-600 to-teal-700 transform -translate-x-full group-hover:translate-x-0 transition-transform duration-1000"></div>
                        <span class="relative flex items-center justify-center">
                            <i class="fas fa-sparkles mr-3 group-hover:rotate-12 transition-transform"></i>
                            Explore Packages
                            <i class="fas fa-arrow-right ml-3 group-hover:translate-x-2 transition-transform"></i>
                        </span>
                    </a>
                </div>

                <!-- Trust Indicators -->
                <div class="mt-10 flex items-center text-sm text-gray-500">
                    <div class="flex -space-x-3 mr-4">
                        <div class="w-8 h-8 rounded-full border-2 border-white bg-gradient-to-r from-emerald-400 to-teal-400"></div>
                        <div class="w-8 h-8 rounded-full border-2 border-white bg-gradient-to-r from-amber-400 to-orange-400"></div>
                        <div class="w-8 h-8 rounded-full border-2 border-white bg-gradient-to-r from-purple-400 to-pink-400"></div>
                        <div class="w-8 h-8 rounded-full border-2 border-white bg-gradient-to-r from-blue-400 to-cyan-400"></div>
                    </div>
                    <span>Trusted by <strong class="text-emerald-600">1000+</strong> satisfied customers</span>
                </div>
            </div>

            <!-- Right Content - Hero Image -->
            <div class="relative animate-fade-in">
                <!-- Main Image Card -->
                <div class="relative rounded-3xl overflow-hidden shadow-2xl group">
                    <div class="aspect-w-16 aspect-h-12 bg-gradient-to-br from-emerald-400 to-teal-500">
                        <div class="absolute inset-0 flex items-center justify-center">
                            <i class="fas fa-utensils text-white text-9xl opacity-20"></i>
                        </div>

                        <!-- Floating Elements -->
                        <div class="absolute top-6 left-6 w-20 h-20 bg-white/10 backdrop-blur-sm rounded-2xl border border-white/20 flex items-center justify-center">
                            <i class="fas fa-medal text-white text-3xl"></i>
                        </div>
                        <div class="absolute top-6 right-6 w-20 h-20 bg-white/10 backdrop-blur-sm rounded-2xl border border-white/20 flex items-center justify-center">
                            <i class="fas fa-clock text-white text-3xl"></i>
                        </div>
                        <div class="absolute bottom-6 left-6 w-20 h-20 bg-white/10 backdrop-blur-sm rounded-2xl border border-white/20 flex items-center justify-center">
                            <i class="fas fa-heart text-white text-3xl"></i>
                        </div>

                        <!-- Animated Food Icons -->
                        <div class="absolute top-1/4 left-1/4 animate-float-delayed">
                            <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-full border border-white/30 flex items-center justify-center">
                                <i class="fas fa-birthday-cake text-white text-2xl"></i>
                            </div>
                        </div>
                        <div class="absolute bottom-1/4 right-1/4 animate-float">
                            <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-full border border-white/30 flex items-center justify-center">
                                <i class="fas fa-wine-glass-alt text-white text-2xl"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Floating Card 1 -->
                    <div class="absolute -bottom-6 -left-6 w-64 bg-white rounded-2xl p-6 shadow-xl animate-slide-up">
                        <div class="flex items-center mb-3">
                            <div class="w-12 h-12 bg-gradient-to-r from-amber-400 to-orange-400 rounded-xl flex items-center justify-center mr-4">
                                <i class="fas fa-crown text-white"></i>
                            </div>
                            <div>
                                <div class="font-bold text-gray-900">Premium Package</div>
                                <div class="text-sm text-gray-600">Most Popular</div>
                            </div>
                        </div>
                        <div class="text-2xl font-bold text-gray-900">Rp 15.000.000</div>
                        <div class="text-sm text-gray-500">Starting from</div>
                    </div>

                    <!-- Floating Card 2 -->
                    <div class="absolute -top-6 -right-6 w-64 bg-white rounded-2xl p-6 shadow-xl animate-slide-up animation-delay-300">
                        <div class="flex items-center mb-3">
                            <div class="w-12 h-12 bg-gradient-to-r from-emerald-400 to-teal-400 rounded-xl flex items-center justify-center mr-4">
                                <i class="fas fa-bolt text-white"></i>
                            </div>
                            <div>
                                <div class="font-bold text-gray-900">Fast Delivery</div>
                                <div class="text-sm text-gray-600">Within 24 Hours</div>
                            </div>
                        </div>
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-check-circle text-emerald-500 mr-2"></i>
                            Real-time tracking available
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scroll Indicator -->

</section>

<!-- Custom Animations CSS -->
<style>
    @keyframes blob {
        0% {
            transform: translate(0px, 0px) scale(1);
        }
        33% {
            transform: translate(30px, -50px) scale(1.1);
        }
        66% {
            transform: translate(-20px, 20px) scale(0.9);
        }
        100% {
            transform: translate(0px, 0px) scale(1);
        }
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes scroll {
        0% {
            transform: translateY(0);
            opacity: 1;
        }
        100% {
            transform: translateY(20px);
            opacity: 0;
        }
    }

    @keyframes float {
        0%, 100% {
            transform: translateY(0);
        }
        50% {
            transform: translateY(-20px);
        }
    }

    .animate-blob {
        animation: blob 7s infinite;
    }

    .animate-fade-in-up {
        animation: fadeInUp 1s ease-out;
    }

    .animate-fade-in {
        animation: fadeInUp 1s ease-out 0.3s both;
    }

    .animate-slide-up {
        animation: slideUp 0.8s ease-out;
    }

    .animate-scroll {
        animation: scroll 2s infinite;
    }

    .animate-float {
        animation: float 6s ease-in-out infinite;
    }

    .animate-float-delayed {
        animation: float 6s ease-in-out infinite 1.5s;
    }

    .animation-delay-300 {
        animation-delay: 0.3s;
    }

    .animation-delay-2000 {
        animation-delay: 2s;
    }

    .animation-delay-4000 {
        animation-delay: 4s;
    }

    .text-gradient {
        background-clip: text;
        -webkit-background-clip: text;
        color: transparent;
        background-size: 200% auto;
        animation: textShine 3s ease-in-out infinite alternate;
    }

    @keyframes textShine {
        from {
            background-position: 0% 50%;
        }
        to {
            background-position: 100% 50%;
        }
    }
</style>

<!-- Features Section -->
<section class="py-12">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Card 1: Chef Berpengalaman -->
            <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-all duration-300 border border-gray-100 hover:border-emerald-200">
                <div class="flex items-start space-x-4">
                    <div class="flex-shrink-0 w-16 h-16 bg-gradient-to-br from-emerald-100 to-emerald-50 rounded-xl flex items-center justify-center">
                        <i class="fas fa-user-chef text-emerald-600 text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Chef Berpengalaman</h3>
                        <p class="text-gray-600 text-sm">Masakan autentik berkualitas</p>
                    </div>
                </div>
            </div>

            <!-- Card 2: Pengiriman Tepat Waktu -->
            <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-all duration-300 border border-gray-100 hover:border-blue-200">
                <div class="flex items-start space-x-4">
                    <div class="flex-shrink-0 w-16 h-16 bg-gradient-to-br from-blue-100 to-blue-50 rounded-xl flex items-center justify-center">
                        <i class="fas fa-clock text-blue-600 text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Pengiriman Tepat Waktu</h3>
                        <p class="text-gray-600 text-sm">Sampai sesuai jadwal</p>
                    </div>
                </div>
            </div>

            <!-- Card 3: Rating 4.9/5 -->
            <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-all duration-300 border border-gray-100 hover:border-amber-200">
                <div class="flex items-start space-x-4">
                    <div class="flex-shrink-0 w-16 h-16 bg-gradient-to-br from-amber-100 to-amber-50 rounded-xl flex items-center justify-center">
                        <i class="fas fa-star text-amber-500 text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Rating 4.9/5</h3>
                        <p class="text-gray-600 text-sm">Kepuasan pelanggan terjamin</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Paket Populer - Modern Design with Equal Height Cards -->
<section class="py-16 bg-gradient-to-b from-gray-50 to-white">
    <div class="container mx-auto px-4">
        <!-- Header Section -->
        <div class="text-center mb-12">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-emerald-500 to-teal-600 rounded-2xl mb-4 shadow-lg">
                <i class="fas fa-crown text-white text-2xl"></i>
            </div>
            <h2 class="text-4xl font-bold text-gray-900 mb-3">Paket <span class="text-gradient bg-gradient-to-r from-emerald-500 to-teal-600">Populer</span></h2>
            <p class="text-gray-600 text-lg max-w-2xl mx-auto">Pilihan terbaik dari berbagai paket catering untuk acara spesial Anda</p>
        </div>

        @if($paketPopuler && $paketPopuler->count() > 0)
            <!-- Grid Container dengan Equal Height -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 auto-rows-fr">
                @foreach($paketPopuler as $paket)
                <!-- Card Container dengan Height Penuh -->
                <div class="group relative flex flex-col h-full">
                    <!-- Gradient Border Effect -->
                    <div class="absolute -inset-0.5 bg-gradient-to-r from-emerald-400 via-teal-400 to-emerald-400 rounded-2xl blur opacity-30 group-hover:opacity-60 transition duration-500"></div>

                    <!-- Card Content - Fleksibel -->
                    <div class="relative bg-white rounded-2xl overflow-hidden shadow-xl hover:shadow-2xl transition-all duration-500 group-hover:scale-[1.02] flex flex-col h-full">

                        <!-- Image Section - Fixed Height -->
                        <div class="relative h-56 overflow-hidden flex-shrink-0">
                            @if($paket->foto1_url && $paket->foto1_url != asset('images/default-paket.jpg'))
                                <img src="{{ $paket->foto1_url }}"
                                     alt="{{ $paket->nama_paket }}"
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-emerald-400 to-teal-500 flex items-center justify-center">
                                    <i class="fas fa-utensils text-white text-6xl opacity-20"></i>
                                </div>
                            @endif

                            <!-- Badge Overlay -->
                            <div class="absolute top-4 left-4">
                                <span class="bg-gradient-to-r from-emerald-500 to-teal-600 text-white text-sm font-bold px-3 py-1.5 rounded-full shadow-lg">
                                    {{ $paket->jenis }}
                                </span>
                            </div>

                            <!-- Category Badge -->
                            <div class="absolute top-4 right-4">
                                <span class="bg-white/90 backdrop-blur-sm text-gray-800 text-xs font-semibold px-2.5 py-1 rounded-full">
                                    {{ $paket->kategori }}
                                </span>
                            </div>

                            <!-- Gradient Overlay -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/20 via-transparent to-transparent"></div>
                        </div>

                        <!-- Content Section - Fleksibel dengan Height Sama -->
                        <div class="p-6 flex flex-col flex-grow">
                            <!-- Title & Description -->
                            <div class="mb-4 flex-grow">
                                <h3 class="text-xl font-bold text-gray-900 mb-2 line-clamp-1">{{ $paket->nama_paket }}</h3>
                                <p class="text-gray-600 text-sm mb-4 line-clamp-2 min-h-[2.5rem]">
                                    {{ Str::limit($paket->deskripsi, 80) }}
                                </p>
                            </div>

                            <!-- Features List - Fixed Height -->
                            <div class="space-y-2.5 mb-4">
                                <div class="flex items-center text-gray-700">
                                    <div class="w-8 h-8 bg-emerald-100 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                                        <i class="fas fa-users text-emerald-600 text-sm"></i>
                                    </div>
                                    <span class="text-sm font-medium truncate">{{ $paket->jumlah_pax }} Porsi</span>
                                </div>

                                @if($paket->jenis == 'Prasmanan')
                                <div class="flex items-center text-gray-700">
                                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                                        <i class="fas fa-bell-concierge text-blue-600 text-sm"></i>
                                    </div>
                                    <span class="text-sm font-medium truncate">Prasmanan Service</span>
                                </div>
                                @endif
                            </div>

                            <!-- Price & Action - Fixed di Bawah -->
                            <div class="pt-4 border-t border-gray-100 mt-auto">
                                <div class="flex items-center justify-between mb-4">
                                    <div class="min-w-0 flex-1">
                                        <div class="text-2xl font-bold text-gray-900 truncate">
                                            Rp {{ number_format($paket->harga_paket, 0, ',', '.') }}
                                        </div>
                                        <div class="text-sm text-gray-500 truncate">Total untuk {{ $paket->jumlah_pax }} pax</div>
                                    </div>

                                    <!-- Per Pax Price -->
                                    <div class="text-right flex-shrink-0 ml-2">
                                        <div class="text-sm text-gray-500">Per pax</div>
                                        <div class="text-lg font-semibold text-emerald-600 whitespace-nowrap">
                                            Rp {{ number_format($paket->harga_paket / $paket->jumlah_pax, 0, ',', '.') }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Action Buttons - Tetap di bawah -->
                                <div class="flex space-x-3">
                                    <a href="{{ route('detail-paket', $paket->id) }}"
                                       class="flex-1 inline-flex items-center justify-center border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium py-2.5 rounded-xl transition-colors duration-300 text-sm group/btn">
                                        <i class="fas fa-eye mr-2 group-hover/btn:text-emerald-600 text-xs"></i>
                                        Detail
                                    </a>

                                    @auth('pelanggan')
                                    <a href="{{ route('pesan', $paket->id) }}"
                                       class="flex-1 bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-600 hover:to-teal-700 text-white font-medium py-2.5 rounded-xl shadow hover:shadow-md transition-all duration-300 text-sm group/btn2">
                                        <i class="fas fa-shopping-cart mr-2 group-hover/btn2:animate-bounce text-xs"></i>
                                        Pesan
                                    </a>
                                    @else
                                    <a href="{{ route('login') }}"
                                       class="flex-1 bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-600 hover:to-teal-700 text-white font-medium py-2.5 rounded-xl shadow hover:shadow-md transition-all duration-300 text-sm group/btn2">
                                        <i class="fas fa-lock mr-2 text-xs"></i>
                                        Login
                                    </a>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- View All Button -->
            <div class="text-center mt-12">
                <a href="{{ route('paket') }}"
                   class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-emerald-50 to-teal-50 text-emerald-700 hover:text-white border border-emerald-200 hover:border-transparent hover:bg-gradient-to-r hover:from-emerald-500 hover:to-teal-600 font-bold rounded-2xl shadow-lg hover:shadow-xl transition-all duration-500 group">
                    <span>Lihat Semua Paket</span>
                    <i class="fas fa-arrow-right ml-3 group-hover:translate-x-2 transition-transform duration-300"></i>
                </a>
            </div>

        @else
            <!-- Empty State -->
            <div class="text-center py-16">
                <div class="w-24 h-24 bg-gradient-to-br from-gray-100 to-gray-200 rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-lg">
                    <i class="fas fa-box-open text-gray-400 text-4xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-3">Belum ada paket tersedia</h3>
                <p class="text-gray-600 max-w-md mx-auto mb-8">Paket catering akan segera tersedia. Silahkan cek kembali nanti.</p>
                <a href="{{ route('contact') }}" class="text-emerald-600 hover:text-emerald-800 font-medium">
                    <i class="fas fa-envelope mr-2"></i>Hubungi kami untuk info lebih lanjut
                </a>
            </div>
        @endif
    </div>
</section>
<!-- Tambahkan CSS untuk Equal Height -->
<style>
    /* Equal Height Cards */
    .auto-rows-fr {
        grid-auto-rows: 1fr;
    }

    /* Truncate untuk teks panjang */
    .line-clamp-1 {
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
    }

    .line-clamp-2 {
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }

    .truncate {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    /* Smooth Transitions */
    .card-transition {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* Gradient Text */
    .text-gradient {
        background-clip: text;
        -webkit-background-clip: text;
        color: transparent;
    }

    /* Consistent Button Heights */
    .btn-equal {
        min-height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
</style>

<!-- CTA Section -->
<section class="py-16">
    <div class="container mx-auto px-4 text-center">
        <div class="max-w-2xl mx-auto">
            <h2 class="text-3xl font-bold text-gray-800 mb-4">Siap Memesan Catering?</h2>
            <p class="text-gray-600 mb-8">
               Hubungi kami sekarang atau langsung pesan melalui website untuk mendapatkan pelayanan terbaik untuk acara Anda.
            </p>

            @auth('pelanggan')
                <a href="{{ route('paket') }}" class="bg-gradient-to-r from-emerald-500 to-teal-600 text-white px-8 py-3 rounded-lg text-lg inline-flex items-center hover:from-emerald-600 hover:to-teal-700">
                    <i class="fas fa-shopping-cart mr-2"></i> Lihat Paket Lainnya
                </a>
            @else
                <div class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-4">
                    <a href="{{ route('register') }}" class="bg-gradient-to-r from-emerald-500 to-teal-600 text-white px-8 py-3 rounded-lg text-lg hover:from-emerald-600 hover:to-teal-700">
                        Daftar Sekarang
                    </a>
                    <a href="{{ route('paket') }}" class="border border-emerald-600 text-emerald-600 hover:bg-emerald-50 px-8 py-3 rounded-lg text-lg">
                        Lihat Paket
                    </a>
                </div>
            @endauth
        </div>
    </div>
</section>
@endsection
