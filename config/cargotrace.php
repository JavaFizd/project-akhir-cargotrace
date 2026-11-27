<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Deterministic Delay Threshold & Severity Configuration
    |--------------------------------------------------------------------------
    */
    'default_delay_threshold_hours' => (int) env('CARGOTRACE_DELAY_THRESHOLD_HOURS', 12),

    'allowed_delay_thresholds' => [12, 18, 24],

    'severity_rules' => [
        'low_max_hours' => 6,
        'medium_max_hours' => 24,
    ],

    /*
    |--------------------------------------------------------------------------
    | Shipment Lifecycle State Machine
    |--------------------------------------------------------------------------
    */
    'lifecycle_transitions' => [
        'CREATED' => ['BOOKED'],
        'BOOKED' => ['PICKED_UP'],
        'PICKED_UP' => ['IN_TRANSIT'],
        'IN_TRANSIT' => ['DELIVERED'],
        'DELIVERED' => [],
    ],

    'statuses' => [
        'CREATED',
        'BOOKED',
        'PICKED_UP',
        'IN_TRANSIT',
        'DELIVERED',
    ],

    /*
    |--------------------------------------------------------------------------
    | Exception Types & Lifecycle
    |--------------------------------------------------------------------------
    */
    'exception_types' => [
        'CUSTOMS_HOLD',
        'WEATHER_DELAY',
        'PORT_CONGESTION',
        'DAMAGED',
        'MISROUTED',
        'DOCUMENTATION_ISSUE',
    ],

    'exception_statuses' => [
        'OPEN',
        'INVESTIGATING',
        'RESOLVED',
    ],

    /*
    |--------------------------------------------------------------------------
    | Supply Chain Risk Scoring Engine Weights (Must sum to 1.00)
    |--------------------------------------------------------------------------
    */
    'risk_weights' => [
        'weather' => 0.30,
        'inflation' => 0.20,
        'political_news' => 0.40,
        'currency' => 0.10,
    ],

    'risk_levels' => [
        'low_max' => 33.99,
        'medium_max' => 66.99,
    ],
];
