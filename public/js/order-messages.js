export function initializeChat() {
    const chat = document.querySelector('[data-order-chat]');
    if (!chat || !('EventSource' in window)) return;
    const feed = chat.querySelector('[data-chat-feed]');
    const form = chat.querySelector('form');
    const input = form.elements.body;
    const submit = form.querySelector('button');
    const status = chat.querySelector('[data-chat-status]');
    const streamUrl = new URL(chat.dataset.stream);
    let cursor = Number(streamUrl.searchParams.get('after'));
    let stream;
    let closed = false;
    let disposed = false;

    function connect() {
        if (stream || closed || disposed || submit.disabled || document.hidden) return;

        streamUrl.searchParams.set('after', cursor);
        stream = new EventSource(streamUrl);
        stream.addEventListener('chat-message', (event) => {
            const message = JSON.parse(event.data);
            cursor = message.id;
            render(message);
        });
        stream.onerror = () => {
            if (stream?.readyState === EventSource.CLOSED) closeChat();
        };
    }

    function render(message) {
        if (feed.querySelector(`[data-message-id="${message.id}"]`)) return;

        const own = String(message.author_id) === chat.dataset.user;
        const nearBottom = feed.scrollHeight - feed.scrollTop - feed.clientHeight < 60;
        const bubble = document.createElement('article');
        bubble.className = own ? 'order-chat-bubble is-own' : 'order-chat-bubble';
        bubble.dataset.messageId = message.id;
        const author = document.createElement('strong');
        author.textContent = own ? 'Anda' : message.author;
        const body = document.createElement('p');
        body.textContent = message.body;
        const time = document.createElement('time');
        time.dateTime = message.sent_at;
        time.textContent = message.time;
        bubble.append(author, body, time);
        feed.querySelector('[data-chat-empty]')?.remove();
        const next = [...feed.children].find((entry) => Number(entry.dataset.messageId) > message.id);
        feed.insertBefore(bubble, next ?? null);
        if (own || nearBottom) feed.scrollTop = feed.scrollHeight;
    }

    function disconnect() {
        stream?.close();
        stream = null;
    }

    function closeChat() {
        disconnect();
        closed = true;
        submit.disabled = true;
        status.textContent = 'Chat tidak tersedia. Muat ulang halaman untuk melihat status pesanan.';
    }

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (submit.disabled) return;

        disconnect();
        submit.disabled = true;
        status.textContent = 'Mengirim…';
        const data = new FormData(form);
        try {
            const response = await fetch(form.action, { method: 'POST', body: data, headers: { Accept: 'application/json' } });
            if (response.status === 404 || response.status === 401 || response.status === 419) {
                closeChat();
            } else if (response.ok) {
                render((await response.json()).message);
                if (input.value === data.get('body')) input.value = '';
                status.textContent = 'Pesan terkirim.';
            } else {
                const result = await response.json();
                status.textContent = result.errors?.body?.[0] ?? 'Pesan gagal dikirim. Coba lagi.';
            }
        } catch {
            status.textContent = 'Pengiriman belum terkonfirmasi. Periksa chat sebelum mengirim ulang.';
        } finally {
            submit.disabled = closed;
            connect();
        }
    });

    feed.scrollTop = feed.scrollHeight;
    connect();
    const lifecycle = new AbortController();
    const options = { signal: lifecycle.signal };
    window.addEventListener('pagehide', disconnect, options);
    window.addEventListener('pageshow', connect, options);
    document.addEventListener('visibilitychange', () => document.hidden ? disconnect() : connect(), options);

    return () => {
        disposed = true;
        lifecycle.abort();
        disconnect();
    };
}
