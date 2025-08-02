<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Samudra Fest</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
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
    </style>
</head>
<body class="bg-slate-900">
    <div class="min-h-screen flex">
        <!-- Left: Image with Overlay -->
        <div class="hidden lg:block lg:w-2/3 relative h-screen">
            <div class="absolute inset-0 bg-gradient-to-r from-blue-900/90 to-slate-900/90"></div>
            <img src="{{ asset('images/Login.jpg') }}" alt="Register" class="w-full h-full object-cover">
            <div class="absolute inset-0 flex items-center justify-center">
                <div class="text-white text-center space-y-4 p-8 max-w-2xl">
                    <h2 class="text-4xl md:text-5xl font-bold mb-4">Join Samudra Fest</h2>
                    <p class="text-xl text-blue-100">Be part of the biggest festival in Indonesia. Create unforgettable memories with us!</p>
                </div>
            </div>
        </div>

        <!-- Right: Register Form -->
        <div class="w-full lg:w-1/3 bg-slate-900 flex items-center justify-center p-4 sm:p-8">
            <div class="w-full max-w-md space-y-6">
                <div class="text-center">
                    <h2 class="text-2xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-emerald-400">Create Account</h2>
                    <p class="mt-1 text-sm text-gray-400">Join us today!</p>
                </div>

                <!-- Social Register -->
                <div>
                    <a href="{{ route('auth.google') }}"
                        class="flex items-center justify-center w-full px-4 py-2 border border-gray-700 rounded-lg text-gray-300 hover:bg-gray-800 focus:ring-4 focus:ring-blue-500/20 transition-all">
                        <svg class="w-5 h-5 mr-2" viewBox="0 0 48 48">
                            <path fill="#EA4335" d="M24 9.5c3.5 0 6.4 1.2 8.5 3.2l6.3-6.3C34.7 2.5 29.7 0 24 0 14.8 0 7.1 5.8 3.9 14h8.7c1.4-4.3 5.5-7.5 11.4-7.5z"/>
                            <path fill="#4285F4" d="M46.1 24.5c0-1.4-.1-2.4-.3-3.5H24v7.1h12.4c-.5 3.1-2.4 5.8-5 7.5v6.2h8.1c4.8-4.4 6.6-10.9 6.6-17.3z"/>
                            <path fill="#FBBC05" d="M11.1 28.7c-.5-1.5-.7-3.1-.7-4.7s.3-3.2.7-4.7V13h-8C2.4 16.6 0 20.7 0 24s2.4 7.4 6.1 10.9l8-6.2z"/>
                            <path fill="#34A853" d="M24 48c6.5 0 12-2.1 16-5.8l-8.1-6.2c-2.3 1.5-5.4 2.4-7.9 2.4-5.8 0-10.7-3.9-12.5-9.1H3.9v5.8C7.2 42.2 14.9 48 24 48z"/>
                        </svg>
                        Sign up with Google
                    </a>
                </div>

                <!-- Separator -->
                <div class="relative py-2">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-700"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-2 bg-slate-900 text-gray-400">Or continue with</span>
                    </div>
                </div>

                <!-- Email Register Form -->
                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-300">Full Name</label>
                        <input id="name" name="name" type="text" required autofocus
                            class="mt-1 w-full bg-gray-800 border border-gray-700 text-gray-300 rounded-lg px-3 py-2 focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm"
                            placeholder="Enter your full name">
                        <x-input-error :messages="$errors->get('name')" class="mt-1 text-xs" />
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-300">Email</label>
                        <input id="email" name="email" type="email" required
                            class="mt-1 w-full bg-gray-800 border border-gray-700 text-gray-300 rounded-lg px-3 py-2 focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm"
                            placeholder="Enter your email">
                        <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs" />
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-300">Password</label>
                        <input id="password" name="password" type="password" required
                            class="mt-1 w-full bg-gray-800 border border-gray-700 text-gray-300 rounded-lg px-3 py-2 focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm"
                            placeholder="Create a password">
                        <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs" />
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-300">Confirm Password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required
                            class="mt-1 w-full bg-gray-800 border border-gray-700 text-gray-300 rounded-lg px-3 py-2 focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm"
                            placeholder="Confirm your password">
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1 text-xs" />
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full bg-gradient-primary text-white py-2 rounded-lg font-medium hover:shadow-lg hover:shadow-blue-500/25 focus:ring-4 focus:ring-blue-500/20 transform hover:-translate-y-0.5 transition-all">
                            Create Account
                        </button>
                    </div>
                </form>

                <p class="text-center text-xs text-gray-400 pt-2">
                    Already have an account?
                    <a href="{{ route('login') }}" class="font-medium text-blue-400 hover:text-blue-300">Sign in</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
