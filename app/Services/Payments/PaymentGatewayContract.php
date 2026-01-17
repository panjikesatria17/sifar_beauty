<?php

namespace App\Services\Payments;

use App\Models\PaymentTransaction;

interface PaymentGatewayContract
{
    public function createPayment(PaymentTransaction $transaction, array $options = []): array;

    public function fetchStatus(string $reference): array;

    public function handleWebhook(array $payload): array;
}
