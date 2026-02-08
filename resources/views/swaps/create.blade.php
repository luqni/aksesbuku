<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ajukan Tukar') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('swaps.store') }}">
                @csrf
                <input type="hidden" name="target_book_id" value="{{ $targetBook->id }}">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Target Book -->
                    <div class="bg-white overflow-hidden shadow-soft rounded-2xl p-6 border border-[#F0F0EB]">
                        <h3 class="text-xl font-bold mb-4 text-primary font-serif">Kamu menginginkan:</h3>
                        <x-book-card :userBook="$targetBook" />
                    </div>

                    <!-- Offer Book -->
                    <div class="bg-white overflow-hidden shadow-soft rounded-2xl p-6 border border-[#F0F0EB]">
                        <h3 class="text-xl font-bold mb-4 text-secondary font-serif">Tawarkan buku:</h3>
                        
                        @if($myBooks->isEmpty())
                            <div class="text-center py-8 text-gray-500 bg-[#F9F9F7] rounded-xl border border-dashed border-gray-300">
                                <p class="font-medium">Kamu tidak memiliki buku untuk ditukar.</p>
                                <a href="{{ route('bookshelf.create') }}" class="text-primary font-bold hover:underline mt-2 inline-block">Tambah buku terlebih dahulu</a>
                            </div>
                        @else
                            <div class="space-y-4 max-h-[500px] overflow-y-auto pr-2 custom-scrollbar">
                                @foreach($myBooks as $myBook)
                                    <label class="block relative cursor-pointer group">
                                        <input type="radio" name="offered_book_id" value="{{ $myBook->id }}" class="peer sr-only" required>
                                        <div class="border-2 border-transparent peer-checked:border-secondary rounded-2xl p-1 transition-all">
                                            <div class="opacity-70 peer-checked:opacity-100 grayscale peer-checked:grayscale-0 transition-all duration-300 transform peer-checked:scale-[1.02]">
                                                <x-book-card :userBook="$myBook" />
                                            </div>
                                        </div>
                                        <div class="absolute top-4 right-4 text-white bg-secondary rounded-full p-1 opacity-0 peer-checked:opacity-100 shadow-lg transform scale-0 peer-checked:scale-100 transition-all duration-300">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                <div class="mt-8 flex justify-end gap-3">
                    <button type="button" onclick="history.back()" class="px-6 py-3 bg-white border border-[#E5E5E0] text-gray-600 font-bold rounded-xl hover:bg-[#F9F9F7] transition">
                        Batal
                    </button>
                    
                    @unless($myBooks->isEmpty())
                        <button type="submit" class="px-6 py-3 bg-secondary text-white font-bold rounded-xl hover:bg-[#D1604B] transition shadow-lg shadow-[#E2725B]/30 uppercase tracking-widest">
                            Kirim Permintaan Tukar
                        </button>
                    @endunless
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
