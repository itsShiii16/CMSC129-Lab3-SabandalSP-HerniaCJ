<x-layouts.app>
    <div class="fixed inset-0 pointer-events-none z-[3] overflow-hidden">
        <svg class="absolute top-20 left-0 w-40 h-40 text-[var(--gold)]/10" viewBox="0 0 100 100" fill="currentColor">
            <path d="M0 50 Q20 30 40 40 Q60 50 80 30 Q100 10 100 0" stroke="currentColor" stroke-width="2" fill="none"/>
            <path d="M20 50 Q30 60 40 50 Q50 40 60 50" stroke="currentColor" stroke-width="1" fill="none"/>
            <path d="M40 40 Q50 30 60 40" stroke="currentColor" stroke-width="1" fill="none"/>
        </svg>
        <svg class="absolute top-20 right-0 w-40 h-40 text-[var(--blood)]/10 scale-x-[-1]" viewBox="0 0 100 100" fill="currentColor">
            <path d="M0 50 Q20 30 40 40 Q60 50 80 30 Q100 10 100 0" stroke="currentColor" stroke-width="2" fill="none"/>
            <path d="M20 50 Q30 60 40 50 Q50 40 60 50" stroke="currentColor" stroke-width="1" fill="none"/>
            <path d="M40 40 Q50 30 60 40" stroke="currentColor" stroke-width="1" fill="none"/>
        </svg>
    </div>

    {{-- Expanded max-width to 1400px to accommodate 4 columns gracefully --}}
    <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 py-12 relative z-10">

        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-8">
            <div>
                <h1 class="font-['Cinzel'] text-4xl font-bold text-[#E8DCC8] tracking-widest uppercase drop-shadow-[0_0_15px_rgba(139,0,0,0.3)]">
                    The Great Houses
                </h1>
                <p class="font-['Crimson_Text'] text-[#6B5A4E] text-xl italic mt-3">
                    "Blood, gold, and the debts between them."
                </p>
            </div>

            {{-- Protected Archivist Actions --}}
            <div class="flex gap-3">
                @can('edit-houses')
                    <button type="button" 
                            x-data 
                            @click="$dispatch('open-archivist-modal')"
                            class="border border-[rgba(184,134,11,0.4)] text-[var(--gold)] font-['Cinzel'] text-xs tracking-[0.2em] uppercase px-6 py-3 rounded-sm hover:bg-[rgba(184,134,11,0.2)] hover:border-[rgba(184,134,11,0.6)] transition-all text-center inline-block whitespace-nowrap">
                        🏛️ Ask the Archivist
                    </button>
                    <a href="{{ route('houses.trashed') }}"
                       class="border border-[rgba(107,90,78,0.4)] text-[#E8DCC8] font-['Cinzel'] text-xs tracking-[0.2em] uppercase px-6 py-3 rounded-sm hover:bg-[rgba(107,90,78,0.2)] hover:border-[rgba(184,134,11,0.6)] transition-all text-center inline-block whitespace-nowrap">
                        View Archives
                    </a>
                    <a href="{{ route('houses.create') }}"
                       class="bg-gradient-to-br from-[rgba(139,0,0,0.8)] to-[rgba(90,0,0,0.9)] border border-[rgba(139,0,0,0.6)] text-[#E8DCC8] font-['Cinzel'] text-xs tracking-[0.2em] uppercase px-8 py-4 rounded-sm hover:from-[rgba(168,0,0,0.9)] hover:to-[#780000] hover:shadow-[0_0_24px_rgba(139,0,0,0.5)] transition-all text-center inline-block whitespace-nowrap">
                        + Add House
                    </a>
                @endcan
            </div>
        </div>

        <form action="{{ route('houses.index') }}" method="GET" class="mb-10 flex items-center bg-[#1A1512]/80 border border-[rgba(107,90,78,0.4)] rounded-sm shadow-xl max-w-2xl">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search ledger by name or motto..."
                class="flex-1 bg-transparent border-none text-[#E8DCC8] focus:ring-0 placeholder-[rgba(232,220,200,0.4)] font-['Crimson_Text'] text-lg px-6 py-3">
            
            <button type="submit" class="px-6 py-3 border-l border-[rgba(107,90,78,0.4)] text-[rgba(232,220,200,0.6)] hover:text-[#E8DCC8] hover:bg-black/40 font-['Cinzel'] tracking-widest text-sm transition-colors uppercase">
                Search
            </button>
            
            @if(request('search'))
                <a href="{{ route('houses.index') }}" class="px-6 py-3 border-l border-[rgba(107,90,78,0.4)] text-red-800/80 hover:text-red-500 hover:bg-black/40 font-['Cinzel'] tracking-widest text-sm transition-colors uppercase">
                    Clear
                </a>
            @endif
        </form>

        {{-- ── GRID AREA (4 Columns) ── --}}
        @if($houses->isEmpty())
            <div class="bg-[#1A1512]/60 border border-[rgba(107,90,78,0.3)] p-16 text-center rounded shadow-lg">
                <p class="font-['Crimson_Text'] text-[rgba(232,220,200,0.6)] text-2xl italic">The archivists found no records matching your query.</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                @foreach ($houses as $house)
                    <x-house-card :house="$house" />
                @endforeach
            </div>
        @endif

        {{-- PAGINATION --}}
        @if ($houses->hasPages())
            <div class="mt-16 pt-8 border-t border-[rgba(107,90,78,0.2)]">
                {{ $houses->links() }}
            </div>
        @endif

</div>
             
        {{-- Chat Widget Container --}}
        <div x-data="archivist()" 
             @refresh-houses.window="location.reload()"
             @open-archivist-modal.window="open = true; minimized = false; scrollToBottom()"
             @close-archivist-modal.window="open = false"
             class="fixed bottom-6 right-6 z-[60] flex flex-col items-end gap-4">
           
            {{-- Chat Widget Content --}}
        <div x-show="open"
             x-transition:enter="transition ease-out duration-500"
             x-transition:enter-start="opacity-0 translate-y-8 scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-300"
             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
             x-transition:leave-end="opacity-0 translate-y-8 scale-95"
             class="bg-[#080605] border border-[rgba(212,175,55,0.25)] rounded-lg shadow-[0_0_80px_rgba(139,0,0,0.3),0_25px_60px_rgba(0,0,0,0.8)] w-[50vw] sm:w-[50vw] max-w-[420px] flex flex-col overflow-hidden pointer-events-auto relative min-h-[400px] h-[400px] sm:h-[500px]"
             style="display: none;">
            
            {{-- Ambient Glow Effects --}}
            <div class="absolute inset-0 pointer-events-none rounded-lg opacity-40" style="background: radial-gradient(ellipse at 50% 0%, rgba(212,175,55,0.12) 0%, transparent 50%), radial-gradient(ellipse at 80% 80%, rgba(139,0,0,0.08) 0%, transparent 40%);"></div>
            
            {{-- Book Binding Effect --}}
            <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-gradient-to-r from-[rgba(139,0,0,0.3)] via-[rgba(212,175,55,0.15)] to-transparent"></div>
            
            {{-- Ornate Corners --}}
            <div class="absolute top-0 left-0 w-8 h-8 border-t-2 border-l-2 border-[rgba(212,175,55,0.5)] rounded-tl-lg">
                <svg class="w-full h-full text-[rgba(212,175,55,0.3)]" viewBox="0 0 24 24" fill="currentColor"><path d="M3 3l4 4-1.5 1.5L3 6v-3zm18 0v3l-2.5-1.5L21 7l4-4h-4zM3 21l4-4 1.5 1.5L6 21h-3zm18 0h-3l2.5 1.5L21 17l-4-4h4z"/></svg>
            </div>
            <div class="absolute top-0 right-0 w-8 h-8 border-t-2 border-r-2 border-[rgba(212,175,55,0.5)] rounded-tr-lg">
                <svg class="w-full h-full text-[rgba(212,175,55,0.3)] scale-x-[-1]" viewBox="0 0 24 24" fill="currentColor"><path d="M3 3l4 4-1.5 1.5L3 6v-3zm18 0v3l-2.5-1.5L21 7l4-4h-4zM3 21l4-4 1.5 1.5L6 21h-3zm18 0h-3l2.5 1.5L21 17l-4-4h4z"/></svg>
            </div>
            <div class="absolute bottom-0 left-0 w-8 h-8 border-b-2 border-l-2 border-[rgba(212,175,55,0.5)] rounded-bl-lg">
                <svg class="w-full h-full scale-y-[-1]" viewBox="0 0 24 24" fill="currentColor"><path d="M3 3l4 4-1.5 1.5L3 6v-3zm18 0v3l-2.5-1.5L21 7l4-4h-4zM3 21l4-4 1.5 1.5L6 21h-3zm18 0h-3l2.5 1.5L21 17l-4-4h4z"/></svg>
            </div>
            <div class="absolute bottom-0 right-0 w-8 h-8 border-b-2 border-r-2 border-[rgba(212,175,55,0.5)] rounded-br-lg">
                <svg class="w-full h-full scale-x-[-1] scale-y-[-1]" viewBox="0 0 24 24" fill="currentColor"><path d="M3 3l4 4-1.5 1.5L3 6v-3zm18 0v3l-2.5-1.5L21 7l4-4h-4zM3 21l4-4 1.5 1.5L6 21h-3zm18 0h-3l2.5 1.5L21 17l-4-4h4z"/></svg>
            </div>
            
            {{-- Floating Particles --}}
            <div class="absolute inset-0 pointer-events-none overflow-hidden">
                <div class="absolute w-1 h-1 bg-[rgba(212,175,55,0.4)] rounded-full animate-float-particle" style="top: 20%; left: 15%; animation-delay: 0s;"></div>
                <div class="absolute w-1.5 h-1.5 bg-[rgba(212,175,55,0.3)] rounded-full animate-float-particle" style="top: 60%; left: 75%; animation-delay: 2s;"></div>
                <div class="absolute w-1 h-1 bg-[rgba(139,0,0,0.4)] rounded-full animate-float-particle" style="top: 40%; left: 45%; animation-delay: 4s;"></div>
                <div class="absolute w-0.5 h-0.5 bg-[rgba(212,175,55,0.5)] rounded-full animate-float-particle" style="top: 75%; left: 25%; animation-delay: 1s;"></div>
                <div class="absolute w-1 h-1 bg-[rgba(139,0,0,0.3)] rounded-full animate-float-particle" style="top: 30%; left: 85%; animation-delay: 3s;"></div>
            </div>
            
            {{-- Header --}}
            <div class="relative bg-gradient-to-r from-[rgba(60,15,15,0.95)] via-[rgba(45,12,12,0.98)] to-[rgba(35,10,10,0.95)] px-8 py-2 border-b border-[rgba(212,175,55,0.2)] flex items-center justify-between shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-[rgba(139,0,0,0.3)] border border-[rgba(212,175,55,0.4)] flex items-center justify-center animate-pulse-slow">
                        <svg class="w-5 h-5 text-[rgba(212,175,55,0.9)]" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C9.24 2 7 4.24 7 7c0 1.89.79 3.57 2.06 4.7-.35.28-.57.68-.57 1.13V14c0 .55.45 1 1 1h6c.55 0 1-.45 1-1v-1.17c0-.45-.22-.85-.57-1.13A4.98 4.98 0 0012 9c2.76 0 5-2.24 5-5s-2.24-5-5-5zm-2 5c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zm4 0c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1z"/></svg>
                    </div>
                    <div>
                        <h2 class="font-['Cinzel'] text-sm font-semibold text-[#D4AF37] tracking-[0.2em] uppercase">The Raven</h2>
                        <p class="text-[9px] text-[rgba(232,220,200,0.4)] tracking-wider uppercase">Keeper of Lost Tomes</p>
                    </div>
                </div>
                <div class="flex items-center gap-1">
                    <button type="button" @click="clearChat()" class="text-[rgba(232,220,200,0.35)] hover:text-[#D4AF37] p-1.5 transition-all hover:scale-110 hover:bg-[rgba(212,175,55,0.1)] rounded" title="Clear Chat">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1H5a1 1 0 00-1 1v3m4 0h6"/></svg>
                    </button>
                    <button type="button" @click.stop="open = false; clearChat()" class="text-[rgba(232,220,200,0.35)] hover:text-red-400 p-1.5 transition-all hover:scale-110 hover:bg-[rgba(139,0,0,0.2)] rounded" title="Close">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>

            {{-- Chat Body (flex column: messages grow, input stays at bottom) --}}
            <div class="flex-1 flex flex-col min-h-0 relative overflow-hidden">
                
                {{-- Scroll Background with Parchment Texture --}}
                <div class="absolute inset-0 bg-gradient-to-b from-[rgba(15,12,10,0.95)] to-[#0A0806]"></div>
                <div class="absolute inset-0 pointer-events-none" style="background: repeating-linear-gradient(0deg, transparent, transparent 3px, rgba(232,220,200,0.008) 3px, rgba(232,220,200,0.008) 6px);"></div>
                <div class="absolute inset-0 pointer-events-none" style="background: radial-gradient(ellipse at 30% 20%, rgba(212,175,55,0.03) 0%, transparent 50%);"></div>

                {{-- Messages Area (scrollable, fixed height container) --}}
                <div class="relative flex-1 overflow-y-auto p-4 space-y-3 scroll-smooth" x-ref="messagesContainer">
                    
                    {{-- Welcome / Quick Actions --}}
                    <div x-show="messages.length <= 1 && !loading" class="space-y-3">
                        <div class="text-center py-3">
                            <div class="inline-flex items-center gap-3 mb-3">
                                <span class="h-px w-10 bg-gradient-to-r from-[rgba(212,175,55,0.1)] to-[rgba(212,175,55,0.4)]"></span>
                                <span class="font-['Cinzel'] text-[9px] text-[rgba(212,175,55,0.7)] tracking-[0.35em] uppercase">Ancient Sigils</span>
                                <span class="h-px w-10 bg-gradient-to-r from-[rgba(212,175,55,0.4)] to-[rgba(212,175,55,0.1)]"></span>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-4 gap-2">
                            <button @click="showCreateForm = true" 
                                    class="group relative bg-gradient-to-br from-[rgba(35,20,18,0.8)] to-[rgba(20,12,10,0.95)] border border-[rgba(212,175,55,0.2)] hover:border-[rgba(212,175,55,0.6)] rounded-lg p-2 text-center hover:-translate-y-0.5 transition-all duration-300 hover:shadow-[0_0_20px_rgba(139,0,0,0.3)]">
                                <div class="absolute inset-0 rounded-lg bg-gradient-to-br from-[rgba(139,0,0,0.1)] to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                <div class="relative">
                                    <div class="w-6 h-6 mx-auto mb-1 rounded-full bg-[rgba(139,0,0,0.2)] border border-[rgba(212,175,55,0.3)] flex items-center justify-center group-hover:border-[rgba(212,175,55,0.6)] group-hover:bg-[rgba(139,0,0,0.35)] transition-all">
                                        <svg class="w-3 h-3 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                    </div>
                                    <div class="font-['Cinzel'] text-[7px] text-[#D4AF37] tracking-wider uppercase">Inscribe</div>
                                </div>
                            </button>

                            <button @click="prompt = 'list all houses'; ask()" 
                                    class="group relative bg-gradient-to-br from-[rgba(35,20,18,0.8)] to-[rgba(20,12,10,0.95)] border border-[rgba(212,175,55,0.2)] hover:border-[rgba(212,175,55,0.6)] rounded-lg p-2 text-center hover:-translate-y-0.5 transition-all duration-300 hover:shadow-[0_0_20px_rgba(139,0,0,0.3)]">
                                <div class="absolute inset-0 rounded-lg bg-gradient-to-br from-[rgba(139,0,0,0.1)] to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                <div class="relative">
                                    <div class="w-6 h-6 mx-auto mb-1 rounded-full bg-[rgba(139,0,0,0.2)] border border-[rgba(212,175,55,0.3)] flex items-center justify-center group-hover:border-[rgba(212,175,55,0.6)] group-hover:bg-[rgba(139,0,0,0.35)] transition-all">
                                        <svg class="w-3 h-3 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    </div>
                                    <div class="font-['Cinzel'] text-[7px] text-[#D4AF37] tracking-wider uppercase">Ledger</div>
                                </div>
                            </button>

                            <button @click="prompt = 'find house [NAME]'; ask()" 
                                    class="group relative bg-gradient-to-br from-[rgba(35,20,18,0.8)] to-[rgba(20,12,10,0.95)] border border-[rgba(212,175,55,0.2)] hover:border-[rgba(212,175,55,0.6)] rounded-lg p-2 text-center hover:-translate-y-0.5 transition-all duration-300 hover:shadow-[0_0_20px_rgba(139,0,0,0.3)]">
                                <div class="absolute inset-0 rounded-lg bg-gradient-to-br from-[rgba(139,0,0,0.1)] to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                <div class="relative">
                                    <div class="w-6 h-6 mx-auto mb-1 rounded-full bg-[rgba(139,0,0,0.2)] border border-[rgba(212,175,55,0.3)] flex items-center justify-center group-hover:border-[rgba(212,175,55,0.6)] group-hover:bg-[rgba(139,0,0,0.35)] transition-all">
                                        <svg class="w-3 h-3 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                    </div>
                                    <div class="font-['Cinzel'] text-[7px] text-[#D4AF37] tracking-wider uppercase">Seek</div>
                                </div>
                            </button>

                            <button @click="prompt = 'tell me the history'; ask()" 
                                    class="group relative bg-gradient-to-br from-[rgba(35,20,18,0.8)] to-[rgba(20,12,10,0.95)] border border-[rgba(212,175,55,0.2)] hover:border-[rgba(212,175,55,0.6)] rounded-lg p-2 text-center hover:-translate-y-0.5 transition-all duration-300 hover:shadow-[0_0_20px_rgba(139,0,0,0.3)]">
                                <div class="absolute inset-0 rounded-lg bg-gradient-to-br from-[rgba(139,0,0,0.1)] to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                <div class="relative">
                                    <div class="w-6 h-6 mx-auto mb-1 rounded-full bg-[rgba(139,0,0,0.2)] border border-[rgba(212,175,55,0.3)] flex items-center justify-center group-hover:border-[rgba(212,175,55,0.6)] group-hover:bg-[rgba(139,0,0,0.35)] transition-all">
                                        <svg class="w-3 h-3 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.836 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                    </div>
                                    <div class="font-['Cinzel'] text-[7px] text-[#D4AF37] tracking-wider uppercase">Lore</div>
                                </div>
                            </button>
                        </div>

                        {{-- Create Form --}}
                        <div x-show="showCreateForm" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="bg-[rgba(20,12,10,0.95)] border border-[rgba(212,175,55,0.25)] rounded-lg p-4 space-y-3 mt-4">
                            <div class="flex justify-between items-center">
                                <span class="font-['Cinzel'] text-[11px] text-[#D4AF37] tracking-wider">NEW RECORD</span>
                                <button @click="showCreateForm = false" class="text-[rgba(232,220,200,0.4)] hover:text-[#D4AF37] text-lg leading-none transition-colors">&times;</button>
                            </div>
                            <div>
                                <label class="font-['Cinzel'] text-[9px] text-[rgba(232,220,200,0.5)] uppercase tracking-wider">Name *</label>
                                <input x-model="createForm.name" type="text" placeholder="House name" class="w-full bg-[#0A0806] border border-[rgba(107,90,78,0.3)] rounded px-3 py-2 text-[#E8DCC8] text-sm font-['Crimson_Text'] placeholder-[rgba(232,220,200,0.25)] focus:border-[#D4AF37] focus:ring-1 focus:ring-[rgba(212,175,55,0.3)] transition-all">
                            </div>
                            <div>
                                <label class="font-['Cinzel'] text-[9px] text-[rgba(232,220,200,0.5)] uppercase tracking-wider">Motto</label>
                                <input x-model="createForm.motto" type="text" placeholder="House words" class="w-full bg-[#0A0806] border border-[rgba(107,90,78,0.3)] rounded px-3 py-2 text-[#E8DCC8] text-sm font-['Crimson_Text'] placeholder-[rgba(232,220,200,0.25)] focus:border-[#D4AF37] focus:ring-1 focus:ring-[rgba(212,175,55,0.3)] transition-all">
                            </div>
                            <div>
                                <label class="font-['Cinzel'] text-[9px] text-[rgba(232,220,200,0.5)] uppercase tracking-wider">Description</label>
                                <textarea x-model="createForm.description" rows="2" placeholder="Brief description" class="w-full bg-[#0A0806] border border-[rgba(107,90,78,0.3)] rounded px-3 py-2 text-[#E8DCC8] text-sm font-['Crimson_Text'] placeholder-[rgba(232,220,200,0.25)] focus:border-[#D4AF37] focus:ring-1 focus:ring-[rgba(212,175,55,0.3)] transition-all resize-none"></textarea>
                            </div>
                            <div class="grid grid-cols-3 gap-2">
                                <div>
                                    <label class="font-['Cinzel'] text-[9px] text-[rgba(232,220,200,0.5)] uppercase tracking-wider">Honor</label>
                                    <input x-model="createForm.honor" type="number" min="0" max="100" class="w-full bg-[#0A0806] border border-[rgba(107,90,78,0.3)] rounded px-2 py-2 text-[#E8DCC8] text-sm text-center focus:border-[#D4AF37] focus:ring-1 focus:ring-[rgba(212,175,55,0.3)] transition-all">
                                </div>
                                <div>
                                    <label class="font-['Cinzel'] text-[9px] text-[rgba(232,220,200,0.5)] uppercase tracking-wider">Power</label>
                                    <input x-model="createForm.power" type="number" min="0" max="100" class="w-full bg-[#0A0806] border border-[rgba(107,90,78,0.3)] rounded px-2 py-2 text-[#E8DCC8] text-sm text-center focus:border-[#D4AF37] focus:ring-1 focus:ring-[rgba(212,175,55,0.3)] transition-all">
                                </div>
                                <div>
                                    <label class="font-['Cinzel'] text-[9px] text-[rgba(232,220,200,0.5)] uppercase tracking-wider">Debt</label>
                                    <input x-model="createForm.debt" type="number" min="0" max="100" class="w-full bg-[#0A0806] border border-[rgba(107,90,78,0.3)] rounded px-2 py-2 text-[#E8DCC8] text-sm text-center focus:border-[#D4AF37] focus:ring-1 focus:ring-[rgba(212,175,55,0.3)] transition-all">
                                </div>
                            </div>
                            <button @click="submitCreateForm()" :disabled="!createForm.name || loading"
                                    class="w-full bg-gradient-to-r from-[rgba(139,0,0,0.7)] to-[rgba(90,0,0,0.8)] hover:from-[rgba(168,0,0,0.8)] hover:to-[rgba(120,0,0,0.9)] border border-[rgba(139,0,0,0.5)] text-[#E8DCC8] font-['Cinzel'] text-[10px] tracking-[0.2em] uppercase px-4 py-2.5 rounded transition-all disabled:opacity-40 disabled:cursor-not-allowed">
                                Inscribe Record
                            </button>
                        </div>
                    </div>

                    {{-- Empty State --}}
                    <div x-show="messages.length === 0 && !loading" class="flex flex-col items-center justify-center py-12">
                        <div class="w-16 h-16 mb-4 rounded-full bg-[rgba(184,134,11,0.1)] border border-[rgba(184,134,11,0.2)] flex items-center justify-center">
                            <span class="text-2xl opacity-50">🏛️</span>
                        </div>
                        <p class="font-['Crimson_Text'] text-[14px] text-[rgba(232,220,200,0.5)] italic">Consult the Raven...</p>
                    </div>

                    {{-- Messages --}}
                    <template x-for="(msg, index) in messages" :key="index">
                        <div :class="msg.role === 'user' ? 'flex justify-end' : 'flex justify-start'" 
                             x-show="messages.length > 0"
                             x-init="$watch('messages', () => $nextTick(scrollToBottom))"
                             class="animate-fade-in">
                            <div :class="msg.role === 'user' 
                                ? 'bg-gradient-to-br from-[rgba(90,25,25,0.85)] to-[rgba(70,18,18,0.95)] border border-[rgba(139,0,0,0.5)] rounded-xl rounded-br-sm max-w-[85%] py-3 px-4 shadow-lg' 
                                : 'bg-[rgba(20,14,10,0.95)] border border-[rgba(212,175,55,0.15)] rounded-xl rounded-tl-sm max-w-[92%] py-3 px-4 shadow-md'">
                                
                                {{-- User Message --}}
                                <template x-if="msg.role === 'user'">
                                    <div>
                                        <div class="flex items-center gap-2 mb-1.5">
                                            <div class="w-4 h-4 rounded-full bg-[rgba(139,0,0,0.4)] border border-[rgba(139,0,0,0.6)] flex items-center justify-center">
                                                <svg class="w-2.5 h-2.5 text-[rgba(232,220,200,0.8)]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                            </div>
                                            <span class="font-['Cinzel'] text-[8px] text-[rgba(232,220,200,0.4)] tracking-wider uppercase">Seeker</span>
                                        </div>
                                        <p class="font-['Crimson_Text'] text-[13px] text-[#E8DCC8] whitespace-pre-wrap leading-relaxed" x-text="msg.content"></p>
                                    </div>
                                </template>
                                
                                {{-- AI Message --}}
                                <template x-if="msg.role === 'ai'">
                                    <div>
                                        <div class="flex items-center gap-2 mb-1.5">
                                            <div class="w-4 h-4 rounded-full bg-[rgba(139,0,0,0.4)] border border-[rgba(212,175,55,0.4)] flex items-center justify-center">
                                                <svg class="w-2.5 h-2.5 text-[#D4AF37]" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C9.24 2 7 4.24 7 7c0 1.89.79 3.57 2.06 4.7-.35.28-.57.68-.57 1.13V14c0 .55.45 1 1 1h6c.55 0 1-.45 1-1v-1.17c0-.45-.22-.85-.57-1.13A4.98 4.98 0 0012 9c2.76 0 5-2.24 5-5s-2.24-5-5-5z"/></svg>
                                            </div>
                                            <span class="font-['Cinzel'] text-[8px] text-[#D4AF37] tracking-wider uppercase">The Raven</span>
                                        </div>
                                        <div class="font-['Crimson_Text'] text-[13px] text-[#E8DCC8] leading-relaxed space-y-2 [&_h1]:text-base [&_h1]:font-['Cinzel'] [&_h1]:font-semibold [&_h1]:text-[#D4AF37] [&_h1]:mb-1 [&_h2]:text-sm [&_h2]:font-['Cinzel'] [&_h2]:font-medium [&_h2]:text-[rgba(212,175,55,0.8)] [&_h2]:mb-1 [&_p]:mb-1 [&_ul]:list-disc [&_ul]:pl-4 [&_ul]:mb-1 [&_ol]:list-decimal [&_ol]:pl-4 [&_ol]:mb-1 [&_li]:mb-0.5 [&_strong]:text-[#D4AF37] [&_strong]:font-semibold [&_em]:text-[rgba(232,220,200,0.7)] [&_code]:bg-[rgba(107,90,78,0.25)] [&_code]:px-1.5 [&_code]:py-0.5 [&_code]:rounded [&_code]:text-[11px] [&_code]:font-['Crimson_Text'] [&_blockquote]:border-l-2 [&_blockquote]:border-[rgba(139,0,0,0.5)] [&_blockquote]:pl-3 [&_blockquote]:italic [&_blockquote]:text-[rgba(232,220,200,0.6)]" x-html="msg.content"></div>
                                        
                                        {{-- Confirmation: Wax Seal Style --}}
                                        <template x-if="msg.confirmation_required">
                                            <div class="mt-4 pt-3 border-t border-[rgba(212,175,55,0.15)]">
                                                <div class="flex items-center gap-2 mb-3">
                                                    <div class="w-5 h-5 rounded-full bg-[rgba(139,0,0,0.3)] border border-[rgba(139,0,0,0.5)] flex items-center justify-center">
                                                        <svg class="w-3 h-3 text-[rgba(232,220,200,0.7)]" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l2.4 7.2h7.6l-6 4.8 2.4 7.2-6-4.8-6 4.8 2.4-7.2-6-4.8h7.6z"/></svg>
                                                    </div>
                                                    <span class="font-['Cinzel'] text-[8px] text-[rgba(212,175,55,0.6)] tracking-wider uppercase">Seal Your Fate</span>
                                                </div>
                                                <div class="flex gap-2">
                                                    <button @click="prompt = 'YES'; ask()" class="flex-1 relative bg-gradient-to-r from-[rgba(139,0,0,0.7)] to-[rgba(90,0,0,0.8)] hover:from-[rgba(168,0,0,0.85)] hover:to-[rgba(120,0,0,0.9)] text-[#E8DCC8] font-['Cinzel'] text-[9px] tracking-wider uppercase px-3 py-2.5 rounded border border-[rgba(139,0,0,0.5)] transition-all hover:shadow-[0_0_15px_rgba(139,0,0,0.4)]">Confirm</button>
                                                    <button @click="prompt = 'NO'; ask()" class="flex-1 bg-[rgba(30,25,22,0.9)] hover:bg-[rgba(50,40,35,0.95)] text-[rgba(232,220,200,0.7)] font-['Cinzel'] text-[9px] tracking-wider uppercase px-3 py-2.5 rounded border border-[rgba(107,90,78,0.4)] transition-all">Decline</button>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </template>

                    {{-- Loading: Mystical Rune Animation --}}
                    <div x-show="loading" class="flex justify-start">
                        <div class="bg-[rgba(15,10,8,0.9)] border border-[rgba(212,175,55,0.15)] rounded-xl rounded-tl-sm max-w-[85%] p-4">
                            <div class="flex items-center gap-4">
                                <div class="relative w-8 h-8">
                                    <svg class="w-full h-full text-[rgba(212,175,55,0.6)] animate-spin-slow" viewBox="0 0 24 24" fill="none">
                                        <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1" opacity="0.3"/>
                                        <path d="M12 2a10 10 0 0 1 10 10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" class="animate-pulse"/>
                                        <path d="M12 2a10 10 0 0 0-10 10" stroke="currentColor" stroke-width="1" stroke-linecap="round" opacity="0.5"/>
                                    </svg>
                                    <div class="absolute inset-0 flex items-center justify-center">
                                        <div class="w-2 h-2 bg-[rgba(212,175,55,0.8)] rounded-full animate-pulse"></div>
                                    </div>
                                </div>
                                <div class="space-y-1">
                                    <span class="font-['Cinzel'] text-[11px] text-[rgba(212,175,55,0.8)] tracking-wider">Deciphering the void...</span>
                                    <div class="flex gap-1">
                                        <span class="h-0.5 w-6 bg-[rgba(212,175,55,0.2)] rounded-full animate-pulse" style="animation-delay: 0ms;"></span>
                                        <span class="h-0.5 w-6 bg-[rgba(212,175,55,0.3)] rounded-full animate-pulse" style="animation-delay: 150ms;"></span>
                                        <span class="h-0.5 w-6 bg-[rgba(212,175,55,0.4)] rounded-full animate-pulse" style="animation-delay: 300ms;"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Error --}}
                    <div x-show="error" class="flex justify-center">
                        <div class="bg-[rgba(80,20,20,0.3)] border border-[rgba(139,0,0,0.4)] rounded-lg p-3 w-full">
                            <p x-text="error" class="text-[12px] text-red-400 font-['Crimson_Text'] text-center"></p>
                        </div>
                    </div>
                </div>

                {{-- Input Area (shrink-0 to stay at bottom) --}}
                <div class="flex-shrink-0 relative bg-gradient-to-t from-[#050403] to-[rgba(12,10,8,0.95)] border-t border-[rgba(212,175,55,0.1)] p-3">
                    <form @submit.prevent="ask" class="flex items-center gap-2">
                        <button type="submit" 
                                :disabled="loading || !prompt.trim()"
                                class="bg-gradient-to-r from-[rgba(139,0,0,0.6)] to-[rgba(90,0,0,0.7)] hover:from-[rgba(168,0,0,0.8)] hover:to-[rgba(120,0,0,0.9)] disabled:from-[rgba(60,50,45,0.4)] disabled:to-[rgba(50,40,38,0.4)] text-[#E8DCC8] disabled:text-[rgba(232,220,200,0.2)] p-2 rounded-md transition-all disabled:cursor-not-allowed hover:shadow-[0_0_12px_rgba(139,0,0,0.4)] self-center order-2">
                            <svg x-show="!loading" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                            <svg x-show="loading" class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 4v5h.582m15.582 0v5h-.581m0 0A8.003 8.003 0 0112 20a8.003 8.003 0 01-7.419-3.581M4 12a8.003 8.003 0 0114.419 4.419"/></svg>
                        </button>
                        <textarea x-model="prompt" 
                                  @keydown.enter.prevent="if(!loading && prompt.trim()) ask()"
                                  @keydown.shift.enter=""
                                  @focus-textarea.window="$el.focus()"
                                  rows="2"
                                  placeholder="Speak to the Raven..."
                                  class="flex-1 bg-[rgba(20,15,12,0.6)] border border-[rgba(107,90,78,0.2)] rounded-lg px-3 py-2 text-[#E8DCC8] text-[13px] font-['Crimson_Text'] placeholder-[rgba(232,220,200,0.2)] focus:border-[rgba(212,175,55,0.4)] focus:ring-1 focus:ring-[rgba(212,175,55,0.15)] focus:shadow-[0_0_20px_rgba(212,175,55,0.08)] transition-all resize-none"
                                  style="min-height: 50px;"></textarea>
                    </form>
                </div>
            </div>
        </div>

        {{-- Toggle Button: Ancient Artifact with Pulse --}}
        <button @click="open = !open; if(open) { minimized = false; scrollToBottom(); }"
                class="group relative w-16 h-16 rounded-full bg-gradient-to-br from-[rgba(80,20,20,0.95)] to-[rgba(40,10,10,0.98)] border-2 border-[rgba(212,175,55,0.5)] shadow-[0_0_30px_rgba(139,0,0,0.5),0_8px_25px_rgba(0,0,0,0.5)] flex items-center justify-center hover:border-[#D4AF37] hover:shadow-[0_0_45px_rgba(212,175,55,0.5),0_8px_30px_rgba(0,0,0,0.6)] transition-all duration-500 hover:scale-105">
            {{-- Pulse ring --}}
            <div class="absolute inset-0 rounded-full border-2 border-[rgba(212,175,55,0)] group-hover:border-[rgba(212,175,55,0.3)] group-hover:scale-125 transition-all duration-500"></div>
            <svg x-show="!open" class="w-7 h-7 text-[#D4AF37] group-hover:animate-pulse drop-shadow-[0_0_6px_rgba(212,175,55,0.5)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
            </svg>
            <svg x-show="open" style="display:none" class="w-5 h-5 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    <script>
    function archivist() {
        return {
            open: false,
            minimized: false,
            prompt: '',
            messages: [],
            conversationId: null,
            error: '',
            loading: false,
            showCreateForm: false,
            shouldOpenCreate: false,
            createForm: {
                name: '',
                motto: '',
                description: '',
                honor: 50,
                power: 50,
                debt: 50
            },

            init() {
                this.loadFromStorage();
                this.$watch('prompt', value => {
                    const lower = value.toLowerCase();
                    const createPatterns = [
                        'create house', 'make house', 'new house', 'add house',
                        'create a house', 'make a house', 'add a house'
                    ];
                    this.shouldOpenCreate = createPatterns.some(p => lower.includes(p));
                });
            },

            loadFromStorage() {
                const stored = localStorage.getItem('archivist_chat');
                if (stored) {
                    try {
                        const data = JSON.parse(stored);
                        this.messages = data.messages || [];
                        this.conversationId = data.conversationId || null;
                    } catch (e) {
                        console.error('Failed to load chat from storage:', e);
                    }
                }
            },

            saveToStorage() {
                localStorage.setItem('archivist_chat', JSON.stringify({
                    messages: this.messages,
                    conversationId: this.conversationId
                }));
            },

            scrollToBottom() {
                this.$nextTick(() => {
                    const container = this.$refs.messagesContainer;
                    if (container) {
                        container.scrollTop = container.scrollHeight;
                    }
                });
            },

            submitCreateForm() {
                if (!this.createForm.name || this.loading) return;

                const f = this.createForm;
                this.prompt = `create a new house called "${f.name}" with motto "${f.motto || 'none'}" and description "${f.description || 'none'}" with honor ${f.honor}, power ${f.power}, debt ${f.debt}`;
                this.showCreateForm = false;
                this.ask();
            },

            ask() {
                if (!this.prompt.trim() || this.loading) return;

                if (this.shouldOpenCreate) {
                    this.showCreateForm = true;
                    this.shouldOpenCreate = false;
                    return;
                }

                const userPrompt = this.prompt;
                this.messages.push({ role: 'user', content: userPrompt });
                this.prompt = '';
                this.loading = true;
                this.error = '';
                this.scrollToBottom();

                const requestBody = { prompt: userPrompt };
                if (this.conversationId) {
                    requestBody.conversation_id = this.conversationId;
                }

                fetch('{{ route('houses.archivist') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify(requestBody)
                })
                .then(res => res.json())
                .then(data => {
                    if (data.error) {
                        this.error = data.error;
                        this.scrollToBottom();
                    } else {
                        this.messages.push({ 
                            role: 'ai', 
                            content: data.response,
                            confirmation_required: data.confirmation_required || false
                        });
                        
                        // Store conversation ID for future messages
                        if (data.conversation_id) {
                            this.conversationId = data.conversation_id;
                        }
                        
                        if (data.house_changed) {
                            console.log('House changed, reloading...', data);
                            this.clearChat();
                            location.reload();
                        } else {
                            console.log('No house change detected', data);
                            this.saveToStorage();
                        }
                        this.scrollToBottom();
                    }
                })
                .catch(err => {
                    this.error = 'The Archivist is unresponsive. Please try again.';
                    this.scrollToBottom();
                })
                .finally(() => {
                    this.loading = false;
                });
            },

            clearChat() {
                this.prompt = '';
                this.messages = [];
                this.conversationId = null;
                this.showCreateForm = false;
                this.error = '';
                localStorage.removeItem('archivist_chat');
            }
        }
    }
    </script>
    </x-layouts.app>