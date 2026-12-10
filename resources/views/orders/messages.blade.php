@push('styles')
    <link rel="stylesheet" href="{{ asset('css/order-messages.css') }}">
@endpush

<x-dashboard-shell :role="$user->hasRole('freelancer') ? 'seller' : 'buyer'" active="messages" title="Pesan">
    <div class="kh-page-head">
        <div><h1>Pesan</h1><p>Diskusikan brief dan progres dengan rekan pesananmu.</p></div>
    </div>

    <div class="order-inbox">
        <nav class="kh-card order-conversations" aria-label="Percakapan pesanan">
            <h2>Percakapan</h2>
            @forelse ($conversations as $conversation)
                @php($partner = $user->hasRole('buyer') ? $conversation->freelancer : $conversation->buyer)
                <a href="{{ route($inbox, ['order' => $conversation->id, 'page' => $conversations->currentPage()]) }}" @if ($order?->id === $conversation->id) aria-current="page" @endif>
                    <strong>{{ $partner->name }}</strong>
                    <span>{{ $conversation->order_number }} · {{ $conversation->service_name }}</span>
                    <small>{{ \Illuminate\Support\Str::limit($conversation->messages->first()?->body ?? 'Belum ada pesan', 70) }}</small>
                </a>
            @empty
                <p>Percakapan tersedia setelah pesanan dibayar.</p>
            @endforelse
            {{ $conversations->links('pagination::simple-bootstrap-5') }}
        </nav>

        @if ($order)
            @php($partner = $user->hasRole('buyer') ? $order->freelancer : $order->buyer)
            <section class="kh-card order-chat" aria-labelledby="chat-heading"
                @if (! $history->cursor()) data-order-chat data-stream="{{ route('orders.messages.stream', ['order' => $order, 'after' => $history->first()?->id ?? 0]) }}" data-user="{{ $user->id }}" @endif>
                <header class="order-chat-header">
                    <div><h2 id="chat-heading">{{ $partner->name }}</h2><p>{{ $order->order_number }} · {{ $order->service_name }}</p></div>
                    <a class="kh-link" href="{{ route('orders.show', $order) }}">Detail pesanan</a>
                </header>
                @if ($history->nextPageUrl() || $history->cursor())
                    <div class="order-chat-history">
                        @if ($history->nextPageUrl()) <a class="kh-link" href="{{ $history->nextPageUrl() }}">Pesan lebih lama</a> @endif
                        @if ($history->cursor()) <a class="kh-link" href="{{ route($inbox, ['order' => $order->id]) }}">Pesan terbaru</a> @endif
                    </div>
                @endif
                <div class="order-chat-feed" data-chat-feed role="log" aria-label="Riwayat chat" tabindex="0">
                    @forelse ($history->getCollection()->reverse() as $message)
                        <article data-message-id="{{ $message->id }}" @class(['order-chat-bubble', 'is-own' => $message->author_id === $user->id])>
                            <strong>{{ $message->author_id === $user->id ? 'Anda' : ($message->author?->name ?? 'Pengguna') }}</strong>
                            <p>{{ $message->body }}</p>
                            <time datetime="{{ $message->created_at->toIso8601String() }}">{{ $message->created_at->format('d M Y, H:i') }}</time>
                        </article>
                    @empty
                        <p class="order-chat-empty" data-chat-empty>Belum ada pesan. Mulai percakapan di bawah ini.</p>
                    @endforelse
                </div>
                @unless ($history->cursor())
                    <form class="order-chat-form" method="POST" action="{{ route('orders.messages.store', $order) }}">
                        @csrf
                        <label for="chat-message">Pesan</label>
                        <div><textarea id="chat-message" name="body" required maxlength="3000" rows="2" placeholder="Tulis pesan…">{{ old('body') }}</textarea>
                            <button type="submit" class="kh-btn kh-btn-primary">Kirim</button></div>
                        <p data-chat-status role="status">@error('body') {{ $message }} @enderror</p>
                    </form>
                @endunless
            </section>
        @else
            <section class="kh-card order-chat-empty"><h2>Belum ada percakapan</h2><p>Chat dengan pembeli atau freelancer akan muncul di sini.</p></section>
        @endif
    </div>
</x-dashboard-shell>
