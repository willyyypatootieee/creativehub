<?php

namespace App\Payments;

use App\Models\Listing;
use App\Models\ServiceOrder;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class MidtransOrderPayment
{
    public function __construct(private MidtransSnapService $midtrans) {}

    public function createOrder(User $buyer, Listing $listing, ?string $notes): ServiceOrder
    {
        $platformFee = (int) round($listing->price * 0.10);

        return ServiceOrder::create([
            'buyer_id' => $buyer->id,
            'catalog_product_id' => $listing->id,
            'listing_id' => $listing->id,
            'freelancer_id' => $listing->freelancer_id,
            'order_number' => 'KH-'.Str::upper(Str::ulid()),
            'service_name' => $listing->title,
            'service_description' => $listing->description,
            'delivery_days' => $listing->delivery_days,
            'buyer_notes' => $notes,
            'gross_amount' => $listing->price,
            'platform_fee' => $platformFee,
            'creator_amount' => $listing->price - $platformFee,
        ]);
    }

    public function startCheckout(ServiceOrder $order): string
    {
        $transaction = $this->midtrans->createTransaction($order->load('buyer'));
        $order->update(['snap_token' => $transaction['token'], 'snap_redirect_url' => $transaction['redirect_url']]);

        return $transaction['redirect_url'];
    }

    /** @param array<string, mixed> $transaction */
    public function recordStatus(ServiceOrder $order, array $transaction): void
    {
        $amount = $transaction['gross_amount'] ?? null;
        abort_unless(($transaction['order_id'] ?? null) === $order->order_number
            && is_numeric($amount) && (float) $amount === (float) $order->gross_amount
            && ($transaction['currency'] ?? 'IDR') === 'IDR', 422);

        $status = match (strtolower($transaction['transaction_status'])) {
            'settlement' => 'paid',
            'capture' => ($transaction['fraud_status'] ?? null) === 'accept' ? 'paid' : 'pending',
            'cancel', 'deny', 'expire', 'failure' => 'failed',
            'pending', 'authorize' => 'pending',
            default => null,
        };

        if ($status === null) {
            return;
        }

        ServiceOrder::query()->whereKey($order->id)
            ->whereIn('payment_status', $status === 'paid' ? ['pending', 'failed'] : ['pending'])
            ->update([
                'payment_status' => $status,
                'midtrans_transaction_id' => $transaction['transaction_id'] ?? $order->midtrans_transaction_id,
                'payment_type' => $transaction['payment_type'] ?? $order->payment_type,
                'paid_at' => $status === 'paid' ? now() : null,
                'cancelled_at' => $status === 'failed' ? now() : null,
                'midtrans_payload' => json_encode(Arr::only($transaction, [
                    'order_id', 'gross_amount', 'currency', 'status_code', 'transaction_status', 'transaction_id', 'payment_type', 'fraud_status',
                ]), JSON_THROW_ON_ERROR),
            ]);
    }
}
