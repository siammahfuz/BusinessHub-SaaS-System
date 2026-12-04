<?php

return [
    'name' => env('APP_NAME', 'BusinessHub SaaS'),
    'tagline' => 'Run your entire business from one intelligent workspace.',
    'support_email' => env('MAIL_FROM_ADDRESS', 'support@businesshub.test'),
    'default_currency' => 'USD',
    'default_currency_symbol' => '$',
    'default_timezone' => 'UTC',
    'grace_period_days' => 7,
    'default_plan' => 'free',
    'invoice_tax_percent' => 0,
    'uploads' => [
        'disk' => 'public',
        'max_kb' => 4096,
        'allowed' => ['jpg', 'jpeg', 'png', 'webp', 'svg'],
    ],
    'gateways' => [
        'manual' => ['label' => 'Bank Transfer / Manual', 'enabled' => true],
        'stripe' => ['label' => 'Stripe', 'enabled' => true],
        'paypal' => ['label' => 'PayPal', 'enabled' => true],
        'sslcommerz' => ['label' => 'SSLCommerz', 'enabled' => true],
        'bkash' => ['label' => 'bKash', 'enabled' => true],
        'nagad' => ['label' => 'Nagad', 'enabled' => true],
    ],
    'ticket_categories' => ['Billing', 'Technical', 'Account', 'Feature Request', 'Other'],
];
