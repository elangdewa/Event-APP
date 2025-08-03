 <header id="floating-header" class="fixed top-4 left-1/2 transform -translate-x-1/2 w-full max-w-6xl mx-auto px-4 z-50 transition-all duration-500">
    <nav class="glass-effect rounded-2xl border border-gray-700/50 shadow-2xl shadow-black/20 px-6 py-3">
        <div class="flex justify-between items-center">
            <div class="flex-shrink-0">
                <h1 class="text-2xl font-bold text-gradient animate-wave">Samudra Fest</h1>
            </div>

            <div class="hidden md:block">
                <div class="flex items-center space-x-8">
                    <a href="#beranda" class="text-gray-300 hover:text-blue-400 transition-colors duration-300 relative group">
                        Beranda
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-gradient-primary transition-all duration-300 group-hover:w-full"></span>
                    </a>
                    <a href="#events" class="text-gray-300 hover:text-blue-400 transition-colors duration-300 relative group">
                        Events
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-gradient-primary transition-all duration-300 group-hover:w-full"></span>
                    </a>
                    <a href="#tournament" class="text-gray-300 hover:text-blue-400 transition-colors duration-300 relative group">
                        Tournament
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-gradient-primary transition-all duration-300 group-hover:w-full"></span>
                    </a>
                    <a href="#bazaar" class="text-gray-300 hover:text-blue-400 transition-colors duration-300 relative group">
                        Bazaar
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-gradient-primary transition-all duration-300 group-hover:w-full"></span>
                    </a>
                </div>
            </div>

            <div class="flex items-center space-x-4">
                @if (Route::has('login'))
                    <div class="flex items-center space-x-4">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="bg-gradient-primary text-white px-6 py-2 rounded-full font-semibold hover:shadow-lg hover:shadow-blue-500/25 transform hover:-translate-y-0.5 transition-all duration-300">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="text-gray-300 hover:text-blue-400 transition-colors">
                                Masuk
                            </a>

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="bg-gradient-primary text-white px-6 py-2 rounded-full font-semibold hover:shadow-lg hover:shadow-blue-500/25 transform hover:-translate-y-0.5 transition-all duration-300">
                                    Daftar
                                </a>
                            @endif
                        @endauth
                    </div>
                @endif

                <!-- Mobile menu button -->
                <button id="mobile-menu-btn" class="md:hidden text-gray-300 hover:text-blue-400 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile menu -->
        <div id="mobile-menu" class="md:hidden hidden mt-4 pt-4 border-t border-gray-700">
            <div class="flex flex-col space-y-3">
                <a href="#beranda" class="text-gray-300 hover:text-blue-400 transition-colors duration-300 py-2">Beranda</a>
                <a href="#events" class="text-gray-300 hover:text-blue-400 transition-colors duration-300 py-2">Events</a>
                <a href="#tournament" class="text-gray-300 hover:text-blue-400 transition-colors duration-300 py-2">Tournament</a>
                <a href="#bazaar" class="text-gray-300 hover:text-blue-400 transition-colors duration-300 py-2">Bazaar</a>
            </div>
        </div>
    </nav>
</header>
