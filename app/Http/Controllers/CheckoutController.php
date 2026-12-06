<?php

namespace App\Http\Controllers;

use App\Models\ServiceOrder;
use App\Payments\MidtransSnapService;
use App\Services\CatalogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class CheckoutController extends Controller
{
    public function __construct(
        private CatalogService $catalog,
        private MidtransSnapService $midtrans,
    ) {}

    public function store(int $product): RedirectResponse
    {
        abort_unless($catalogProduct = $this->catalog->findProduct($product), 404);

        $grossAmount = $catalogProduct['amount'];
        $order = ServiceOrder::create([
            'buyer_id' => auth()->id(),
            'catalog_product_id' => $product,
            'order_number' => 'KH-'.Str::upper(Str::ulid()),
            'service_name' => $catalogProduct['name'],
            'gross_amount' => $grossAmount,
            'platform_fee' => (int) round($grossAmount * 0.10),
            'creator_amount' => (int) round($grossAmount * 0.90),
        ]);

        try {
            $transaction = $this->midtrans->createTransaction($order->load('buyer'));
        } catch (Throwable $exception) {
            $order->delete();

            return back()->withErrors(['payment' => $exception->getMessage()]);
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
            ->with('payment_notice', 'Pembayaran belum selesai. Kamu dapat melanjutkan dari riwayat pesanan setelah fitur tersebut tersedia.');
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
