<div class="fixed bottom-0 w-full bg-white border-t border-[#E5E5E0] pb-safe z-50 sm:hidden shadow-[0_-5px_10px_rgba(0,0,0,0.02)]">
    <div class="flex justify-around items-center h-16">
        <!-- Home / Feed -->
        <a href="{{ route('dashboard') }}" class="flex flex-col items-center justify-center w-full h-full space-y-1 {{ request()->routeIs('dashboard') ? 'text-primary' : 'text-gray-400' }}">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
            <span class="text-[10px] font-medium font-sans">Beranda</span>
        </a>

        @auth
            <!-- My Books -->
            <a href="{{ route('bookshelf.index') }}" class="flex flex-col items-center justify-center w-full h-full space-y-1 {{ request()->routeIs('bookshelf.*') ? 'text-primary' : 'text-gray-400' }}">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                <span class="text-[10px] font-medium font-sans">Koleksi</span>
            </a>

            <!-- Middle Action Button (Add) -->
            <div class="relative -top-6">
                <a href="{{ route('bookshelf.create') }}" class="flex items-center justify-center w-14 h-14 rounded-full bg-secondary text-white shadow-lg shadow-orange-200 transform transition-transform active:scale-95 ring-4 ring-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                </a>
            </div>

            <!-- Swaps -->
            <a href="{{ route('swaps.index') }}" class="flex flex-col items-center justify-center w-full h-full space-y-1 {{ request()->routeIs('swaps.*') ? 'text-primary' : 'text-gray-400' }}">
                <div class="relative">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                    <!-- Badge for pending incoming requests -->
                    @php
                        $pendingCount = \App\Models\SwapRequest::where('receiver_id', auth()->id())->where('status', 'pending')->count();
                    @endphp
                    @if($pendingCount > 0)
                        <span class="absolute -top-1 -right-2 inline-flex items-center justify-center px-1.5 py-0.5 text-xs font-bold leading-none text-white bg-secondary rounded-full border-2 border-white">{{ $pendingCount }}</span>
                    @endif
                </div>
                <span class="text-[10px] font-medium font-sans">Tukar</span>
            </a>

            <!-- Profile -->
            <a href="{{ route('profile.edit') }}" class="flex flex-col items-center justify-center w-full h-full space-y-1 {{ request()->routeIs('profile.*') ? 'text-primary' : 'text-gray-400' }}">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                <span class="text-[10px] font-medium font-sans">Profil</span>
            </a>
        @else
            <!-- Guest Links -->
            <a href="{{ route('login') }}" class="flex flex-col items-center justify-center w-full h-full space-y-1 text-gray-400 hover:text-primary">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                <span class="text-[10px] font-medium font-sans">Masuk</span>
            </a>
            
            <a href="{{ route('register') }}" class="flex flex-col items-center justify-center w-full h-full space-y-1 text-gray-400 hover:text-primary">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                <span class="text-[10px] font-medium font-sans">Daftar</span>
            </a>
        @endauth
    </div>
</div>
