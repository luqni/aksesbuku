<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'AksesBuku') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased bg-paper text-charcoal font-sans min-h-screen flex flex-col">
        
        <!-- Navbar -->
        <nav class="w-full py-6 px-6 sm:px-12 flex justify-between items-center max-w-7xl mx-auto">
            <div class="text-2xl font-bold font-serif text-primary tracking-tight">AksesBuku</div>
            <div class="space-x-4">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="font-bold text-sm text-primary hover:text-secondary transition">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="font-bold text-sm text-primary hover:text-secondary transition">Log in</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-4 py-2 bg-secondary text-white rounded-xl text-sm font-bold shadow-lg shadow-[#E2725B]/20 hover:bg-[#D1604B] transition">Get Started</a>
                        @endif
                    @endauth
                @endif
            </div>
        </nav>

        <!-- Hero Section -->
        <main class="flex-grow flex items-center justify-center px-6">
            <div class="max-w-4xl mx-auto text-center">
                <div class="inline-flex items-center px-3 py-1 rounded-full bg-[#E8F5E9] text-primary text-xs font-bold uppercase tracking-widest mb-6 border border-[#C8E6C9]">
                    Eco-Friendly Book Swapping
                </div>
                
                <h1 class="text-5xl sm:text-7xl font-bold font-serif text-primary mb-6 leading-tight">
                    Tukar Buku,<br>
                    <span class="text-secondary italic">Perpanjang Cerita.</span>
                </h1>
                
                <p class="text-lg sm:text-xl text-gray-600 mb-10 max-w-2xl mx-auto leading-relaxed">
                    Bergabunglah dengan komunitas pembaca yang peduli lingkungan. Hemat biaya dan kurangi limbah kertas dengan menukar buku bekasmu.
                </p>
                
                <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                    <a href="{{ route('register') }}" class="px-8 py-4 bg-primary text-white rounded-2xl text-lg font-bold shadow-xl shadow-[#2D5A27]/20 hover:bg-[#1E3E1B] transition hover:-translate-y-1 transform duration-300 w-full sm:w-auto">
                        Mulai Bertukar Sekarang
                    </a>
                    <a href="#how-it-works" class="px-8 py-4 bg-white border border-[#E5E5E0] text-gray-600 rounded-2xl text-lg font-bold hover:bg-[#F9F9F7] transition w-full sm:w-auto">
                        Pelajari Caranya
                    </a>
                </div>

                <!-- Decorative Elements -->
                <div class="mt-16 grid grid-cols-3 gap-4 opacity-50 grayscale hover:grayscale-0 transition duration-500">
                    <div class="h-32 bg-gray-200 rounded-2xl rotate-[-6deg] translate-y-4 shadow-md bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1544947950-fa07a98d237f?q=80&w=800&auto=format&fit=crop')"></div>
                    <div class="h-32 bg-gray-200 rounded-2xl z-10 shadow-lg bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1512820790803-83ca734da794?q=80&w=800&auto=format&fit=crop')"></div>
                    <div class="h-32 bg-gray-200 rounded-2xl rotate-[6deg] translate-y-4 shadow-md bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1524578271613-d550eacf6090?q=80&w=800&auto=format&fit=crop')"></div>
                </div>
            </div>
        </main>

        <footer class="py-8 text-center text-sm text-gray-400 font-medium">
            &copy; {{ date('Y') }} AksesBuku. Built for Sustainability.
        </footer>
    </body>
</html>
