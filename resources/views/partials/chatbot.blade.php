<div class="fixed bottom-4 right-4 z-50">
    <button id="chatbot-toggle" type="button" aria-expanded="false" aria-controls="chatbot-panel"
        class="flex h-14 w-14 items-center justify-center rounded-full bg-brand text-white shadow-lg transition hover:bg-brand-dark focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2"
        aria-label="Buka asisten usaha">
        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-6 w-6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8M8 14h5m-8 6 1.5-3.5A8 8 0 1 1 12 20H5Z" />
        </svg>
    </button>

    <section id="chatbot-panel" hidden aria-hidden="true" style="display: none;" role="region" aria-labelledby="chatbot-title"
        class="absolute bottom-16 right-0 flex h-[min(34rem,calc(100vh-7rem))] w-[min(24rem,calc(100vw-2rem))] flex-col overflow-hidden rounded-xl border border-slate-200 bg-white shadow-2xl">
        <header class="flex items-center justify-between bg-ink px-4 py-3 text-white">
            <div>
                <h2 id="chatbot-title" class="font-bold">Asisten Usaha</h2>
                <p class="text-xs text-slate-300">Didukung Gemini</p>
            </div>
            <button id="chatbot-close" type="button" class="rounded p-2 text-slate-200 hover:bg-white/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white" aria-label="Tutup chatbot">
                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-5 w-5">
                    <path stroke-linecap="round" d="m6 6 12 12M18 6 6 18" />
                </svg>
            </button>
        </header>

        <div id="chatbot-messages" role="log" aria-live="polite" aria-relevant="additions" class="flex-1 space-y-3 overflow-y-auto p-4">
            <p class="max-w-[90%] rounded-lg bg-slate-100 px-3 py-2 text-sm text-slate-700">
                Halo! Saya siap membantu pertanyaan seputar pengelolaan dan pengembangan usaha Anda.
            </p>
        </div>

        <form id="chatbot-form" class="border-t border-slate-200 p-3">
            <p id="chatbot-error" role="alert" class="mb-2 hidden text-xs text-red-700"></p>
            <label for="chatbot-input" class="sr-only">Tulis pertanyaan</label>
            <div class="flex items-end gap-2">
                <textarea id="chatbot-input" rows="2" maxlength="2000" required
                    placeholder="Tulis pertanyaan..."
                    class="min-h-10 flex-1 resize-none rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/30"></textarea>
                <button id="chatbot-send" type="submit" class="btn shrink-0 px-3" aria-label="Kirim pertanyaan">Kirim</button>
            </div>
            <p class="mt-2 text-[11px] text-slate-500">Chatbot mengirim pesan dan ringkasan kuesioner terbaru ke Gemini. Jawaban AI dapat keliru; jangan kirim data pribadi atau rahasia.</p>
        </form>
    </section>
</div>

@push('scripts')
    <script>
        (() => {
            const toggle = document.getElementById('chatbot-toggle');
            const panel = document.getElementById('chatbot-panel');
            const close = document.getElementById('chatbot-close');
            const form = document.getElementById('chatbot-form');
            const input = document.getElementById('chatbot-input');
            const send = document.getElementById('chatbot-send');
            const messagesElement = document.getElementById('chatbot-messages');
            const errorElement = document.getElementById('chatbot-error');
            const history = [];

            const setOpen = (open) => {
                panel.hidden = !open;
                panel.style.display = open ? 'flex' : 'none';
                panel.setAttribute('aria-hidden', String(!open));
                toggle.setAttribute('aria-expanded', String(open));
                if (open) input.focus();
                else toggle.focus();
            };

            const addMessage = (text, role) => {
                const message = document.createElement('p');
                message.className = role === 'user'
                    ? 'ml-auto max-w-[90%] whitespace-pre-wrap break-words rounded-lg bg-brand px-3 py-2 text-sm text-white'
                    : 'max-w-[90%] whitespace-pre-wrap break-words rounded-lg bg-slate-100 px-3 py-2 text-sm text-slate-700';
                message.textContent = text;
                messagesElement.appendChild(message);
                messagesElement.scrollTop = messagesElement.scrollHeight;
                return message;
            };

            toggle.addEventListener('click', () => setOpen(panel.hidden));
            close.addEventListener('click', () => setOpen(false));
            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && !panel.hidden) setOpen(false);
            });

            form.addEventListener('submit', async (event) => {
                event.preventDefault();
                const text = input.value.trim();
                if (!text || send.disabled) return;

                history.push({ role: 'user', text });
                if (history.length > 10) history.splice(0, 2);
                addMessage(text, 'user');
                input.value = '';
                errorElement.hidden = true;
                errorElement.classList.add('hidden');
                send.disabled = true;
                input.disabled = true;
                const pending = addMessage('Sedang menyiapkan jawaban...', 'model');

                try {
                    const response = await fetch(@json(route('chatbot.reply', [], false)), {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                        body: JSON.stringify({ messages: history }),
                    });
                    const data = await response.json().catch(() => ({}));

                    if (!response.ok) throw new Error(data.message || 'Chatbot tidak dapat menjawab saat ini.');
                    if (typeof data.reply !== 'string' || !data.reply.trim()) {
                        throw new Error('Chatbot tidak mengirim jawaban. Silakan coba lagi.');
                    }

                    pending.textContent = data.reply;
                    history.push({ role: 'model', text: data.reply });
                    if (history.length > 10) history.splice(0, 2);
                } catch (error) {
                    pending.remove();
                    errorElement.textContent = error.message || 'Terjadi kesalahan. Silakan coba lagi.';
                    errorElement.hidden = false;
                    errorElement.classList.remove('hidden');
                } finally {
                    send.disabled = false;
                    input.disabled = false;
                    input.focus();
                }
            });
        })();
    </script>
@endpush
