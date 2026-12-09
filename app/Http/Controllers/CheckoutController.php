<?php

namespace App\Http\Controllers;

use App\Exceptions\MidtransCheckoutRejected;
use App\Models\Listing;
use App\Models\ServiceOrder;
use App\Payments\MidtransOrderPayment;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;

class CheckoutController extends Controller
{
    public function __construct(
        private MidtransOrderPayment $payments,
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

        $order = $this->payments->createOrder($request->user(), $product, $validated['buyer_notes'] ?? null);

        try {
            $redirectUrl = $this->payments->startCheckout($order);
        } catch (MidtransCheckoutRejected $exception) {
            ServiceOrder::query()->whereKey($order->id)->pending()->delete();

            return to_route('checkout.show', $product)
                ->withErrors(['payment' => $exception->getMessage()])
                ->withInput($validated);
        } catch (ConnectionException|RuntimeException $exception) {
            report($exception);

            return to_route('orders.show', $order)
                ->with('success', 'Midtrans belum mengonfirmasi sesi pembayaran. Periksa status pesanan sebelum mencoba kembali.');
        }

        return redirect()->away($redirectUrl);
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
