@props(['userBook'])

<div class="group bg-white overflow-hidden shadow-soft rounded-2xl transition-all duration-300 hover:shadow-lg hover:-translate-y-1 relative border border-[#F0F0EB]">
    <div class="relative pb-[140%] bg-[#F5F5F0] overflow-hidden">
        @if($userBook->book->cover_url)
            <img src="{{ $userBook->book->cover_url }}" 
             alt="{{ $userBook->book->title }}" 
             class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
        @else
            <div class="absolute inset-0 flex items-center justify-center text-gray-300">
             <svg class="w-12 h-12 text-[#2D5A27]/10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
            </div>
        @endif
        
        <div class="absolute top-2 right-2 flex flex-col items-end gap-1">
            <span class="inline-flex items-center px-2 py-0.5 rounded-lg text-[10px] font-bold bg-white/90 text-primary shadow-sm backdrop-blur-md">
                {{ strtoupper($userBook->condition) }}
            </span>
            @if($userBook->is_barterable)
                <span class="inline-flex items-center px-2 py-0.5 rounded-lg text-[10px] font-bold bg-secondary/90 text-white shadow-sm backdrop-blur-md">
                    TUKAR
                </span>
            @endif
        </div>
    </div>
    
    <div class="p-4">
        <h3 class="text-sm font-bold text-charcoal font-serif truncate leading-tight mb-0.5" title="{{ $userBook->book->title }}">
            {{ $userBook->book->title }}
        </h3>
        <p class="text-xs text-gray-500 truncate mb-3 font-medium">
            {{ $userBook->book->author }}
        </p>

        <div class="flex items-center pt-3 border-t border-[#F0F0EB]">
            <img class="h-6 w-6 rounded-full ring-2 ring-white shadow-sm" src="https://ui-avatars.com/api/?name={{ urlencode($userBook->user->name) }}&size=20&background=random" alt="">
            <span class="ml-2 text-[11px] font-semibold text-gray-400 truncate max-w-[80px]">
                {{ $userBook->user->name }}
            </span>
        </div>
    </div>
</div>
