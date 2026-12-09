<?php

namespace App\Payments;

use App\Exceptions\MidtransCheckoutRejected;
use App\Models\ServiceOrder;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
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
            throw new MidtransCheckoutRejected('Kredensial Midtrans belum dikonfigurasi.');
        }

        $response = $this->client($serverKey)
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

        if (in_array($response->status(), [400, 401, 403, 422], true)) {
            throw new MidtransCheckoutRejected('Midtrans menolak permintaan pembayaran. Silakan coba lagi.');
        }

        $token = $response->json('token');
        $url = $response->json('redirect_url');
        $expectedHost = parse_url($this->snapTransactionUrl(), PHP_URL_HOST);
        if (! $response->successful() || ! is_string($token) || $token === '' || ! is_string($url)
            || ! str_starts_with($url, 'https://'.$expectedHost.'/')) {
            throw new RuntimeException('Midtrans did not return a valid Snap session.');
        }

        return [
            'token' => $token,
            'redirect_url' => $url,
        ];
    }

    /** @return array<string, mixed> */
    public function transactionStatus(string $reference): array
    {
        $host = config('services.midtrans.is_production') ? 'api.midtrans.com' : 'api.sandbox.midtrans.com';
        $reference = rawurlencode($reference);
        $response = $this->client(config('services.midtrans.server_key'))->get("https://{$host}/v2/{$reference}/status");
        $status = $response->json();

        if (! $response->successful() || ! is_array($status) || ! is_string($status['transaction_status'] ?? null)) {
            throw new RuntimeException('Midtrans transaction status is unavailable.');
        }

        return $status;
    }

    private function client(string $serverKey): PendingRequest
    {
        return Http::acceptJson()->withBasicAuth($serverKey, '')->connectTimeout(3)->timeout(10)->withoutRedirecting();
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
