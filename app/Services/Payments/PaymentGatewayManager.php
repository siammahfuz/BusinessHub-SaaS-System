<?php

namespace App\Services\Payments;

use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentGatewayManager
{
    /** @var array<string, PaymentGatewayInterface> */
    protected array $gateways = [];

    public function __construct()
    {
        foreach ([new ManualGateway, new StripeGateway, new PayPalGateway, new SslCommerzGateway, new BkashGateway, new NagadGateway] as $gateway) {
            $this->gateways[$gateway->key()] = $gateway;
        }
    }

    public function resolve(string $key): PaymentGatewayInterface
    {
        if (! isset($this->gateways[$key])) {
            throw new \InvalidArgumentException("Unknown payment gateway [{$key}].");
        }

        return $this->gateways[$key];
    }

    public function all(): array
    {
        return $this->gateways;
    }

    public function available(): array
    {
        return array_filter($this->gateways, fn (PaymentGatewayInterface $gateway) => $gateway->isConfigured());
    }

    public function findPaymentFromWebhook(string $key, Request $request): ?Payment
    {
        $result = $this->resolve($key)->verifyWebhook($request);

        return $result['payment'] ?? null;
    }
}
