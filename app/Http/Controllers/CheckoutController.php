<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\ServiceOrder;
use App\Payments\MidtransSnapService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;

class CheckoutController extends Controller
{
    public function __construct(
        private MidtransSnapService $midtrans,
    ) {}

    public function show(Request $request, Listing $product): View
    {
        abort_unless($product->status === 'published', 404);

        return view('checkout.index', [
            'listing' => $product->load('freelancer'),
            'buyer' => $request->user(),
        ]);
    }

    public function store(Request $request, Listing $product): RedirectResponse
    {
        abort_unless($product->status === 'published', 404);

        $validated = $request->validate([
            'buyer_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $grossAmount = $product->price;
        $platformFee = (int) round($grossAmount * 0.10);
        $order = ServiceOrder::create([
            'buyer_id' => $request->user()->id,
            'catalog_product_id' => $product->id,
            'listing_id' => $product->id,
            'freelancer_id' => $product->freelancer_id,
            'order_number' => 'KH-'.Str::upper(Str::ulid()),
            'service_name' => $product->title,
            'service_description' => $product->description,
            'delivery_days' => $product->delivery_days,
            'buyer_notes' => $validated['buyer_notes'] ?? null,
            'gross_amount' => $grossAmount,
            'platform_fee' => $platformFee,
            'creator_amount' => $grossAmount - $platformFee,
        ]);

        try {
            $transaction = $this->midtrans->createTransaction($order->load('buyer'));
        } catch (ConnectionException $exception) {
            report($exception);

            return to_route('orders.show', $order)
                ->with('success', 'Midtrans belum mengonfirmasi sesi pembayaran. Periksa status pesanan sebelum mencoba kembali.');
        } catch (RuntimeException $exception) {
            $order->delete();

            return to_route('checkout.show', $product)
                ->withErrors(['payment' => $exception->getMessage()])
                ->withInput($validated);
        }

        $order->update([
            'snap_token' => $transaction['token'],
            'snap_redirect_url' => $transaction['redirect_url'],
        ]);

        return redirect()->away($transaction['redirect_url']);
    }

    public function finish(ServiceOrder $order): View
    {
        $this->authorizeOrder($order);

        return view('checkout.status', compact('order'));
    }

    public function unfinish(ServiceOrder $order): RedirectResponse
    {
        $this->authorizeOrder($order);

        return to_route('checkout.finish', $order)
            ->with('payment_notice', 'Pembayaran belum selesai. Jika masih menunggu, kamu bisa melanjutkan pembayaran dari halaman ini.');
    }

    public function error(ServiceOrder $order): RedirectResponse
    {
        $this->authorizeOrder($order);

        return to_route('checkout.finish', $order)
            ->with('payment_notice', 'Pembayaran tidak dapat diproses. Silakan coba lagi.');
    }

    private function authorizeOrder(ServiceOrder $order): void
    {
        abort_unless($order->buyer_id === auth()->id(), 403);
    }
}
