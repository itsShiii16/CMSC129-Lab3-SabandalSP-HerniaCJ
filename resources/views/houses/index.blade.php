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

    {{-- 🏛️ Archivist Side Chat & Toggle --}}
    <div x-data="archivist()" 
         @open-archivist-modal.window="open = true; minimized = false; scrollToBottom()"
         @close-archivist-modal.window="open = false"
         class="fixed bottom-6 right-6 z-50 flex flex-col items-end gap-4 pointer-events-none">
        
        {{-- Chat Widget Content --}}
        <div x-show="open"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-10 scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
             x-transition:leave-end="opacity-0 translate-y-10 scale-95"
             class="bg-[#1A1512] border border-[rgba(184,134,11,0.4)] rounded-lg shadow-[0_10px_40px_rgba(0,0,0,0.5)] w-[350px] sm:w-[400px] flex flex-col overflow-hidden transition-all duration-300 pointer-events-auto"
             :class="minimized ? 'h-[52px]' : 'h-[600px] max-h-[75vh]'"
             style="display: none;">
            
            {{-- Header (Click to minimize/maximize) --}}
            <div @click="minimized = !minimized" 
                 class="bg-gradient-to-r from-[rgba(139,0,0,0.4)] to-[rgba(184,134,11,0.3)] px-4 py-3 border-b border-[rgba(184,134,11,0.3)] cursor-pointer flex items-center justify-between hover:from-[rgba(139,0,0,0.5)] hover:to-[rgba(184,134,11,0.4)] transition-colors h-[52px] shrink-0">
                <div class="flex items-center gap-2">
                    <h2 class="font-['Cinzel'] text-sm font-bold text-[var(--gold)] tracking-widest flex items-center gap-2">
                        🏛️ The Three-Eyed Raven
                    </h2>
                </div>
                <div class="flex items-center gap-1">
                    <button type="button" class="text-[rgba(232,220,200,0.6)] hover:text-[#E8DCC8] p-1 transition-colors" title="Minimize/Maximize">
                        <svg x-show="!minimized" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        <svg x-show="minimized" style="display: none;" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/></svg>
                    </button>
                    <button type="button" @click.stop="open = false" class="text-[rgba(232,220,200,0.6)] hover:text-[#E8DCC8] p-1 transition-colors ml-1" title="Close">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>

            {{-- Chat Body --}}
            <div class="flex-1 flex flex-col min-h-0" x-show="!minimized">

            {{-- Chat Messages --}}
            <div class="p-6 overflow-y-auto h-[50vh] bg-[#110E0C] scroll-smooth" x-ref="messagesContainer">
                {{-- Welcome Message --}}
                <div x-show="messages.length === 0" class="text-center text-[rgba(232,220,200,0.6)] font-['Crimson_Text'] italic mt-10">
                    Ask a question to the Three-Eyed Raven...
                </div>

                <template x-for="(msg, index) in messages" :key="index">
                    <div :class="msg.role === 'user' ? 'flex justify-end mb-4' : 'flex justify-start mb-4'">
                        <div :class="msg.role === 'user' ? 'bg-[rgba(139,0,0,0.3)] border border-[rgba(139,0,0,0.6)] rounded-l-lg rounded-tr-lg max-w-[80%] p-4 shadow-md' : 'bg-[#0D0B09]/80 border border-[rgba(107,90,78,0.4)] rounded-r-lg rounded-tl-lg max-w-[90%] p-4 shadow-md'">
                            <template x-if="msg.role === 'user'">
                                <p class="font-['Crimson_Text'] text-[#E8DCC8] text-sm whitespace-pre-wrap" x-text="msg.content"></p>
                            </template>
                            <template x-if="msg.role === 'ai'">
                                <div>
                                    <div class="font-['Crimson_Text'] text-[#E8DCC8] text-sm leading-relaxed space-y-3 [&_h1]:text-lg [&_h1]:font-['Cinzel'] [&_h1]:font-bold [&_h1]:mb-2 [&_h2]:text-base [&_h2]:font-['Cinzel'] [&_h2]:font-semibold [&_h2]:mb-2 [&_p]:mb-2 [&_ul]:list-disc [&_ul]:list-inside [&_ul]:mb-2 [&_ol]:list-decimal [&_ol]:list-inside [&_ol]:mb-2 [&_li]:mb-1 [&_strong]:font-bold [&_em]:italic [&_code]:bg-[rgba(107,90,78,0.3)] [&_code]:px-1 [&_code]:rounded [&_code]:text-sm [&_blockquote]:border-l-2 [&_blockquote]:border-[rgba(139,0,0,0.6)] [&_blockquote]:pl-3 [&_blockquote]:italic" x-html="msg.content"></div>
                                    <template x-if="msg.confirmation_required">
                                        <div class="mt-4 flex gap-3">
                                            <button @click="prompt = 'YES'; ask()" class="bg-red-900/80 hover:bg-red-800 text-white font-['Cinzel'] text-xs tracking-wider px-4 py-2 rounded border border-red-700 transition-colors shadow-sm">Yes, Delete</button>
                                            <button @click="prompt = 'NO'; ask()" class="bg-[#1A1512] hover:bg-[#2A231E] text-[#E8DCC8] font-['Cinzel'] text-xs tracking-wider px-4 py-2 rounded border border-[rgba(107,90,78,0.6)] transition-colors shadow-sm">No, Cancel</button>
                                        </div>
                                    </template>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>

                {{-- Loading Indicator --}}
                <div x-show="loading" class="flex justify-start mb-4">
                    <div class="bg-[#0D0B09]/80 border border-[rgba(107,90,78,0.4)] rounded-r-lg rounded-tl-lg max-w-[80%] p-4 shadow-md">
                        <p class="font-['Crimson_Text'] text-[rgba(232,220,200,0.6)] text-sm italic animate-pulse">The Archivist is thinking...</p>
                    </div>
                </div>

                {{-- Error --}}
                <div x-show="error" class="flex justify-center mb-4">
                    <div class="bg-red-900/20 border border-red-800 rounded p-4 shadow-md w-full">
                        <p x-text="error" class="text-red-400 font-['Crimson_Text'] text-sm text-center"></p>
                    </div>
                </div>
            </div>

            {{-- Query Input --}}
            <div class="p-4 border-t border-[rgba(107,90,78,0.3)] bg-[#1A1512]">
                <form @submit.prevent="ask">
                    <textarea x-model="prompt" 
                              @keydown.enter.exact.prevent="if(!loading) ask()"
                              rows="2"
                              placeholder="Ask the archivist... (Shift+Enter for newline)"
                              class="w-full bg-[#0D0B09] border border-[rgba(107,90,78,0.4)] rounded p-3 text-[#E8DCC8] placeholder-[rgba(232,220,200,0.3)] font-['Crimson_Text'] text-sm focus:ring-1 focus:ring-[var(--gold)] focus:border-[var(--gold)] resize-none"></textarea>
                    <div class="flex justify-end mt-2">
                        <button type="submit" 
                                :disabled="loading"
                                class="bg-gradient-to-br from-[rgba(139,0,0,0.8)] to-[rgba(90,0,0,0.9)] border border-[rgba(139,0,0,0.6)] text-[#E8DCC8] font-['Cinzel'] text-[10px] tracking-[0.2em] uppercase px-4 py-2 rounded-sm hover:from-[rgba(168,0,0,0.9)] hover:to-[#780000] disabled:opacity-50 disabled:cursor-not-allowed transition-all">
                            <span x-show="!loading">Consult</span>
                            <span x-show="loading">...</span>
                        </button>
                    </div>
                </form>
            </div>
            </div>
        </div>

        {{-- Floating Toggle Button --}}
        <button @click="open = !open; if(open) { minimized = false; scrollToBottom(); }"
                class="bg-gradient-to-br from-[rgba(139,0,0,0.9)] to-[#780000] border border-[rgba(184,134,11,0.6)] text-[#E8DCC8] w-14 h-14 rounded-full shadow-[0_0_20px_rgba(139,0,0,0.6)] flex items-center justify-center hover:scale-110 transition-transform pointer-events-auto group">
            <svg x-show="!open" class="w-6 h-6 group-hover:animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
            </svg>
            <svg x-show="open" style="display: none;" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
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
            error: '',
            loading: false,

            scrollToBottom() {
                this.$nextTick(() => {
                    const container = this.$refs.messagesContainer;
                    if (container) {
                        container.scrollTop = container.scrollHeight;
                    }
                });
            },

            ask() {
                if (!this.prompt.trim() || this.loading) return;

                const userPrompt = this.prompt;
                this.messages.push({ role: 'user', content: userPrompt });
                this.prompt = '';
                this.loading = true;
                this.error = '';
                this.scrollToBottom();

                fetch('{{ route('houses.archivist') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ prompt: userPrompt })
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
            }
        }
    }
    </script>
</x-layouts.app>