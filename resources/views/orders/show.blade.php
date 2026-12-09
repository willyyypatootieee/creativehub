@extends('layouts.app')

@section('title', $order->order_number.' | KreatifHub')
@section('styles')<link rel="stylesheet" href="{{ asset('css/marketplace.css') }}">@endsection

@section('content')
    @php
        $paid = $order->payment_status === 'paid';
        $work = $order->work_status;
        $workLabels = ['in_progress' => 'Dikerjakan', 'delivered' => 'Dikirim', 'revision_requested' => 'Revisi diminta', 'completed' => 'Selesai', 'disputed' => 'Dalam peninjauan', 'cancelled' => 'Dibatalkan'];
        $paymentLabels = ['pending' => 'Menunggu pembayaran', 'paid' => 'Lunas', 'failed' => 'Gagal', 'refunded' => 'Pengembalian dana tercatat'];
        $activityLabels = ['message' => 'Pesan', 'deliver' => 'Pengiriman', 'revise' => 'Permintaan revisi', 'accept' => 'Pekerjaan diterima', 'dispute' => 'Permintaan bantuan / pembatalan', 'resume' => 'Pekerjaan dilanjutkan', 'refund' => 'Pengembalian dana dicatat', 'payout' => 'Pencairan dicatat'];
    @endphp
    <main class="market-wrap workspace">
        <a href="{{ $isAdmin ? route('admin.dashboard') : route('orders.index') }}">← Kembali ke pesanan</a>
        <header><p>{{ $order->order_number }}</p><h1>{{ $order->service_name }}</h1></header>
        @if (session('success')) <p role="status">{{ session('success') }}</p> @endif
        @if ($errors->any()) <ul role="alert">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul> @endif
        <div class="workspace-grid">
            <section class="market-panel">
                <h2>Ruang kerja</h2>
                <p>{{ $order->service_description }}</p>
                @if (filled($order->buyer_notes)) <p><strong>Brief:</strong> {{ $order->buyer_notes }}</p> @endif
                <h3>Aktivitas</h3>
                @forelse ($order->activities as $activity)
                    <article class="market-activity">
                        <strong>{{ $activityLabels[$activity->type] }} · {{ $activity->author->name }}</strong>
                        <small>{{ $activity->created_at->format('d M Y, H:i') }}</small>
                        @if ($activity->body) <p>{{ $activity->body }}</p> @endif
                        @if ($activity->file_path) <a href="{{ route('orders.download', [$order, $activity]) }}">Unduh {{ $activity->file_name }}</a> @endif
                    </article>
                @empty
                    <p>Belum ada aktivitas.</p>
                @endforelse
                @if ($paid && ($isBuyer || $isSeller) && $order->freelancer_id)
                    <form method="POST" action="{{ route('orders.update', [$order, 'message']) }}">
                        @csrf
                        <label>Pesan <textarea name="body" required maxlength="3000" rows="3"></textarea></label>
                        <button type="submit">Kirim pesan</button>
                    </form>
                @endif
                @if ($order->review)
                    <div class="market-activity"><strong>★ {{ $order->review->rating }}/5 · Ulasan terverifikasi</strong><p>{{ $order->review->body }}</p></div>
                @endif
            </section>
            <aside class="market-panel">
                <h2>Detail pesanan</h2>
                <p><strong>{{ $paymentLabels[$order->payment_status] ?? $order->payment_status }}</strong> · Rp{{ number_format($order->gross_amount, 0, ',', '.') }}</p>
                @if ($paid || $work === 'cancelled') <p>{{ $workLabels[$work] }}</p> @endif
                @if ($order->freelancer) <p>Kreator: {{ $order->freelancer->name }}</p> @endif
                @if ($order->delivery_days) <p>Estimasi: {{ $order->delivery_days }} hari</p> @endif
                @if ($isBuyer && $order->payment_status === 'pending' && $order->snap_redirect_url)
                    <a class="market-button" href="{{ $order->snap_redirect_url }}">Lanjutkan pembayaran</a>
                @endif
                @if ($paid && $isSeller && in_array($work, ['in_progress', 'revision_requested'], true))
                    <form method="POST" enctype="multipart/form-data" action="{{ route('orders.update', [$order, 'deliver']) }}">
                        @csrf
                        <label>File hasil (maks. 20 MB) <input required type="file" name="delivery" accept=".zip,.pdf,.jpg,.jpeg,.png,.webp,.mp4"></label>
                        <label>Catatan <textarea name="body" maxlength="3000"></textarea></label>
                        <button type="submit">Kirim hasil</button>
                    </form>
                @endif
                @if ($paid && $isBuyer && $work === 'delivered')
                    <form method="POST" action="{{ route('orders.update', [$order, 'accept']) }}">@csrf<button type="submit">Terima hasil</button></form>
                    <form method="POST" action="{{ route('orders.update', [$order, 'revise']) }}">@csrf<label>Catatan revisi <textarea name="body" required maxlength="3000"></textarea></label><button type="submit">Minta revisi</button></form>
                @endif
                @if ($paid && $isBuyer && $work === 'completed' && $order->listing_id && ! $order->review)
                    <form method="POST" action="{{ route('orders.update', [$order, 'review']) }}">
                        @csrf
                        <label>Rating <select name="rating" required>@foreach (range(5, 1) as $rating)<option>{{ $rating }}</option>@endforeach</select></label>
                        <label>Ulasan publik <textarea name="body" required maxlength="3000"></textarea></label>
                        <button type="submit">Kirim ulasan</button>
                    </form>
                @endif
                @if ($paid && $isBuyer && $order->freelancer_id && in_array($work, ['in_progress', 'delivered', 'revision_requested'], true))
                    <details><summary>Minta bantuan atau pembatalan</summary>
                        <form method="POST" action="{{ route('orders.update', [$order, 'dispute']) }}">@csrf<label>Alasan <textarea name="body" required maxlength="3000"></textarea></label><button type="submit">Kirim ke admin</button></form>
                    </details>
                @endif
                @if ($isAdmin && $paid && $work === 'disputed')
                    <p>Selesaikan sengketa dengan melanjutkan pekerjaan atau mencatat refund yang sudah dikonfirmasi di Midtrans.</p>
                    @foreach (['resume' => 'Lanjutkan pekerjaan', 'refund' => 'Catat refund eksternal'] as $action => $label)
                        <form method="POST" action="{{ route('orders.update', [$order, $action]) }}">@csrf<label>Catatan / referensi <textarea name="body" required maxlength="3000"></textarea></label><button type="submit">{{ $label }}</button></form>
                    @endforeach
                @endif
                @if ($order->freelancer_id && ($isAdmin || $isSeller))
                    <p>Bagian kreator: Rp{{ number_format($order->creator_amount, 0, ',', '.') }} · {{ ['held' => 'Belum dicairkan', 'recorded' => 'Pencairan tercatat', 'cancelled' => 'Dibatalkan'][$order->payout_status] }}</p>
                @endif
                @if ($isAdmin && $paid && $work === 'completed' && $order->freelancer_id && $order->payout_status === 'held')
                    <form method="POST" action="{{ route('orders.update', [$order, 'payout']) }}">@csrf<label>Referensi transfer eksternal <textarea name="body" required maxlength="3000"></textarea></label><button type="submit">Catat pencairan</button></form>
                @endif
            </aside>
        </div>
    </main>
@endsection
