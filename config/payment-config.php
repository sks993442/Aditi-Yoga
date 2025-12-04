<?php
// Payment Gateway Configuration
return [
    'paypal' => [
        'client_id' => 'YOUR_PAYPAL_CLIENT_ID',
        'client_secret' => 'YOUR_PAYPAL_CLIENT_SECRET',
        'environment' => 'sandbox', // Change to 'production' for live
    ],
    'googlepay' => [
        'merchant_id' => 'YOUR_GOOGLE_PAY_MERCHANT_ID',
        'merchant_name' => 'Aditi Yoga',
        'environment' => 'TEST', // Change to 'PRODUCTION' for live
    ],
    'razorpay' => [
        'key_id' => 'YOUR_RAZORPAY_KEY_ID',
        'key_secret' => 'YOUR_RAZORPAY_KEY_SECRET',
    ],
    'stripe' => [
        'publishable_key' => 'YOUR_STRIPE_PUBLISHABLE_KEY',
        'secret_key' => 'YOUR_STRIPE_SECRET_KEY',
    ]
];