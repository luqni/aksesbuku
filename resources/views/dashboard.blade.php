<x-app-layout>
    <div class="py-12 pb-24 sm:pb-12">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Welcome / Hero Section -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-primary font-serif mb-2">
                    @auth
                        Selamat Datang, {{ explode(' ', Auth::user()->name)[0] }}! 👋
                    @else
                        Selamat Datang di AksesBuku! 👋
                    @endauth
                </h1>
                <p class="text-gray-500 text-sm font-medium mb-6">
                    Temukan buku menarik untuk ditukar atau mulai membaca hari ini.
                </p>

                <!-- Search Bar -->
                <div class="relative max-w-lg">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <input type="text" class="block w-full pl-10 pr-3 py-3 border border-[#E5E5E0] rounded-xl leading-5 bg-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary sm:text-sm shadow-soft transition-all" placeholder="Cari judul buku, penulis, atau genre...">
                </div>
            </div>

            <div class="flex items-center justify-between mb-6">
                <h2 class="text-lg font-bold text-charcoal font-serif">
                    Jelajahi Pustaka
                </h2>
                <div class="flex gap-2">
                    <button class="px-3 py-1.5 bg-white border border-[#E5E5E0] rounded-lg text-xs font-bold text-gray-500 shadow-sm">
                        Terbaru
                    </button>
                    <button class="px-3 py-1.5 bg-transparent border border-transparent rounded-lg text-xs font-bold text-gray-400 hover:text-gray-600">
                        Populer
                    </button>
                </div>
            </div>
            
            <div 
                x-data="{
                    feed: [],
                    page: 1,
                    hasMore: {{ $feed->hasMorePages() ? 'true' : 'false' }},
                    loading: false,
                    init() {
                        // Initial load is handled by server-side rendering for SEO/First Paint
                        // We just need to handle subsequent pages
                    },
                    loadMore() {
                        if (this.loading || !this.hasMore) return;
                        this.loading = true;
                        this.page++;
                        
                        fetch(`{{ route('dashboard') }}?page=${this.page}`, {
                            headers: { 'X-Requested-With': 'XMLHttpRequest' }
                        })
                        .then(response => response.text())
                        .then(html => {
                            if (html.trim() === '') {
                                this.hasMore = false;
                            } else {
                                // Append new items to the container
                                const parser = new DOMParser();
                                const doc = parser.parseFromString(html, 'text/html');
                                const newItems = doc.body.innerHTML; 
                                // Alternatively, we can just append the HTML string to a container if we use x-html, 
                                // but x-html replaces content. better to append to DOM.
                                document.getElementById('feed-container').insertAdjacentHTML('beforeend', html);
                                this.loading = false;
                            }
                        })
                        .catch(() => {
                            this.loading = false;
                            this.hasMore = false; 
                        });
                    }
                }"
                @scroll.window.throttle.100ms="
                    if ((window.innerHeight + window.scrollY) >= document.body.offsetHeight - 500) {
                        loadMore();
                    }
                "
            >
                <div id="feed-container" class="space-y-6">
                    @include('components.feed-chunk', ['feed' => $feed])
                </div>

                <!-- Loading Indicator -->
                <div x-show="loading" class="py-8 text-center" style="display: none;">
                    <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-primary"></div>
                    <p class="mt-2 text-sm text-gray-500">Memuat lebih banyak buku...</p>
                </div>
                
                <!-- End of Feed Message -->
                <div x-show="!hasMore && !loading" class="py-8 text-center text-gray-400 text-sm" style="display: none;">
                    Itu saja untuk saat ini!
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
