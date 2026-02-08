@props(['userBook'])

<div class="bg-white overflow-hidden shadow-soft rounded-2xl mb-6 border border-[#F0F0EB]">
    <div class="p-5">
        <!-- Header -->
        <div class="flex items-center mb-4">
            <div class="flex-shrink-0">
                <img class="h-10 w-10 rounded-full object-cover ring-2 ring-[#E2725B]/20" src="https://ui-avatars.com/api/?name={{ urlencode($userBook->user->name) }}&color=2D5A27&background=EBF4FF" alt="{{ $userBook->user->name }}">
            </div>
            <div class="ml-3">
                <p class="text-sm font-bold text-primary font-serif tracking-wide">
                    {{ $userBook->user->name }}
                </p>
                <p class="text-xs text-gray-500">
                    Ditambahkan ke rak • {{ $userBook->created_at->diffForHumans() }}
                </p>
            </div>
        </div>

        <div class="flex gap-5">
            <!-- Book Cover -->
            <div class="flex-shrink-0 w-28 h-40 bg-gray-100 rounded-xl overflow-hidden relative shadow-md transform transition-transform duration-300 hover:-translate-y-1">
                @if($userBook->book->cover_url)
                    <img src="{{ $userBook->book->cover_url }}" alt="{{ $userBook->book->title }}" class="w-full h-full object-cover">
                @else
                    <div class="flex items-center justify-center h-full text-gray-300 bg-[#F5F5F0]">
                        <svg class="w-10 h-10 text-[#2D5A27]/20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                @endif
            </div>
            
            <!-- Book Details -->
            <div class="flex-1 flex flex-col justify-between">
                <div>
                    <h3 class="text-xl font-bold text-charcoal font-serif leading-tight mb-1">{{ $userBook->book->title }}</h3>
                    <p class="text-gray-500 text-sm mb-3 font-medium">{{ $userBook->book->author }}</p>
                    
                    <div class="flex flex-wrap gap-2 mb-3">
                        <span class="inline-flex items-center px-2 py-1 rounded-lg text-[10px] font-bold bg-[#F5F5F0] text-charcoal capitalize tracking-wide">
                            {{ str_replace('_', ' ', $userBook->condition) }}
                        </span>
                        @if($userBook->is_barterable)
                            <span class="inline-flex items-center px-2 py-1 rounded-lg text-[10px] font-bold bg-[#E8F5E9] text-primary tracking-wide border border-[#C8E6C9]">
                                Siap Tukar
                            </span>
                        @endif
                    </div>

                    <p class="text-gray-600 text-sm line-clamp-2 leading-relaxed font-sans">
                        {{ $userBook->description ?? 'Tidak ada deskripsi.' }}
                    </p>
                </div>

                <div class="flex gap-3 mt-4">
                    @auth
                        @if(auth()->id() !== $userBook->user_id && $userBook->status === 'available' && $userBook->is_barterable)
                            <a href="{{ route('swaps.create', $userBook) }}" 
                               class="flex-1 inline-flex justify-center items-center px-4 py-2 bg-secondary border border-transparent rounded-xl font-bold text-xs text-white uppercase tracking-widest hover:bg-[#D1604B] transition shadow-lg shadow-[#E2725B]/30">
                                Ajukan Tukar
                            </a>
                        @endif
                    @else
                        @if($userBook->status === 'available' && $userBook->is_barterable)
                            <a href="{{ route('login') }}" onclick="alert('Silakan masuk terlebih dahulu untuk mengajukan tukar buku.');"
                               class="flex-1 inline-flex justify-center items-center px-4 py-2 bg-secondary border border-transparent rounded-xl font-bold text-xs text-white uppercase tracking-widest hover:bg-[#D1604B] transition shadow-lg shadow-[#E2725B]/30">
                                Ajukan Tukar
                            </a>
                        @endif
                    @endauth
                    <button class="px-4 py-2 bg-white border border-[#E5E5E0] text-charcoal rounded-xl text-xs font-bold uppercase tracking-widest hover:bg-[#F9F9F7] transition">
                        Lihat
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
