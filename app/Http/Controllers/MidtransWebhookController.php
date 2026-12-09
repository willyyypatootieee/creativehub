<?php

namespace App\Http\Controllers;

use App\Models\ServiceOrder;
use App\Payments\MidtransSnapService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MidtransWebhookController extends Controller
{
    public function __invoke(Request $request, MidtransSnapService $midtrans): JsonResponse
    {
        $payload = $request->validate([
            'order_id' => ['required', 'string', 'max:50'],
            'status_code' => ['required', 'string'],
            'gross_amount' => ['required', 'numeric'],
            'transaction_status' => ['required', 'string'],
            'signature_key' => ['required', 'string'],
            'transaction_id' => ['nullable', 'string'],
            'payment_type' => ['nullable', 'string'],
            'fraud_status' => ['nullable', 'string'],
        ]);

        abort_unless($midtrans->hasValidSignature($payload), 403);

        $order = ServiceOrder::query()->where('order_number', $payload['order_id'])->firstOrFail();
        abort_unless((float) $payload['gross_amount'] === (float) $order->gross_amount, 422);

        $status = $this->paymentStatus($payload);

        ServiceOrder::query()->whereKey($order->id)
            ->whereIn('payment_status', $status === 'paid' ? ['pending', 'failed'] : ['pending'])
            ->update([
                'payment_status' => $status,
                'midtrans_transaction_id' => $payload['transaction_id'] ?? $order->midtrans_transaction_id,
                'payment_type' => $payload['payment_type'] ?? $order->payment_type,
                'paid_at' => $status === 'paid' ? now() : $order->paid_at,
                'cancelled_at' => $status === 'failed' ? now() : null,
                'midtrans_payload' => json_encode($payload, JSON_THROW_ON_ERROR),
            ]);

        return response()->json(['message' => 'Notification received.']);
    }

    /** @param array<string, mixed> $payload */
    private function paymentStatus(array $payload): string
    {
        if ($payload['transaction_status'] === 'settlement') {
            return 'paid';
        }

        if ($payload['transaction_status'] === 'capture' && ($payload['fraud_status'] ?? 'accept') === 'accept') {
            return 'paid';
        }

        return match ($payload['transaction_status']) {
            'cancel', 'deny', 'expire', 'failure' => 'failed',
            default => 'pending',
        };
    }
}
