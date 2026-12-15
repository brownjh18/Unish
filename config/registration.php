<?php

return [

    /*
    |--------------------------------------------------------------------------
    | School registration fee
    |--------------------------------------------------------------------------
    |
    | New schools pay this one-off fee through Pesapal before their account
    | enters the superadmin verification queue.
    |
    */

    'fee' => (float) env('REGISTRATION_FEE', 50000),

    'currency' => env('REGISTRATION_CURRENCY', 'UGX'),

    'description' => env('REGISTRATION_FEE_DESCRIPTION', 'Unish school registration fee'),

    /*
    |--------------------------------------------------------------------------
    | Subscription plans (demo)
    |--------------------------------------------------------------------------
    |
    | These plans are shown during registration for demonstration purposes.
    | No payment is collected yet; the selected plan is stored on the school
    | so the real billing flow can be connected later.
    |
    */

    'plans' => [
        'starter' => [
            'name' => 'Starter',
            'price' => 0,
            'period' => 'forever',
            'tagline' => 'For small schools finding their feet.',
            'features' => [
                'Up to 150 students',
                'Classes, streams and attendance',
                'Assignments and results',
                'Email support',
            ],
        ],
        'standard' => [
            'name' => 'Standard',
            'price' => 150000,
            'period' => 'term',
            'tagline' => 'For growing schools that need more room.',
            'features' => [
                'Up to 600 students',
                'Everything in Starter',
                'Fees, invoices and payment tracking',
                'Timetables and report cards',
                'Priority email support',
            ],
            'popular' => true,
        ],
        'premium' => [
            'name' => 'Premium',
            'price' => 300000,
            'period' => 'term',
            'tagline' => 'For large institutions that want it all.',
            'features' => [
                'Unlimited students and staff',
                'Everything in Standard',
                'Advanced analytics and exports',
                'Multi-campus support',
                'Dedicated onboarding',
            ],
        ],
    ],

];
