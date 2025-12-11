<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="{{ asset('logo.png') }}" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css"/>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title>SirajaHosting</title>
</head>
<body>
    <header>  
        <nav class="fixed w-full z-20 top-0 start-0 bg-gradient-to-br from-[#2E4CE6] to-[#975BDB]">
            <div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-4">
                <a href="#" class="flex items-center space-x-3 rtl:space-x-reverse">
                    <img src="{{ asset('logo.png') }}" class="h-10" alt="Flowbite Logo" />
                    <span class="self-center text-xl text-white font-semibold whitespace-nowrap">SirajaHosting</span>
                </a>
                <button data-collapse-toggle="navbar-default" type="button" class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-white rounded-base md:hidden hover:bg-neutral-secondary-soft hover:text-white focus:outline-none focus:ring-2 focus:ring-neutral-tertiary" aria-controls="navbar-default" aria-expanded="false">
                    <span class="sr-only">Open main menu</span>
                    <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="M5 7h14M5 12h14M5 17h14"/></svg>
                </button>
                <div class="hidden w-full md:block md:w-auto" id="navbar-default">
                    <ul class="font-medium flex flex-col p-4 md:p-0 mt-4 md:flex-row md:space-x-8 rtl:space-x-reverse md:mt-0">
                        <li>
                            <a href="#home" class="block py-2 px-3 text-white bg-brand rounded md:bg-transparent md:text-fg-brand md:p-0" aria-current="page">Home</a>
                        </li>
                        <li>
                            <a href="#layanan" class="block py-2 px-3 text-white rounded hover:bg-neutral-tertiary md:hover:bg-transparent md:border-0 md:hover:text-fg-brand md:p-0 md:dark:hover:bg-transparent">Layanan</a>
                        </li>
                        <li>
                            <a href="#kontak" class="block py-2 px-3 text-white rounded hover:bg-neutral-tertiary md:hover:bg-transparent md:border-0 md:hover:text-fg-brand md:p-0 md:dark:hover:bg-transparent">Kontak</a>
                        </li>
                        <li>
                            <div class="rounded-sm">
                                <a href="{{ route('login') }}" class="block py-2 px-3 text-white rounded hover:bg-neutral-tertiary md:hover:bg-transparent md:border-0 md:hover:text-fg-brand md:p-0 md:dark:hover:bg-transparent">Login</a>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main>
        <section id="home" class="mt-18">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6 lg:gap-8 bg-[#304296] p-4 md:p-6 lg:p-8 items-center">
                <div class="text-center md:text-left order-2 md:order-1 md:justify-center">
                    <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl text-white font-bold mb-3 md:mb-4 leading-snug md:leading-tight">Hosting Cepat, Aman, dan Murah. Saatnya Website Kamu Naik Kelas</h1>
                    <p class="text-base sm:text-lg md:text-xl text-white mb-6 md:mb-8">Mulai dari 140.000/bulan, Full Fitur dan Full Power</p>
                    <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 justify-center md:justify-start">
                        <a href="{{ route('login') }}" class="bg-yellow-500 text-white px-4 py-3 sm:px-5 sm:py-3 rounded-lg font-semibold hover:shadow-lg transition-all text-base sm:text-lg text-center">Mulai Sekarang</a>
                        <a href="#layanan" class="bg-gradient-to-br from-[#2E4CE6] to-[#975BDB] text-white px-4 py-3 sm:px-5 sm:py-3 rounded-lg font-semibold hover:shadow-lg transition-all text-base sm:text-lg text-center">Lihat Paket</a>
                    </div>
                </div>
                <div class="flex justify-center md:justify-center order-1 md:order-2 mb-4 md:mb-0">
                    <img src="{{ asset('server.png') }}" 
                        alt="server" 
                        class="w-2/3 sm:w-1/2 md:w-2/3 lg:w-3/4 xl:w-2/5 max-w-xs md:max-w-none h-auto object-contain">
                </div>
            </div>
        </section>

        <section id="layanan" class="mx-5 my-5 mt-20">
            <div class="text-center mb-12">
                <p class="text-4xl font-bold text-gray-800 mb-4">Paket Hosting Terbaik, Harga Terjangkau</p>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">Pilih paket hosting terbaik yang sesuai dengan kebutuhan website anda. Semua paket dilengkapi dengan fitur lengkap dan dukungan pelanggan 24/7.</p>
            </div>

            <div class="flex justify-center items-center gap-10 flex-wrap">
                <div class="w-80 rounded-lg text-center shadow-xl hover:shadow-2xl hover:-translate-y-1 transition-all">
                    <img src="{{ asset('layanan 1.jpg') }}" alt="Starter Package" class="w-full rounded-t-lg h-48 object-cover">
                    <div class="p-10">
                        <h3 class="text-2xl font-bold text-gray-800">Starter</h3>
                        <p class="text-sm text-gray-500 mb-2">Paket 1 Bulan</p>
                        <p class="text-3xl font-bold text-[#304296] mb-4">Rp140.000</p>
                        <ul class="text-left mb-6 space-y-3">
                            <li class="text-gray-600"><i class="fas fa-check-circle text-[#304296] mr-3 text-lg"></i>Domain My.id Gratis</li>
                            <li class="text-gray-600"><i class="fas fa-check-circle text-[#304296] mr-3 text-lg"></i>SSL Certificate Gratis</li>
                            <li class="text-gray-600"><i class="fas fa-check-circle text-[#304296] mr-3 text-lg"></i>Jasa Setup Project</li>
                        </ul>
                        <div class="w-full">
                            <a href="https://wa.me/6281281270889" class="block font-bold cursor-pointer text-white p-3 rounded-lg transition bg-gradient-to-br from-[#2E4CE6] to-[#975BDB]">Pilih Paket</a>
                        </div>
                    </div>
                </div>

                <div class="relative w-80 rounded-xl text-center shadow-xl hover:shadow-2xl hover:-translate-y-1 transition-all">
                    <div class="absolute rounded-xl -top-4 left-1/2 -translate-x-1/2 text-white px-4 py-1 font-bold text-sm z-10 bg-yellow-500">BEST VALUE</div>
                    <img src="{{ asset('layanan 2.jpg') }}" alt="Starter Package" class="w-full rounded-t-lg h-48 object-cover">
                    <div class="p-10">
                        <h3 class="text-2xl font-bold text-gray-800">Pro</h3>
                        <p class="text-sm text-gray-500 mb-2">Paket 2 Bulan</p>
                        <p class="text-3xl font-bold text-[#304296] mb-4">Rp200.000</p>
                        <ul class="text-left mb-6 space-y-3">
                            <li class="text-gray-600"><i class="fas fa-check-circle text-[#304296] mr-3 text-lg"></i>Domain My.id Gratis</li>
                            <li class="text-gray-600"><i class="fas fa-check-circle text-[#304296] mr-3 text-lg"></i>SSL Certificate Gratis</li>
                            <li class="text-gray-600"><i class="fas fa-check-circle text-[#304296] mr-3 text-lg"></i>Priority Support 24/7</li>
                            <li class="text-gray-600"><i class="fas fa-check-circle text-[#304296] mr-3 text-lg"></i>Jasa Setup Project</li>
                        </ul>
                        <div class="w-full">
                            <a href="https://wa.me/6281281270889" class="block font-bold cursor-pointer text-white p-3 rounded-lg transition bg-gradient-to-br from-[#2E4CE6] to-[#975BDB]">Pilih Paket</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="kontak" class="mt-20 mb-20">
            <div class="text-center mb-12 mx-5 my-5">
                <p class="text-4xl font-bold text-gray-800 mb-4">Butuh Bantuan? Chat WhatsApp Kami!</p>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">Tim support kami siap membantu Anda 24/7. Konsultasi gratis untuk memilih paket hosting terbaik sesuai kebutuhan website Anda.</p>
            </div>
            <!-- Main WhatsApp Card -->
            <div class="flex justify-center items-center">
                <div class="relative w-full rounded-xl text-center">
                    <!-- WhatsApp Icon Header -->
                    <div class="pt-12 pb-8 bg-gradient-to-b from-green-100 to-gray-50">
                        <div class="relative inline-block">
                            <div class="w-24 h-24 bg-gradient-to-br from-green-500 to-green-600 rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg">
                                <svg class="w-12 h-12 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347zm-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.76.982.998-3.675-.236-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.9 6.994c-.004 5.45-4.438 9.88-9.888 9.88z"/>
                                </svg>
                            </div>
                            <div class="absolute -top-2 -right-2">
                                <span class="flex h-10 w-10">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-10 w-10 bg-green-500 items-center justify-center">
                                        <span class="text-white font-bold">✓</span>
                                    </span>
                                </span>
                            </div>
                        </div>
                        
                        <h3 class="text-2xl font-bold text-gray-800 mb-2">WhatsApp Support 24/7</h3>
                        <p class="text-gray-600 mb-6 m-5">Kami siap membantu pemilihan paket, migrasi website, dan troubleshooting teknis</p>
                        
                        <!-- WhatsApp Number -->
                        <div class="bg-green-50 rounded-xl p-6 mx-8 mb-8 border border-green-100">
                            <div class="flex flex-col md:flex-row items-center justify-center gap-4">
                                <div class="flex items-center justify-center gap-1">
                                    
                                    <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center shadow-sm">
                                        <svg class="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm-2 14H6v-2h12v2zm0-3H6v-2h12v2zm0-3H6V9h12v3z"/>
                                        </svg>
                                    </div>
                                    <div class="text-left">
                                        <p class="text-sm text-gray-500">Nomor WhatsApp</p>
                                        <p class="text-xl font-bold text-green-700 tracking">0812-8127-0889</p>
                                    </div>
                                </div>
                                
                                <div class="hidden md:block w-px h-12 bg-green-200"></div>
                                
                                <div class="flex justify-start items-center gap-1">
                                    <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center shadow-sm">
                                        <svg class="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/>
                                        </svg>
                                    </div>
                                    <div class="text-left">
                                        <p class="text-sm text-gray-500">Jam Operasional</p>
                                        <p class="text-lg font-semibold text-gray-800">24 Jam / 7 Hari</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- WhatsApp Button -->
                        <a href="https://wa.me/6281281270889"  target="_blank" class="inline-flex items-center p-3 gap-3 font-bold cursor-pointer text-white rounded-lg transition-all duration-300 bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 hover:shadow-lg transform hover:-translate-y-1 text-lg">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347zm-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.76.982.998-3.675-.236-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.9 6.994c-.004 5.45-4.438 9.88-9.888 9.88z"/>
                            </svg>
                            Chat Sekarang
                        </a>
                    </div>
                </div>
            </div>

            <!-- Enhanced Additional Info -->
            <div class="mt-20 text-center mx-5 my-5">
                <div class="mb-10">
                    <h4 class="text-3xl font-bold text-gray-800 mb-4">Mengapa Memilih Layanan Kami?</h4>
                    <p class="text-gray-600 text-lg">Kami memberikan pengalaman terbaik dalam layanan hosting Anda</p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <!-- Feature 1 -->
                    <div class="group bg-white border-2 border-gray-200 rounded-2xl p-8 shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
                        <div class="w-16 h-16 bg-gray-200 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                            <span class="text-white text-2xl">⚡</span>
                        </div>
                        <h5 class="text-xl font-bold text-gray-800 mb-3">Response Super Cepat</h5>
                        <p class="text-gray-600 mb-4 text-left">Tim support kami merespons rata-rata dalam 5 menit untuk memastikan masalah Anda segera teratasi</p>
                    </div>
                    
                    <!-- Feature 2 -->
                    <div class="group bg-white border-2 border-gray-200 rounded-2xl p-8 shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
                        <div class="w-16 h-16 bg-yellow-500 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                            <span class="text-white text-2xl">🎯</span>
                        </div>
                        <h5 class="text-xl font-bold text-gray-800 mb-3">Expert Hosting Solution</h5>
                        <p class="text-gray-600 mb-4 text-left">Konsultasi gratis dengan ahli hosting untuk rekomendasi paket terbaik sesuai kebutuhan website Anda</p>
                    </div>
                    
                    <!-- Feature 3 -->
                    <div class="group bg-white border-2 border-gray-200 rounded-2xl p-8 shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
                        <div class="w-16 h-16 bg-[#975bdb] rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                            <span class="text-white text-2xl">🛡️</span>
                        </div>
                        <h5 class="text-xl font-bold text-gray-800 mb-3">Support Komprehensif</h5>
                        <p class="text-gray-600 mb-4 text-left">Bantuan teknis 24/7 termasuk migrasi website, troubleshooting, optimasi, dan keamanan hosting</p>
                    </div>

                    <!-- Feature 4 -->
                    <div class="group bg-white border-2 border-gray-200 rounded-2xl p-8 shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
                        <div class="w-16 h-16 bg-gradient-to-r from-orange-500 to-yellow-500 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                            <span class="text-white text-2xl">🚀</span>
                        </div>
                        <h5 class="text-xl font-bold text-gray-800 mb-3">Infrastruktur AWS Premium</h5>
                        <p class="text-gray-600 mb-4 text-left">Server kami menggunakan teknologi AWS terbaru untuk kehandalan, kecepatan, dan keamanan tingkat enterprise.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-gradient-to-br from-[#2E4CE6] to-[#975BDB] text-white mt-20">
        <div class="max-w-screen-xl mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <!-- Logo & Company Info -->
                <div class="space-y-4">
                    <div class="flex items-center space-x-3">
                        <img src="{{ asset('logo.png') }}" class="h-10" alt="SirajaHosting Logo" />
                        <span class="self-center text-xl font-semibold whitespace-nowrap">SirajaHosting</span>
                    </div>
                    <p class="text-white/80 text-sm leading-relaxed">
                        Penyedia layanan hosting terpercaya dengan performa maksimal dan support 24/7.
                    </p>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="text-lg font-bold mb-6">Menu Utama</h3>
                    <ul class="space-y-3">
                        <li>
                            <a href="{{ route('index') }}#home" class="text-white/80 hover:text-white transition-colors duration-300 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                                </svg>
                                Home
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('index') }}#layanan" class="text-white/80 hover:text-white transition-colors duration-300 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M7 3a1 1 0 000 2h6a1 1 0 100-2H7zM4 7a1 1 0 011-1h10a1 1 0 110 2H5a1 1 0 01-1-1zM2 11a2 2 0 012-2h12a2 2 0 012 2v4a2 2 0 01-2 2H4a2 2 0 01-2-2v-4z"/>
                                </svg>
                                Layanan Hosting
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('index') }}#kontak" class="text-white/80 hover:text-white transition-colors duration-300 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                                </svg>
                                Kontak & Support
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div>
                    <h3 class="text-lg font-bold mb-6">Kontak Kami</h3>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-white/80 mt-1 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                            </svg>
                            <div>
                                <p class="font-medium">WhatsApp</p>
                                <a href="https://wa.me/6281281270889" target="_blank" 
                                class="text-white/80 hover:text-white transition-colors duration-300 text-sm inline-block hover:scale-105 transform">
                                    +62 812-8127-0889
                                </a>
                            </div>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-white/80 mt-1 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                            </svg>
                            <div>
                                <p class="font-medium">Alamat</p>
                                <p class="text-white/80 text-sm">
                                    Karawang, Indonesia
                                </p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Divider -->
            <div class="border-t border-white/20 my-8"></div>

            <!-- Bottom Bar -->
            <div class="flex justify-center items-center">
                <div class="text-white/70 text-sm text-center md:text-left">
                    © 2025 SirajaHosting. Hak Cipta Dilindungi.
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.js"></script>

</body>
</html>
