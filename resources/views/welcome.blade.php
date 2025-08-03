<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Samudra Fest 2025</title>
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
                        'wave': 'wave 3s ease-in-out infinite',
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

        @keyframes wave {
            0%, 100% { transform: translateX(0) rotate(0deg); }
            25% { transform: translateX(5px) rotate(1deg); }
            75% { transform: translateX(-5px) rotate(-1deg); }
        }

        .bg-gradient-hero {
            background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 50%, #0ea5e9 100%);
        }

        .bg-gradient-primary {
            background: linear-gradient(135deg, #0ea5e9 0%, #0369a1 50%, #1e3a8a 100%);
        }

        .text-gradient {
            background: linear-gradient(135deg, #0ea5e9 0%, #0c4a6e 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .glass-effect {
            backdrop-filter: blur(20px);
            background: rgba(15, 23, 42, 0.8);
        }

        .hidden { display: none; }
    </style>
</head>
<body class="bg-slate-900 text-white">
     @include('layouts.header')

    <div id="mainContent">
        <!-- Hero Section -->
      <section id="beranda" class="min-h-screen flex items-center justify-center relative overflow-hidden">
    <!-- Background video -->
  <video id="bg-video" autoplay muted playsinline class="absolute inset-0 w-full h-full object-cover z-0">
        <source src="/images/header.mp4" type="video/mp4">
    </video>

    <!-- Overlay biar teks tetap terbaca -->
    <div class="absolute inset-0 bg-black/50 z-0"></div>

    <!-- Konten -->
    <div class="max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8 relative z-10">
        <h1 class="text-5xl md:text-7xl font-bold mb-6 animate-fade-in-up">
            <span class="text-white">Samudra Fest</span> 2025
        </h1>
        <p class="text-xl md:text-2xl text-gray-300 mb-8 max-w-3xl mx-auto animate-fade-in-up-delay">
            Festival terbesar di Indonesia dengan konser musik, turnamen e-sport, dan acara lainnya.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center animate-fade-in-up-delay-2">
            <button onclick="showRegister()" class="bg-gradient-primary text-white px-8 py-4 rounded-full text-lg font-semibold hover:shadow-xl hover:shadow-blue-500/25 transform hover:-translate-y-1 transition-all duration-300">
                Daftar Sekarang
            </button>
            <button onclick="scrollToEvents()" class="border-2 border-blue-400 text-blue-400 px-8 py-4 rounded-full text-lg font-semibold hover:bg-blue-400 hover:text-white transform hover:-translate-y-1 transition-all duration-300">
                Lihat Events
            </button>
        </div>
    </div>
</section>

        <!-- Events Section -->
     <section id="events" class="py-20 bg-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex gap-8">
            <!-- Left Image -->
            <div class="w-1/2">
                <img src="{{ asset('images/concert.jpg') }}" alt="Gambar Konser" class="w-full h-[500px] object-cover rounded-2xl shadow-2xl shadow-blue-500/20">
            </div>

            <!-- Right Content -->
            <div class="w-1/2 flex flex-col justify-center space-y-6">
                <h2 class="text-4xl font-bold animate-fade-in-up">
                    Rasakan euforia konser spektakuler di Samudra Fest!
                </h2>
                <p class="text-xl text-gray-300 leading-relaxed animate-fade-in-up-delay">
                    Dari senja hingga malam, panggung Samudra Fest akan dipenuhi sorak penonton, dentuman musik, dan cahaya yang menari.
                </p>
            </div>
        </div>
    </div>
</section>

        <!-- Tournament Section -->
       <section id="tournament" class="py-20 bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex gap-8">
            <!-- Left Image -->
            <div class="w-1/2">
                <div class="relative h-[600px]">
                    <img src="{{ asset('images/E-sports2.jpg') }}" alt="E-Sports Tournament" class="w-full h-full object-cover rounded-2xl shadow-2xl shadow-purple-500/20">
                    <img src="{{ asset('images/E-sports.jpg') }}" alt="E-Sports Tournament 2" class="absolute -bottom-4 -right-4 w-48 h-48 object-cover rounded-xl border-4 border-gray-900 shadow-xl">
                    <img src="{{ asset('images/E-sports3.jpg') }}" alt="E-Sports Tournament 2" class="absolute -bottom-4 -left-4 w-48 h-48 object-cover rounded-xl border-4 border-gray-900 shadow-xl">

                </div>
            </div>

            <!-- Right Content -->
            <div class="w-1/2 flex flex-col justify-center space-y-6">
                <h2 class="text-4xl font-bold animate-fade-in-up">
                    Turnamen E-Sport terbesar dengan hadiah fantastis!
                </h2>
                <p class="text-xl text-gray-300 leading-relaxed animate-fade-in-up-delay">
                    Tunjukkan skillmu dalam berbagai game populer seperti Mobile Legends, PUBG Mobile, dan Free Fire. Raih hadiah total puluhan juta rupiah!
                </p>
            </div>
        </div>
    </div>
</section>

        <!-- Bazaar Section -->
        <section id="bazaar" class="py-20 bg-gray-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-bold mb-4">Bazaar Kreatif</h2>
                    <p class="text-xl text-gray-400 max-w-2xl mx-auto">
                        Temukan produk unik dari UMKM dan kreator lokal terbaik
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="bg-gray-900/50 p-6 rounded-2xl border border-gray-700 hover:border-blue-400/50 transition-all duration-300">
                        <div class="text-4xl mb-4">👕</div>
                        <h3 class="text-xl font-semibold mb-2">Fashion & Apparel</h3>
                        <p class="text-gray-400">Pakaian dan aksesoris trendy</p>
                    </div>
                    <div class="bg-gray-900/50 p-6 rounded-2xl border border-gray-700 hover:border-blue-400/50 transition-all duration-300">
                        <div class="text-4xl mb-4">🍜</div>
                        <h3 class="text-xl font-semibold mb-2">Kuliner Nusantara</h3>
                        <p class="text-gray-400">Makanan dan minuman tradisional</p>
                    </div>
                    <div class="bg-gray-900/50 p-6 rounded-2xl border border-gray-700 hover:border-blue-400/50 transition-all duration-300">
                        <div class="text-4xl mb-4">🎨</div>
                        <h3 class="text-xl font-semibold mb-2">Seni & Kerajinan</h3>
                        <p class="text-gray-400">Karya seni dan handicraft</p>
                    </div>
                    <div class="bg-gray-900/50 p-6 rounded-2xl border border-gray-700 hover:border-blue-400/50 transition-all duration-300">
                        <div class="text-4xl mb-4">📱</div>
                        <h3 class="text-xl font-semibold mb-2">Tech & Gadget</h3>
                        <p class="text-gray-400">Teknologi dan merchandise</p>
                    </div>
                </div>
            </div>
        </section>
<section id="faq" class="py-20 bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold mb-4">FAQ</h2>
            <p class="text-xl text-gray-400 max-w-2xl mx-auto">
                Pertanyaan yang sering ditanyakan seputar Samudra Fest
            </p>
        </div>

        <div class="grid md:grid-cols-2 gap-6 max-w-6xl mx-auto">
            <!-- FAQ Items -->
            <div class="space-y-4">
                <!-- FAQ Item 1 -->
                <div class="bg-gray-800/50 border border-gray-700 rounded-2xl overflow-hidden hover:border-blue-400/50 transition-all duration-300">
                    <button class="faq-btn w-full p-6 text-left flex justify-between items-center">
                        <h3 class="text-xl font-semibold">📅 Kapan Samudra Fest diselenggarakan?</h3>
                        <svg class="w-6 h-6 transform transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div class="faq-answer hidden px-6 pb-6">
                        <p class="text-gray-400">Samudra Fest akan diselenggarakan pada tanggal 24-26 Desember 2025 di Jakarta Convention Center.</p>
                    </div>
                </div>

                <!-- FAQ Item 2 -->
                <div class="bg-gray-800/50 border border-gray-700 rounded-2xl overflow-hidden hover:border-blue-400/50 transition-all duration-300">
                    <button class="faq-btn w-full p-6 text-left flex justify-between items-center">
                        <h3 class="text-xl font-semibold">🎫 Bagaimana cara membeli tiket?</h3>
                        <svg class="w-6 h-6 transform transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div class="faq-answer hidden px-6 pb-6">
                        <p class="text-gray-400">Tiket dapat dibeli secara online melalui website ini setelah melakukan registrasi akun. Pembayaran dapat dilakukan melalui berbagai metode pembayaran digital.</p>
                    </div>
                </div>

                <!-- FAQ Item 3 -->
                <div class="bg-gray-800/50 border border-gray-700 rounded-2xl overflow-hidden hover:border-blue-400/50 transition-all duration-300">
                    <button class="faq-btn w-full p-6 text-left flex justify-between items-center">
                        <h3 class="text-xl font-semibold">🎮 Bagaimana cara mendaftar turnamen?</h3>
                        <svg class="w-6 h-6 transform transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div class="faq-answer hidden px-6 pb-6">
                        <p class="text-gray-400">Untuk mendaftar turnamen, Anda perlu memiliki akun terlebih dahulu. Setelah login, pilih turnamen yang diinginkan dan ikuti prosedur pendaftaran yang tersedia.</p>
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                <!-- FAQ Item 4 -->
                <div class="bg-gray-800/50 border border-gray-700 rounded-2xl overflow-hidden hover:border-blue-400/50 transition-all duration-300">
                    <button class="faq-btn w-full p-6 text-left flex justify-between items-center">
                        <h3 class="text-xl font-semibold">💰 Apakah ada pengembalian dana untuk tiket?</h3>
                        <svg class="w-6 h-6 transform transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div class="faq-answer hidden px-6 pb-6">
                        <p class="text-gray-400">Tiket yang sudah dibeli tidak dapat dikembalikan atau diuangkan, tetapi dapat dialihkan ke orang lain dengan pemberitahuan kepada panitia minimal 7 hari sebelum acara.</p>
                    </div>
                </div>

                <!-- FAQ Item 5 -->
                <div class="bg-gray-800/50 border border-gray-700 rounded-2xl overflow-hidden hover:border-blue-400/50 transition-all duration-300">
                    <button class="faq-btn w-full p-6 text-left flex justify-between items-center">
                        <h3 class="text-xl font-semibold">🎪 Apakah bisa mendaftar sebagai tenant bazaar?</h3>
                        <svg class="w-6 h-6 transform transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div class="faq-answer hidden px-6 pb-6">
                        <p class="text-gray-400">Ya, pendaftaran tenant bazaar akan dibuka 3 bulan sebelum acara. Informasi lengkap akan diumumkan melalui website dan media sosial kami.</p>
                    </div>
                </div>

                <!-- FAQ Item 6 -->
                <div class="bg-gray-800/50 border border-gray-700 rounded-2xl overflow-hidden hover:border-blue-400/50 transition-all duration-300">
                    <button class="faq-btn w-full p-6 text-left flex justify-between items-center">
                        <h3 class="text-xl font-semibold">🚗 Apakah tersedia tempat parkir?</h3>
                        <svg class="w-6 h-6 transform transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div class="faq-answer hidden px-6 pb-6">
                        <p class="text-gray-400">Ya, tersedia area parkir yang luas di Jakarta Convention Center dengan tarif parkir sesuai ketentuan venue.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
        <!-- Stats Section -->
        <section class="py-20 bg-gradient-primary">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                    <div class="transform hover:scale-105 transition-transform duration-300">
                        <h3 class="text-4xl md:text-5xl font-bold mb-2">50+</h3>
                        <p class="text-lg text-blue-100">Artis & Performer</p>
                    </div>
                    <div class="transform hover:scale-105 transition-transform duration-300">
                        <h3 class="text-4xl md:text-5xl font-bold mb-2">15</h3>
                        <p class="text-lg text-blue-100">Game Tournament</p>
                    </div>
                    <div class="transform hover:scale-105 transition-transform duration-300">
                        <h3 class="text-4xl md:text-5xl font-bold mb-2">200+</h3>
                        <p class="text-lg text-blue-100">Booth Bazaar</p>
                    </div>
                    <div class="transform hover:scale-105 transition-transform duration-300">
                        <h3 class="text-4xl md:text-5xl font-bold mb-2">3</h3>
                        <p class="text-lg text-blue-100">Hari Kemeriahan</p>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 border-t border-gray-700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-2xl font-bold text-gradient mb-4"> Samudra Fest</h3>
                    <p class="text-gray-400 mb-4">
                        Festival terbesar di Indonesia yang memadukan musik, gaming, dan kreativitas dalam satu gelombang keseruan tak terlupakan.
                    </p>
                </div>

                <div>
                    <h4 class="font-semibold mb-4">Events</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#events" class="hover:text-blue-400 transition-colors">Konser Musik</a></li>
                        <li><a href="#tournament" class="hover:text-blue-400 transition-colors">Turnamen E-Sport</a></li>
                        <li><a href="#bazaar" class="hover:text-blue-400 transition-colors">Bazaar Kreatif</a></li>
                        <li><a href="#" class="hover:text-blue-400 transition-colors">Workshop</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-semibold mb-4">Informasi</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-blue-400 transition-colors">Tentang Kami</a></li>
                        <li><a href="#" class="hover:text-blue-400 transition-colors">Lokasi</a></li>
                        <li><a href="#" class="hover:text-blue-400 transition-colors">FAQ</a></li>
                        <li><a href="#" class="hover:text-blue-400 transition-colors">Syarat & Ketentuan</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-semibold mb-4">Kontak</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li>📧 info@samudrafest.com</li>
                        <li>📱 +62 812-3456-7890</li>
                        <li>📍 Jakarta Convention Center</li>
                        <li>🕒 24-26 Desember 2025</li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-700 pt-8 mt-8 text-center text-gray-400">
                <p>&copy; 2025 Samudra Fest. Semua hak dilindungi. </p>
            </div>
        </div>
    </footer>
<script>
(function(){if(!window.chatbase||window.chatbase("getState")!=="initialized"){window.chatbase=(...arguments)=>{if(!window.chatbase.q){window.chatbase.q=[]}window.chatbase.q.push(arguments)};window.chatbase=new Proxy(window.chatbase,{get(target,prop){if(prop==="q"){return target.q}return(...args)=>target(prop,...args)}})}const onLoad=function(){const script=document.createElement("script");script.src="https://www.chatbase.co/embed.min.js";script.id="czx1RGW26BoE35yXm7dAe";script.domain="www.chatbase.co";document.body.appendChild(script)};if(document.readyState==="complete"){onLoad()}else{window.addEventListener("load",onLoad)}})();
</script>
    <script>
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    // If we're in dashboard, go back to main content first
                    if (!document.getElementById('dashboardContent').classList.contains('hidden')) {
                        goToHome();
                        setTimeout(() => {
                            target.scrollIntoView({
                                behavior: 'smooth',
                                block: 'start'
                            });
                        }, 100);
                    } else {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                }
            });
        });

        // Floating header effects on scroll
        window.addEventListener('scroll', () => {
            const header = document.getElementById('floating-header');
            const nav = header.querySelector('nav');

            if (window.scrollY > 100) {
                nav.classList.add('bg-gray-900/95', 'py-2');
                nav.classList.remove('py-3');
                header.classList.add('scale-95');
            } else {
                nav.classList.remove('bg-gray-900/95', 'py-2');
                nav.classList.add('py-3');
                header.classList.remove('scale-95');
            }
        });

        // Mobile menu toggle
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');

        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        // Close mobile menu when clicking on a link
        document.querySelectorAll('#mobile-menu a').forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
            });
        });

        // Close mobile menu when clicking outside
        document.addEventListener('click', (e) => {
            if (!mobileMenuBtn.contains(e.target) && !mobileMenu.contains(e.target)) {
                mobileMenu.classList.add('hidden');
            }
        });

        // Add FAQ dropdown functionality
document.querySelectorAll('.faq-btn').forEach(button => {
    button.addEventListener('click', () => {
        const answer = button.nextElementSibling;
        const arrow = button.querySelector('svg');

        // Close other answers
        document.querySelectorAll('.faq-answer').forEach(item => {
            if (item !== answer && item.classList.contains('!block')) {
                item.classList.remove('!block');
                item.previousElementSibling.querySelector('svg').classList.remove('rotate-180');
            }
        });

        // Toggle current answer
        answer.classList.toggle('!block');
        arrow.classList.toggle('rotate-180');
    });
});

 const videoElement = document.getElementById('bg-video');
    const videoSources = [
        '/images/header.mp4',
        '/images/header2.mp4'
    ];
    let currentVideo = 0;

    videoElement.addEventListener('ended', () => {
        currentVideo++;
        if (currentVideo >= videoSources.length) {
            currentVideo = 0; // Ulang dari awal (loop)
        }
        videoElement.src = videoSources[currentVideo];
        videoElement.load();
        videoElement.play();
    });
    </script>
</body>
</html>

