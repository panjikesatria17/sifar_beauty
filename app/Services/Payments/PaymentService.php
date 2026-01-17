<?php

namespace App\Services\Payments;

use App\Models\PaymentTransaction;
use Illuminate\Support\Arr;
use InvalidArgumentException;

class PaymentService
{
    /** @var array<string, PaymentGatewayContract> */
    private array $gateways = [];

    public function register(string $name, PaymentGatewayContract $gateway): void
    {
        $this->gateways[$name] = $gateway;
    }

    public function gateway(string $name): PaymentGatewayContract
    {
        if (! isset($this->gateways[$name])) {
            throw new InvalidArgumentException("Payment gateway [$name] is not registered.");
        }

        return $this->gateways[$name];
    }

    public function create(PaymentTransaction $transaction, string $gateway, array $options = []): array
    {
        return $this->gateway($gateway)->createPayment($transaction, $options);
    }

    public function reconcile(string $gateway, string $reference): array
    {
        return $this->gateway($gateway)->fetchStatus($reference);
    }

    public function webhook(string $gateway, array $payload): array
    {
        return $this->gateway($gateway)->handleWebhook($payload);
    }

    public static function defaultConfig(): array
    {
        return [
            'gateways' => [
                'midtrans' => [
                    'server_key' => env('MIDTRANS_SERVER_KEY'),
                    'client_key' => env('MIDTRANS_CLIENT_KEY'),
                ],
                'xendit' => [
                    'api_key' => env('XENDIT_API_KEY'),
                ],
                'stripe' => [
                    'secret' => env('STRIPE_SECRET'),
                    'public' => env('STRIPE_PUBLIC'),
                ],
            ],
        ];
    }
}
