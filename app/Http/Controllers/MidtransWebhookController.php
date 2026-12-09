<?php

namespace App\Http\Controllers;

use App\Models\ServiceOrder;
use App\Payments\MidtransOrderPayment;
use App\Payments\MidtransSnapService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;

class MidtransWebhookController extends Controller
{
    public function __invoke(Request $request, MidtransSnapService $midtrans, MidtransOrderPayment $payments): JsonResponse
    {
        $payload = $request->validate([
            'order_id' => ['required', 'string', 'max:50'],
            'status_code' => ['required', 'string'],
            'gross_amount' => ['required', 'numeric'],
            'signature_key' => ['required', 'string'],
            'transaction_id' => ['nullable', 'string', 'max:100', 'regex:/\A[a-zA-Z0-9_-]+\z/'],
        ]);

        abort_unless($midtrans->hasValidSignature($payload), 403);

        $order = ServiceOrder::query()->where('order_number', $payload['order_id'])->firstOrFail();
        abort_unless((float) $payload['gross_amount'] === (float) $order->gross_amount, 422);

        try {
            $transaction = $midtrans->transactionStatus($payload['transaction_id'] ?? $order->order_number);
        } catch (ConnectionException|RuntimeException $exception) {
            report($exception);

            return response()->json(['message' => 'Payment verification temporarily unavailable.'], 503);
        }

        $payments->recordStatus($order, $transaction);

        return response()->json(['message' => 'Notification received.']);
    }
}
