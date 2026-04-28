<div x-data="archivistChat()" 
     x-init="init()"
     @set-prompt.window="prompt = $event.detail.text; ask()"
     @clear-chat.window="clearChat()"
     class="fixed bottom-6 right-6 z-50"
     @class="{'opacity-0 pointer-events-none': !open}">
    
    {{-- Chat Container --}}
    <div x-show="open"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-4 scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 translate-y-4 scale-95"
         class="absolute bottom-20 right-0 w-96 max-w-[90vw] bg-[rgba(12,10,10,0.98)] border border-[rgba(212,175,55,0.3)] rounded-xl shadow-[0_0_40px_rgba(0,0,0,0.8),0_8px_30px_rgba(0,0,0,0.5)] overflow-hidden"
         :class="{'h-[500px]': open, 'h-0': !open}">
        
        {{-- Header --}}
        <div class="flex items-center justify-between px-4 py-3 bg-gradient-to-r from-[rgba(80,20,20,0.8)] to-[rgba(40,10,10,0.9)] border-b border-[rgba(212,175,55,0.2)]">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-full bg-[rgba(139,0,0,0.3)] border border-[rgba(212,175,55,0.4)] flex items-center justify-center">
                    <svg class="w-4 h-4 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-['Cinzel'] text-sm text-[#D4AF37] tracking-wider">Three-Eyed Raven</h3>
                    <p class="text-[10px] text-[rgba(212,175,55,0.6)]">The Archivist</p>
                </div>
            </div>
            <div class="flex items-center gap-1">
                <button @click="clearChat()" 
                        title="Clear conversation"
                        class="p-1.5 rounded-md text-[rgba(212,175,55,0.5)] hover:text-[#D4AF37] hover:bg-[rgba(139,0,0,0.3)] transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 7l-.867 12.142A2 2 0 0116.136 21H7.864a2 2 0 01-1.997-1.858L5 7m5 4v4m0 0h4m-4 0l1-4h6l1 4v-4m-5 4v6m0 0h4m-4 0l1-4h6l1 4v-6"/>
                    </svg>
                </button>
                <button @click="open = false" 
                        class="p-1.5 rounded-md text-[rgba(212,175,55,0.5)] hover:text-[#D4AF37] hover:bg-[rgba(139,0,0,0.3)] transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Messages Container --}}
        <div x-ref="messagesContainer" 
             class="h-[calc(100%-140px)] overflow-y-auto px-4 py-3 space-y-3 scroll-smooth">
            
            {{-- Welcome Message --}}
            <template x-if="messages.length === 0">
                <div class="text-center py-8">
                    <div class="w-16 h-16 mx-auto mb-3 rounded-full bg-[rgba(139,0,0,0.2)] border border-[rgba(212,175,55,0.3)] flex items-center justify-center">
                        <svg class="w-8 h-8 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </div>
                    <p class="font-['Crimson_Text'] text-sm text-[#E8DCC8] italic">I am the Three-Eyed Raven,</p>
                    <p class="font-['Crimson_Text'] text-xs text-[rgba(232,220,200,0.6)] mt-1">keeper of house records and ancient lore.</p>
                    <p class="font-['Crimson_Text'] text-xs text-[rgba(232,220,200,0.4)] mt-2">Ask me about houses, or request changes to the archives.</p>
                </div>
            </template>

            {{-- Messages --}}
            <template x-for="msg in messages" :key="msg.id">
                <div :class="msg.role === 'user' ? 'ml-8' : 'mr-8'">
                    <div :class="msg.role === 'user' 
                        ? 'bg-[rgba(80,60,40,0.4)] border-[rgba(212,175,55,0.3)]' 
                        : 'bg-[rgba(40,20,20,0.4)] border-[rgba(139,0,0,0.3)]'"
                         class="border rounded-lg px-3 py-2">
                        <p x-html="msg.content" 
                           class="text-xs text-[#E8DCC8] font-['Crimson_Text'] whitespace-pre-wrap break-words"></p>
                    </div>
                </div>
            </template>

            {{-- Loading --}}
            <div x-show="loading" class="mr-8">
                <div class="bg-[rgba(40,20,20,0.4)] border border-[rgba(139,0,0,0.3)] rounded-lg px-3 py-2 flex items-center gap-2">
                    <svg class="w-4 h-4 animate-spin text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 4v5h.582m15.582 0v5h-.581m0 0A8.003 8.003 0 0112 20a8.003 8.003 0 01-7.419-3.581M4 12a8.003 8.003 0 0114.419 4.419"/>
                    </svg>
                    <span class="text-xs text-[rgba(212,175,55,0.6)] font-['Crimson_Text']">Deciphering...</span>
                </div>
            </div>

            {{-- Error --}}
            <div x-show="error" class="mx-4">
                <div class="bg-[rgba(80,20,20,0.3)] border border-[rgba(139,0,0,0.4)] rounded-lg px-3 py-2">
                    <p x-text="error" class="text-xs text-red-400 font-['Crimson_Text'] text-center"></p>
                </div>
            </div>
        </div>

        {{-- Input --}}
        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-[#050403] to-[rgba(12,10,8,0.95)] border-t border-[rgba(212,175,55,0.1)] p-3">
            <form @submit.prevent="ask" class="flex items-center gap-2">
                <button type="submit" 
                       :disabled="loading || !prompt.trim()"
                       class="bg-gradient-to-r from-[rgba(139,0,0,0.6)] to-[rgba(90,0,0,0.7)] hover:from-[rgba(168,0,0,0.8)] hover:to-[rgba(120,0,0,0.9)] disabled:from-[rgba(60,50,45,0.4)] disabled:to-[rgba(50,40,38,0.4)] text-[#E8DCC8] disabled:text-[rgba(232,220,200,0.2)] p-2 rounded-md transition-all disabled:cursor-not-allowed">
                    <svg x-show="!loading" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                    </svg>
                    <svg x-show="loading" class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 4v5h.582m15.582 0v5h-.581m0 0A8.003 8.003 0 0112 20a8.003 8.003 0 01-7.419-3.581M4 12a8.003 8.003 0 0114.419 4.419"/>
                    </svg>
                </button>
                <textarea x-model="prompt" 
                          @keydown.enter.prevent="if(!loading && prompt.trim()) ask()"
                          @keydown.shift.enter=""
                          rows="2"
                          placeholder="Speak to the Raven..."
                          class="flex-1 bg-[rgba(20,15,12,0.6)] border border-[rgba(107,90,78,0.2)] rounded-lg px-3 py-2 text-[#E8DCC8] text-[13px] font-['Crimson_Text'] placeholder-[rgba(232,220,200,0.2)] focus:border-[rgba(212,175,55,0.4)] focus:ring-1 focus:ring-[rgba(212,175,55,0.15)] transition-all resize-none"
                          style="min-height: 50px;"></textarea>
            </form>
        </div>
    </div>

    {{-- Toggle Button --}}
    <button @click="open = !open; if(open) scrollToBottom()"
            class="w-14 h-14 rounded-full bg-gradient-to-br from-[rgba(80,20,20,0.95)] to-[rgba(40,10,10,0.98)] border-2 border-[rgba(212,175,55,0.5)] shadow-[0_0_30px_rgba(139,0,0,0.5)] flex items-center justify-center hover:border-[#D4AF37] hover:shadow-[0_0_45px_rgba(212,175,55,0.5)] transition-all duration-300 hover:scale-105"
            :class="open ? 'opacity-0 pointer-events-none' : 'opacity-100'">
        <svg class="w-6 h-6 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
        </svg>
    </button>
</div>

<script>
function archivistChat() {
    return {
        open: false,
        prompt: '',
        messages: [],
        conversationId: null,
        loading: false,
        error: '',
        
        init() {
            this.loadFromStorage();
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
        
        clearChat() {
            this.messages = [];
            this.conversationId = null;
            this.error = '';
            localStorage.removeItem('archivist_chat');
        },
        
        ask() {
            if (!this.prompt.trim() || this.loading) return;
            
            const userPrompt = this.prompt;
            this.messages.push({
                id: Date.now(),
                role: 'user',
                content: userPrompt
            });
            this.prompt = '';
            this.loading = true;
            this.error = '';
            this.scrollToBottom();
            this.saveToStorage();
            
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
                        id: Date.now(),
                        role: 'ai',
                        content: data.response
                    });
                    
                    if (data.conversation_id) {
                        this.conversationId = data.conversation_id;
                    }
                    
                    if (data.house_changed) {
                        this.clearChat();
                    }
                    
                    this.saveToStorage();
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
    };
}
</script>