<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventKita - Solusi Event Management Profesional</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    animation: {
                        'fade-in-up': 'fadeInUp 1s ease-out',
                        'fade-in-up-delay': 'fadeInUp 1s ease-out 0.2s both',
                        'fade-in-up-delay-2': 'fadeInUp 1s ease-out 0.4s both',
                        'float': 'float 6s ease-in-out infinite',
                        'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                    }
                }
            }
        }
    </script>
    <style>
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

        @keyframes float {
            0%, 100% {
                transform: translateY(0px) rotate(0deg);
                opacity: 0.7;
            }
            50% {
                transform: translateY(-20px) rotate(180deg);
                opacity: 1;
            }
        }

        .bg-gradient-hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #334155 100%);
        }

        .bg-gradient-primary {
            background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
        }

        .text-gradient {
            background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
    </style>
</head>
<body class="bg-gray-900 text-white">
    <!-- Header -->
    <header class="fixed top-0 w-full bg-gray-900/95 backdrop-blur-sm border-b border-gray-800 z-50">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex-shrink-0">
                    <h1 class="text-2xl font-bold text-gradient">EventKita</h1>
                </div>

                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-8">
                        <a href="#beranda" class="text-gray-300 hover:text-blue-400 transition-colors duration-300">Beranda</a>
                        <a href="#fitur" class="text-gray-300 hover:text-blue-400 transition-colors duration-300">Fitur</a>
                        <a href="#harga" class="text-gray-300 hover:text-blue-400 transition-colors duration-300">Harga</a>
                        <a href="#kontak" class="text-gray-300 hover:text-blue-400 transition-colors duration-300">Kontak</a>
                    </div>
                </div>

                <div class="flex items-center space-x-4">
                    <button class="bg-gradient-primary text-white px-6 py-2 rounded-full font-semibold hover:shadow-lg hover:shadow-blue-500/25 transform hover:-translate-y-0.5 transition-all duration-300">
                        Mulai Sekarang
                    </button>
                </div>
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section id="beranda" class="min-h-screen bg-gradient-hero flex items-center justify-center relative overflow-hidden">
        <!-- Floating particles -->
        <div class="absolute inset-0">
            <div class="absolute top-1/4 left-1/4 w-2 h-2 bg-blue-400/30 rounded-full animate-float"></div>
            <div class="absolute top-3/4 right-1/4 w-3 h-3 bg-purple-400/30 rounded-full animate-float" style="animation-delay: 2s;"></div>
            <div class="absolute bottom-1/4 left-3/4 w-1.5 h-1.5 bg-blue-300/40 rounded-full animate-float" style="animation-delay: 4s;"></div>
        </div>

        <div class="max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8 relative z-10">
            <h1 class="text-4xl md:text-6xl font-bold mb-6 animate-fade-in-up">
                Wujudkan Event
                <span class="text-gradient">Impianmu</span>
            </h1>
            <p class="text-xl md:text-2xl text-gray-300 mb-8 max-w-3xl mx-auto animate-fade-in-up-delay">
                Dari gathering intim hingga perayaan besar, kami membuat perencanaan event menjadi mudah dengan teknologi canggih dan layanan personal.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center animate-fade-in-up-delay-2">
                <button class="bg-gradient-primary text-white px-8 py-4 rounded-full text-lg font-semibold hover:shadow-xl hover:shadow-blue-500/25 transform hover:-translate-y-1 transition-all duration-300">
                    Mulai Rencanakan
                </button>
                <button class="border-2 border-blue-400 text-blue-400 px-8 py-4 rounded-full text-lg font-semibold hover:bg-blue-400 hover:text-white transform hover:-translate-y-1 transition-all duration-300">
                    Lihat Demo
                </button>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="fitur" class="py-20 bg-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold mb-4">Semua yang Kamu Butuhkan</h2>
                <p class="text-xl text-gray-400 max-w-2xl mx-auto">
                    Tools lengkap untuk mengelola setiap aspek event-mu dengan mudah dan profesional
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="bg-gray-900/50 backdrop-blur-sm p-8 rounded-2xl border border-gray-700 hover:border-blue-400/50 transform hover:-translate-y-2 transition-all duration-300 group">
                    <div class="w-16 h-16 bg-gradient-primary rounded-full flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                        <span class="text-2xl">🎯</span>
                    </div>
                    <h3 class="text-2xl font-semibold mb-4">Perencanaan Cerdas</h3>
                    <p class="text-gray-400 leading-relaxed">
                        Saran bertenaga AI dan workflow otomatis yang menyesuaikan dengan jenis dan skala event untuk efisiensi maksimal.
                    </p>
                </div>

                <!-- Feature 2 -->
                <div class="bg-gray-900/50 backdrop-blur-sm p-8 rounded-2xl border border-gray-700 hover:border-blue-400/50 transform hover:-translate-y-2 transition-all duration-300 group">
                    <div class="w-16 h-16 bg-gradient-primary rounded-full flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                        <span class="text-2xl">👥</span>
                    </div>
                    <h3 class="text-2xl font-semibold mb-4">Manajemen Tamu</h3>
                    <p class="text-gray-400 leading-relaxed">
                        Registrasi mudah, tracking RSVP, dan tools komunikasi personal untuk meningkatkan pengalaman peserta.
                    </p>
                </div>

                <!-- Feature 3 -->
                <div class="bg-gray-900/50 backdrop-blur-sm p-8 rounded-2xl border border-gray-700 hover:border-blue-400/50 transform hover:-translate-y-2 transition-all duration-300 group">
                    <div class="w-16 h-16 bg-gradient-primary rounded-full flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                        <span class="text-2xl">📊</span>
                    </div>
                    <h3 class="text-2xl font-semibold mb-4">Analitik Real-time</h3>
                    <p class="text-gray-400 leading-relaxed">
                        Insight komprehensif dan dashboard live untuk tracking engagement, kehadiran, dan performa event.
                    </p>
                </div>

                <!-- Feature 4 -->
                <div class="bg-gray-900/50 backdrop-blur-sm p-8 rounded-2xl border border-gray-700 hover:border-blue-400/50 transform hover:-translate-y-2 transition-all duration-300 group">
                    <div class="w-16 h-16 bg-gradient-primary rounded-full flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                        <span class="text-2xl">💳</span>
                    </div>
                    <h3 class="text-2xl font-semibold mb-4">Pembayaran Aman</h3>
                    <p class="text-gray-400 leading-relaxed">
                        Payment processing terintegrasi dengan multiple gateway dan invoicing otomatis untuk transaksi mudah.
                    </p>
                </div>

                <!-- Feature 5 -->
                <div class="bg-gray-900/50 backdrop-blur-sm p-8 rounded-2xl border border-gray-700 hover:border-blue-400/50 transform hover:-translate-y-2 transition-all duration-300 group">
                    <div class="w-16 h-16 bg-gradient-primary rounded-full flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                        <span class="text-2xl">📱</span>
                    </div>
                    <h3 class="text-2xl font-semibold mb-4">Aplikasi Mobile</h3>
                    <p class="text-gray-400 leading-relaxed">
                        App mobile untuk organizer dan peserta dengan fitur offline dan push notification real-time.
                    </p>
                </div>

                <!-- Feature 6 -->
                <div class="bg-gray-900/50 backdrop-blur-sm p-8 rounded-2xl border border-gray-700 hover:border-blue-400/50 transform hover:-translate-y-2 transition-all duration-300 group">
                    <div class="w-16 h-16 bg-gradient-primary rounded-full flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                        <span class="text-2xl">🎪</span>
                    </div>
                    <h3 class="text-2xl font-semibold mb-4">Jaringan Vendor</h3>
                    <p class="text-gray-400 leading-relaxed">
                        Akses ke supplier, catering, dan service provider terpercaya dengan booking dan manajemen terintegrasi.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-20 bg-gradient-primary">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div class="transform hover:scale-105 transition-transform duration-300">
                    <h3 class="text-4xl md:text-5xl font-bold mb-2">10K+</h3>
                    <p class="text-lg text-blue-100">Event Terorganisir</p>
                </div>
                <div class="transform hover:scale-105 transition-transform duration-300">
                    <h3 class="text-4xl md:text-5xl font-bold mb-2">500K+</h3>
                    <p class="text-lg text-blue-100">Peserta Puas</p>
                </div>
                <div class="transform hover:scale-105 transition-transform duration-300">
                    <h3 class="text-4xl md:text-5xl font-bold mb-2">98%</h3>
                    <p class="text-lg text-blue-100">Kepuasan Klien</p>
                </div>
                <div class="transform hover:scale-105 transition-transform duration-300">
                    <h3 class="text-4xl md:text-5xl font-bold mb-2">24/7</h3>
                    <p class="text-lg text-blue-100">Support Tersedia</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-20 bg-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold mb-4">Apa Kata Mereka</h2>
                <p class="text-xl text-gray-400">Testimoni dari klien yang telah mempercayakan event mereka kepada kami</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-gray-900/50 p-8 rounded-2xl border border-gray-700">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-gradient-primary rounded-full flex items-center justify-center mr-4">
                            <span class="text-lg font-bold">SA</span>
                        </div>
                        <div>
                            <h4 class="font-semibold">Sari Andini</h4>
                            <p class="text-gray-400 text-sm">CEO Startup Tech</p>
                        </div>
                    </div>
                    <p class="text-gray-300 italic">
                        "EventKita membuat launching produk kami jadi sangat smooth. Tim mereka profesional dan responsif banget!"
                    </p>
                </div>

                <div class="bg-gray-900/50 p-8 rounded-2xl border border-gray-700">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-gradient-primary rounded-full flex items-center justify-center mr-4">
                            <span class="text-lg font-bold">BP</span>
                        </div>
                        <div>
                            <h4 class="font-semibold">Budi Pratama</h4>
                            <p class="text-gray-400 text-sm">Event Organizer</p>
                        </div>
                    </div>
                    <p class="text-gray-300 italic">
                        "Platformnya user-friendly banget dan fitur-fiturnya lengkap. Recommended untuk yang serius di bidang event!"
                    </p>
                </div>

                <div class="bg-gray-900/50 p-8 rounded-2xl border border-gray-700">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-gradient-primary rounded-full flex items-center justify-center mr-4">
                            <span class="text-lg font-bold">LM</span>
                        </div>
                        <div>
                            <h4 class="font-semibold">Lisa Maharani</h4>
                            <p class="text-gray-400 text-sm">Wedding Planner</p>
                        </div>
                    </div>
                    <p class="text-gray-300 italic">
                        "Semua wedding yang saya handle jadi lebih terorganisir. Klien juga senang dengan kemudahan sistemnya."
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gray-900">
        <div class="max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl md:text-5xl font-bold mb-6">
                Siap Ciptakan <span class="text-gradient">Keajaiban?</span>
            </h2>
            <p class="text-xl text-gray-400 mb-8 max-w-2xl mx-auto">
                Bergabunglah dengan ribuan event organizer yang mempercayakan EventKita untuk mewujudkan visi mereka. Mulai trial gratis hari ini.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <button class="bg-gradient-primary text-white px-8 py-4 rounded-full text-lg font-semibold hover:shadow-xl hover:shadow-blue-500/25 transform hover:-translate-y-1 transition-all duration-300">
                    Mulai Trial Gratis
                </button>
                <button class="border-2 border-gray-600 text-gray-300 px-8 py-4 rounded-full text-lg font-semibold hover:border-blue-400 hover:text-blue-400 transform hover:-translate-y-1 transition-all duration-300">
                    Hubungi Sales
                </button>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 border-t border-gray-700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-2xl font-bold text-gradient mb-4">EventKita</h3>
                    <p class="text-gray-400 mb-4">
                        Membuat setiap event menjadi luar biasa melalui teknologi inovatif dan layanan yang exceptional.
                    </p>
                </div>

                <div>
                    <h4 class="font-semibold mb-4">Layanan</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-blue-400 transition-colors">Wedding Planning</a></li>
                        <li><a href="#" class="hover:text-blue-400 transition-colors">Corporate Event</a></li>
                        <li><a href="#" class="hover:text-blue-400 transition-colors">Konser & Festival</a></li>
                        <li><a href="#" class="hover:text-blue-400 transition-colors">Private Party</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-semibold mb-4">Perusahaan</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-blue-400 transition-colors">Tentang Kami</a></li>
                        <li><a href="#" class="hover:text-blue-400 transition-colors">Karir</a></li>
                        <li><a href="#" class="hover:text-blue-400 transition-colors">Press Kit</a></li>
                        <li><a href="#" class="hover:text-blue-400 transition-colors">Blog</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-semibold mb-4">Dukungan</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-blue-400 transition-colors">Help Center</a></li>
                        <li><a href="#" class="hover:text-blue-400 transition-colors">Dokumentasi</a></li>
                        <li><a href="#" class="hover:text-blue-400 transition-colors">Live Chat</a></li>
                        <li><a href="#" class="hover:text-blue-400 transition-colors">Kontak</a></li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-700 pt-8 mt-8 text-center text-gray-400">
                <p>&copy; 2025 EventKita. Semua hak dilindungi.</p>
            </div>
        </div>
    </footer>

    <script>
        // Smooth scrolling for navigation links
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

        // Header background opacity on scroll
        window.addEventListener('scroll', () => {
            const header = document.querySelector('header');
            if (window.scrollY > 100) {
                header.classList.add('bg-gray-900');
                header.classList.remove('bg-gray-900/95');
            } else {
                header.classList.remove('bg-gray-900');
                header.classList.add('bg-gray-900/95');
            }
        });
    </script>
</body>
</html>
