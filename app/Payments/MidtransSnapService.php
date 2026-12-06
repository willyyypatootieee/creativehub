<?php

namespace App\Payments;

use App\Models\ServiceOrder;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class MidtransSnapService
{
    /**
     * @return array{token: string, redirect_url: string}
     *
     * @throws ConnectionException
     */
    public function createTransaction(ServiceOrder $order): array
    {
        $serverKey = config('services.midtrans.server_key');

        if (blank($serverKey)) {
            throw new RuntimeException('Kredensial Midtrans Sandbox belum dikonfigurasi.');
        }

        $response = Http::acceptJson()
            ->withBasicAuth($serverKey, '')
            ->post($this->snapTransactionUrl(), [
                'transaction_details' => [
                    'order_id' => $order->order_number,
                    'gross_amount' => $order->gross_amount,
                ],
                'item_details' => [[
                    'id' => (string) $order->catalog_product_id,
                    'price' => $order->gross_amount,
                    'quantity' => 1,
                    'name' => str($order->service_name)->limit(50, ''),
                ]],
                'customer_details' => [
                    'first_name' => $order->buyer->name,
                    'email' => $order->buyer->email,
                ],
                'callbacks' => [
                    'finish' => route('checkout.finish', $order),
                    'unfinish' => route('checkout.unfinish', $order),
                    'error' => route('checkout.error', $order),
                ],
            ]);

        if ($response->failed()) {
            throw new RuntimeException($response->json('error_messages.0') ?? 'Midtrans tidak dapat membuat sesi pembayaran.');
        }

        return [
            'token' => $response->json('token'),
            'redirect_url' => $response->json('redirect_url'),
        ];
    }

    public function hasValidSignature(array $payload): bool
    {
        $requiredFields = ['order_id', 'status_code', 'gross_amount', 'signature_key'];

        if (blank(config('services.midtrans.server_key')) || array_diff($requiredFields, array_keys($payload))) {
            return false;
        }

        $signature = hash(
            'sha512',
            $payload['order_id'].$payload['status_code'].$payload['gross_amount'].config('services.midtrans.server_key'),
        );

        return hash_equals($signature, $payload['signature_key']);
    }

    private function snapTransactionUrl(): string
    {
        return config('services.midtrans.is_production')
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';
    }
}
