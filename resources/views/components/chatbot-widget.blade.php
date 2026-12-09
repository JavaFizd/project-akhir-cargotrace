{{-- FizdTrack AI Logistics Copilot - Floating Chat Widget --}}
<style>
    #cargotrace-chat-window {
        background: #0f172a !important;
        color: #f1f5f9 !important;
    }
    #cargotrace-chat-window .text-white { color: #ffffff !important; }
    #cargotrace-chat-window .text-slate-200 { color: #e2e8f0 !important; }
    #cargotrace-chat-window .text-slate-300 { color: #cbd5e1 !important; }
    #cargotrace-chat-window .text-slate-400 { color: #94a3b8 !important; }
    #cargotrace-chat-window .text-sky-200 { color: #bae6fd !important; }
    #cargotrace-chat-window .text-sky-300 { color: #7dd3fc !important; }
    #cargotrace-chat-window .text-sky-400 { color: #38bdf8 !important; }
    #cargotrace-chat-window .text-emerald-300 { color: #6ee7b7 !important; }
    #cargotrace-chat-window .text-emerald-400 { color: #34d399 !important; }
    #cargotrace-chat-window .text-amber-300 { color: #fcd34d !important; }
    #cargotrace-chat-window .text-amber-400 { color: #fbbf24 !important; }
    #cargotrace-chat-window .text-rose-200 { color: #fecdd3 !important; }
    #cargotrace-chat-window .text-rose-300 { color: #fda4af !important; }
    #cargotrace-chat-window .text-rose-400 { color: #fb7185 !important; }
</style>
<div id="cargotrace-chatbot-root" class="notranslate pointer-events-auto fixed bottom-6 right-6 z-[9990] font-sans">
    {{-- Trigger Floating Button --}}
    <button
        id="cargotrace-chat-toggle-btn"
        type="button"
        onclick="toggleFizdTrackChat()"
        class="group relative flex items-center gap-2.5 rounded-full border border-sky-400/40 bg-gradient-to-r from-sky-600 via-ocean-800 to-slate-900 px-4 py-3 text-white shadow-2xl shadow-sky-500/30 transition-all duration-300 hover:scale-105 hover:border-sky-300 hover:shadow-sky-400/50"
        title="Buka FizdTrack AI Copilot"
    >
        {{-- Animated Ambient Pulse --}}
        <span class="absolute -inset-1 rounded-full bg-sky-400/25 blur-md group-hover:bg-sky-400/40 transition"></span>
        
        <span class="relative flex h-8 w-8 items-center justify-center rounded-full bg-sky-500/20 text-lg border border-sky-300/40 shadow-inner">
            🤖
        </span>
        <div class="relative text-left hidden sm:block">
            <span class="block text-xs font-bold leading-tight text-white tracking-wide">AI Copilot</span>
            <span class="block text-[10px] text-sky-300 font-medium leading-none">Asisten Logistik</span>
        </div>
        <span class="relative flex h-2.5 w-2.5">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-400 border border-slate-900"></span>
        </span>
    </button>

    {{-- Chat Window Panel --}}
    <div
        id="cargotrace-chat-window"
        class="hidden fixed sm:absolute bottom-4 sm:bottom-16 right-4 sm:right-0 w-[calc(100vw-2rem)] sm:w-[410px] h-[540px] max-h-[85vh] flex-col rounded-3xl border border-sky-400/30 bg-ocean-950/95 backdrop-blur-2xl shadow-2xl shadow-black/80 overflow-hidden transition-all duration-300 transform origin-bottom-right"
    >
        {{-- Header --}}
        <div class="relative flex items-center justify-between border-b border-slate-700/60 bg-gradient-to-r from-ocean-900/90 via-slate-900/90 to-ocean-950/90 px-4 py-3.5">
            <div class="flex items-center gap-3">
                <div class="relative flex h-10 w-10 items-center justify-center rounded-2xl bg-gradient-to-br from-sky-400 to-blue-600 text-xl shadow-lg shadow-sky-500/20 border border-sky-200/30">
                    🤖
                    <span class="absolute -bottom-0.5 -right-0.5 h-3 w-3 rounded-full bg-emerald-400 border-2 border-slate-900"></span>
                </div>
                <div>
                    <div class="flex items-center gap-1.5">
                        <h4 class="text-xs font-bold text-white tracking-wide">FizdTrack AI Copilot</h4>
                        <span class="rounded bg-sky-500/20 px-1.5 py-0.5 text-[9px] font-extrabold text-sky-300 border border-sky-400/30">24/7 LIVE</span>
                    </div>
                    <p class="text-[11px] text-slate-400">Pelacakan Kargo & Intelijen Risiko</p>
                </div>
            </div>
            <div class="flex items-center gap-1">
                <button
                    type="button"
                    onclick="clearFizdTrackChat()"
                    title="Bersihkan Percakapan"
                    class="rounded-lg p-1.5 text-slate-400 transition hover:bg-slate-800 hover:text-slate-200"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </button>
                <button
                    type="button"
                    onclick="toggleFizdTrackChat()"
                    title="Tutup Chat"
                    class="rounded-lg p-1.5 text-slate-400 transition hover:bg-rose-500/20 hover:text-rose-300"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Messages Timeline --}}
        <div id="cargotrace-chat-messages" class="flex-1 space-y-3 overflow-y-auto p-4 text-xs scroll-smooth">
            {{-- Welcome Bot Message --}}
            <div class="flex items-start gap-2.5">
                <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-xl bg-sky-500/20 border border-sky-400/30 text-sm">
                    🤖
                </div>
                <div class="max-w-[85%] rounded-2xl rounded-tl-none border border-slate-700/60 bg-slate-900/90 p-3 text-slate-200 shadow-md">
                    <p class="leading-relaxed">
                        Halo! Saya <b>FizdTrack AI Copilot</b>. Siap membantu Anda melacak resi kargo, memantau kendala delay, cuaca pelabuhan, dan skor risiko rantai pasok global.
                    </p>
                    <p class="mt-1.5 text-[11px] text-sky-300">
                        Coba klik perintah cepat di bawah atau ketik nomor resi Anda:
                    </p>
                </div>
            </div>
        </div>

        {{-- Interactive Suggestions Container --}}
        <div id="cargotrace-chat-suggestions" class="flex items-center gap-1.5 overflow-x-auto px-4 py-2 border-t border-slate-800/80 bg-slate-950/60 scrollbar-none">
            <button type="button" onclick="sendQuickPrompt('Cek Kargo Terkendala')" class="shrink-0 rounded-full border border-rose-500/30 bg-rose-500/10 px-2.5 py-1 text-[11px] font-semibold text-rose-300 hover:bg-rose-500/20 transition">
                ⚠️ Cek Delay Kargo
            </button>
            <button type="button" onclick="sendQuickPrompt('Cuaca Tanjung Priok')" class="shrink-0 rounded-full border border-sky-500/30 bg-sky-500/10 px-2.5 py-1 text-[11px] font-semibold text-sky-300 hover:bg-sky-500/20 transition">
                ⚓ Cuaca Priok
            </button>
            <button type="button" onclick="sendQuickPrompt('Risiko Indonesia')" class="shrink-0 rounded-full border border-amber-500/30 bg-amber-500/10 px-2.5 py-1 text-[11px] font-semibold text-amber-300 hover:bg-amber-500/20 transition">
                📈 Risiko Indonesia
            </button>
            <button type="button" onclick="sendQuickPrompt('Daftar Kargo Saya')" class="shrink-0 rounded-full border border-emerald-500/30 bg-emerald-500/10 px-2.5 py-1 text-[11px] font-semibold text-emerald-300 hover:bg-emerald-500/20 transition">
                📦 Kargo Saya
            </button>
        </div>

        {{-- Input Form --}}
        <form id="cargotrace-chat-form" onsubmit="handleChatSubmit(event)" class="border-t border-slate-700/60 bg-ocean-950 p-3">
            <div class="relative flex items-center">
                <input
                    type="text"
                    id="cargotrace-chat-input"
                    placeholder="Tanya resi (CT-...), cuaca, atau kendala..."
                    class="w-full rounded-2xl border border-slate-700 bg-slate-900/90 py-2.5 pl-3.5 pr-11 text-xs text-white placeholder-slate-400 focus:border-sky-400 focus:outline-none focus:ring-1 focus:ring-sky-400/50"
                    autocomplete="off"
                />
                <button
                    type="submit"
                    id="cargotrace-chat-send-btn"
                    title="Kirim Pesan"
                    class="absolute right-1.5 flex h-7 w-7 items-center justify-center rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 text-white shadow-md transition hover:scale-105 hover:shadow-sky-500/40 disabled:opacity-50"
                >
                    <svg class="h-3.5 w-3.5 transform rotate-90" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z" />
                    </svg>
                </button>
            </div>
            <div class="mt-1.5 flex items-center justify-between text-[10px] text-slate-500 px-1">
                <span>Didukung Telemetri Nyata MySQL + Open-Meteo</span>
                <span>Enter untuk kirim</span>
            </div>
        </form>
    </div>
</div>

<script>
    const CHATBOT_ENDPOINT = '{{ route("chatbot.message") }}';

    function escapeChatHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function getChatCsrfToken() {
        return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
    }

    function toggleFizdTrackChat() {
        const win = document.getElementById('cargotrace-chat-window');
        if (!win) return;
        const isHidden = win.classList.contains('hidden');
        if (isHidden) {
            win.classList.remove('hidden');
            win.classList.add('flex');
            document.getElementById('cargotrace-chat-input')?.focus();
            scrollChatToBottom();
        } else {
            win.classList.add('hidden');
            win.classList.remove('flex');
        }
    }

    function scrollChatToBottom() {
        const container = document.getElementById('cargotrace-chat-messages');
        if (container) {
            container.scrollTop = container.scrollHeight;
        }
    }

    function appendUserMessage(text) {
        const container = document.getElementById('cargotrace-chat-messages');
        if (!container) return;

        const div = document.createElement('div');
        div.className = 'flex justify-end';
        div.innerHTML = `
            <div class="max-w-[85%] rounded-2xl rounded-tr-none bg-gradient-to-r from-sky-600 to-blue-600 p-3 text-white shadow-md text-xs leading-relaxed">
                ${escapeChatHtml(text)}
            </div>
        `;
        container.appendChild(div);
        scrollChatToBottom();
    }

    function appendBotMessage(data) {
        const container = document.getElementById('cargotrace-chat-messages');
        if (!container) return;

        const div = document.createElement('div');
        div.className = 'flex items-start gap-2.5';

        let innerContent = '';
        if (data.type === 'card' && data.html) {
            innerContent = data.html;
        } else {
            // Simple markdown formatting
            let text = escapeChatHtml(data.text || '');
            text = text.replace(/\*\*(.*?)\*\*/g, '<b>$1</b>');
            text = text.replace(/`(.*?)`/g, '<code class="bg-slate-800 px-1 py-0.5 rounded text-sky-300 font-mono text-[11px]">$1</code>');
            text = text.replace(/\n/g, '<br/>');
            innerContent = `<p class="leading-relaxed">${text}</p>`;
        }

        div.innerHTML = `
            <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-xl bg-sky-500/20 border border-sky-400/30 text-sm">
                🤖
            </div>
            <div class="max-w-[85%] rounded-2xl rounded-tl-none border border-slate-700/60 bg-slate-900/90 p-3 text-slate-200 shadow-md">
                ${innerContent}
            </div>
        `;
        container.appendChild(div);

        // Update suggestions
        if (Array.isArray(data.suggestions) && data.suggestions.length > 0) {
            updateSuggestionChips(data.suggestions);
        }

        scrollChatToBottom();
    }

    function showTypingIndicator() {
        const container = document.getElementById('cargotrace-chat-messages');
        if (!container) return null;

        const div = document.createElement('div');
        div.id = 'cargotrace-typing-indicator';
        div.className = 'flex items-start gap-2.5';
        div.innerHTML = `
            <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-xl bg-sky-500/20 border border-sky-400/30 text-sm">
                🤖
            </div>
            <div class="rounded-2xl rounded-tl-none border border-slate-700/60 bg-slate-900/90 px-3.5 py-2.5 text-slate-300 shadow-md flex items-center gap-1.5">
                <span class="h-1.5 w-1.5 rounded-full bg-sky-400 animate-bounce"></span>
                <span class="h-1.5 w-1.5 rounded-full bg-sky-400 animate-bounce [animation-delay:0.2s]"></span>
                <span class="h-1.5 w-1.5 rounded-full bg-sky-400 animate-bounce [animation-delay:0.4s]"></span>
            </div>
        `;
        container.appendChild(div);
        scrollChatToBottom();
        return div;
    }

    function removeTypingIndicator() {
        const el = document.getElementById('cargotrace-typing-indicator');
        if (el) el.remove();
    }

    function updateSuggestionChips(suggestions) {
        const wrapper = document.getElementById('cargotrace-chat-suggestions');
        if (!wrapper) return;

        wrapper.innerHTML = suggestions.map((s) => {
            return `
                <button
                    type="button"
                    onclick="sendQuickPrompt('${escapeChatHtml(s)}')"
                    class="shrink-0 rounded-full border border-sky-500/30 bg-sky-500/10 px-2.5 py-1 text-[11px] font-semibold text-sky-300 hover:bg-sky-500/20 transition"
                >
                    ${escapeChatHtml(s)}
                </button>
            `;
        }).join('');
    }

    async function handleChatSubmit(e) {
        if (e) e.preventDefault();
        const input = document.getElementById('cargotrace-chat-input');
        if (!input) return;

        const text = input.value.trim();
        if (!text) return;

        input.value = '';
        appendUserMessage(text);
        showTypingIndicator();

        try {
            const res = await fetch(CHATBOT_ENDPOINT, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': getChatCsrfToken(),
                },
                body: JSON.stringify({ message: text }),
            });

            removeTypingIndicator();

            if (!res.ok) {
                appendBotMessage({
                    type: 'text',
                    text: '⚠️ Terjadi gangguan saat menghubungi server. Silakan coba kembali sesaat lagi.',
                });
                return;
            }

            const json = await res.json();
            if (json?.success && json?.data) {
                appendBotMessage(json.data);
            }
        } catch (err) {
            removeTypingIndicator();
            appendBotMessage({
                type: 'text',
                text: '⚠️ Koneksi jaringan terputus. Pastikan server lokal Anda aktif.',
            });
        }
    }

    function sendQuickPrompt(promptText) {
        const input = document.getElementById('cargotrace-chat-input');
        if (input) {
            input.value = promptText;
            handleChatSubmit();
        }
    }

    function clearFizdTrackChat() {
        const container = document.getElementById('cargotrace-chat-messages');
        if (!container) return;
        container.innerHTML = `
            <div class="flex items-start gap-2.5">
                <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-xl bg-sky-500/20 border border-sky-400/30 text-sm">
                    🤖
                </div>
                <div class="max-w-[85%] rounded-2xl rounded-tl-none border border-slate-700/60 bg-slate-900/90 p-3 text-slate-200 shadow-md">
                    <p class="leading-relaxed">
                        Percakapan telah dibersihkan. Silakan tanyakan resi, cuaca pelabuhan, atau kendala delay kargo Anda!
                    </p>
                </div>
            </div>
        `;
        updateSuggestionChips(['Cek Kargo Terkendala', 'Cuaca Tanjung Priok', 'Risiko Indonesia', 'Daftar Kargo Saya']);
    }
</script>
