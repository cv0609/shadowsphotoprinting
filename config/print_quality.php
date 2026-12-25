<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Automatic Print Dimension & Image Quality Detection Settings
    |--------------------------------------------------------------------------
    | Centralized configuration shared between frontend preview and backend
    | order validation. Editable from admin settings without touching formulas.
    */

    'target_ppi' => 300,

    'mm_per_inch' => 25.4,

    // 4 mm white border on all 4 sides => 8 mm total subtracted from printable image area
    'white_border' => [
        'enabled_by_default' => false,
        'border_mm' => 4.0,
        'label' => '4 mm White Border',
    ],

    // Aspect ratio mismatch tolerance (2% allows tiny rounding differences)
    'aspect_ratio_tolerance' => 0.02,

    // Effective PPI thresholds (evaluated against the limiting axis min(horizontal, vertical))
    'thresholds' => [
        'excellent' => 300,
        'very_good' => 250,
        'good' => 200,
        'low_quality' => 150,
    ],

    // Canvas Prints are viewed from wall distance on textured canvas,
    // so lower PPI produces sharp results without false Low Quality warnings.
    'canvas_thresholds' => [
        'excellent' => 200,
        'very_good' => 160,
        'good' => 120,
        'low_quality' => 90,
    ],

    // Visual status colors:
    // Green: Excellent / Very Good, Blue: Good, Orange: Low Quality, Red: Poor Quality
    'statuses' => [
        'excellent' => [
            'label' => 'Excellent',
            'color' => 'green',
            'message' => 'Excellent quality – Suitable for high-quality printing.',
        ],
        'very_good' => [
            'label' => 'Very Good',
            'color' => 'green',
            'message' => 'Very good quality – Suitable for high-quality printing.',
        ],
        'good' => [
            'label' => 'Good',
            'color' => 'blue',
            'message' => 'Good quality – Suitable for printing.',
        ],
        'low_quality' => [
            'label' => 'Low Quality',
            'color' => 'orange',
            'message' => 'Low quality – This image may appear slightly soft.',
        ],
        'poor_quality' => [
            'label' => 'Poor Quality',
            'color' => 'red',
            'message' => 'Poor quality – This image may appear blurry when printed at this size.',
        ],
    ],

    'upload_limits' => [
        'max_file_size_mb' => 50,
        'max_dimension_px' => 20000,
        'allowed_mime_types' => [
            'image/jpeg',
            'image/png',
            'image/webp',
            'image/gif',
        ],
    ],
];
