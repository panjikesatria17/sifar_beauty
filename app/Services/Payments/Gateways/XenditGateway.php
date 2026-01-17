<?php

namespace App\Services\Payments\Gateways;

use App\Models\PaymentTransaction;
use App\Services\Payments\PaymentGatewayContract;

class XenditGateway implements PaymentGatewayContract
{
    public function createPayment(PaymentTransaction $transaction, array $options = []): array
    {
        return [
            'redirect_url' => null,
            'reference' => $transaction->reference,
        ];
    }

    public function fetchStatus(string $reference): array
    {
        return [
            'reference' => $reference,
            'status' => 'pending',
        ];
    }

    public function handleWebhook(array $payload): array
    {
        return $payload;
    }
}
