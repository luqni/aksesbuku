<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Permintaan Tukar') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <!-- Incoming Requests -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-4 text-purple-600">Permintaan Masuk (Orang menginginkan bukumu)</h3>
                    
                    @if($incomingRequests->isEmpty())
                        <p class="text-gray-500 italic">Belum ada permintaan masuk.</p>
                    @else
                        <div class="space-y-4">
                            @foreach($incomingRequests as $request)
                                <div class="border border-[#F0F0EB] rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center justify-between bg-white shadow-soft transition-all hover:shadow-lg hover:-translate-y-0.5">
                                    <div class="flex items-start gap-4 mb-4 sm:mb-0">
                                        <div class="flex-shrink-0">
                                            <img class="h-12 w-12 rounded-full ring-2 ring-[#E2725B]/20 shadow-sm" src="https://ui-avatars.com/api/?name={{ urlencode($request->requester->name) }}&color=2D5A27&background=EBF4FF" alt="">
                                        </div>
                                        <div>
                                            <p class="text-sm font-bold text-primary font-serif">{{ $request->requester->name }}</p>
                                            <p class="text-xs text-gray-500 mb-2">ingin menukar</p>
                                            
                                            <div class="flex items-center gap-2 text-sm bg-[#F9F9F7] p-2 rounded-lg border border-[#E5E5E0]">
                                                <span class="font-bold text-charcoal">{{ $request->requestedUserBook->book->title }}</span>
                                                <svg class="w-4 h-4 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                                                <span class="font-bold text-charcoal">{{ $request->offeredUserBook->book->title }}</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="flex items-center justify-end gap-2">
                                        @if($request->status === 'pending')
                                            <button class="px-4 py-2 bg-primary text-white text-xs font-bold uppercase tracking-wider rounded-xl hover:bg-[#1E3E1B] transition shadow-md">Terima</button>
                                            <button class="px-4 py-2 bg-white border border-[#E5E5E0] text-gray-600 text-xs font-bold uppercase tracking-wider rounded-xl hover:bg-[#F9F9F7] transition">Tolak</button>
                                        @else
                                            <span class="px-3 py-1 text-xs font-bold rounded-lg 
                                                {{ $request->status === 'accepted' ? 'bg-[#E8F5E9] text-primary border border-[#C8E6C9]' : '' }}
                                                {{ $request->status === 'rejected' ? 'bg-red-50 text-red-800 border border-red-100' : '' }}
                                            ">
                                                {{ ucfirst($request->status) }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- Outgoing Requests -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-4 text-blue-600">Permintaan Saya (Kamu menginginkan buku mereka)</h3>
                    
                    @if($outgoingRequests->isEmpty())
                        <p class="text-gray-500 italic">Kamu belum membuat permintaan apapun.</p>
                    @else
                        <div class="grid grid-cols-1 gap-4">
                             @foreach($outgoingRequests as $request)
                                <div class="border border-[#F0F0EB] rounded-2xl p-5 flex justify-between items-center bg-white shadow-soft">
                                    <div>
                                        <p class="text-sm text-gray-600">Kamu meminta <span class="font-bold text-primary font-serif">{{ $request->requestedUserBook->book->title }}</span></p>
                                        <div class="flex items-center gap-1 mt-1">
                                            <span class="text-xs text-gray-500">dari {{ $request->receiver->name }}</span>
                                            <span class="text-xs text-gray-400">•</span>
                                            <span class="text-xs text-gray-500">menawarkan {{ $request->offeredUserBook->book->title }}</span>
                                        </div>
                                    </div>
                                    <span class="px-3 py-1 text-xs font-bold rounded-lg
                                        {{ $request->status === 'pending' ? 'bg-yellow-50 text-yellow-800 border border-yellow-100' : '' }}
                                        {{ $request->status === 'accepted' ? 'bg-[#E8F5E9] text-primary border border-[#C8E6C9]' : '' }}
                                        {{ $request->status === 'rejected' ? 'bg-red-50 text-red-800 border border-red-100' : '' }}
                                    ">
                                        {{ ucfirst($request->status) }}
                                    </span>
                                </div>
                             @endforeach
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
