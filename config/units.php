<?php

return [
    /*
    |--------------------------------------------------------------------------
    | All Units — Default Display Standards
    |--------------------------------------------------------------------------
    | Recommended primary units for the Bangladesh storefront.
    | Admin can customize the active "default_display" per category in
    | General Settings -> Units & Display.
    */
    'categories' => [
        'area' => [
            'label'           => 'Area',
            'attributes'      => 'Room area / coverage / floor area',
            'default_display' => 'sq ft',
            'options'         => ['sq ft', 'm²'],
            'alternatives'    => 'm²',
            'notes'           => 'Keep coverage separate from airflow.',
        ],
        'length' => [
            'label'           => 'Length',
            'attributes'      => 'Product dimensions / small equipment',
            'default_display' => 'inch',
            'options'         => ['inch', 'mm', 'cm'],
            'alternatives'    => 'mm, cm',
            'notes'           => 'Use source dimensions and preserve L × W × H order.',
        ],
        'large_dimensions' => [
            'label'           => 'Large dimensions',
            'attributes'      => 'Large equipment / installation envelope',
            'default_display' => 'ft + inch',
            'options'         => ['ft + inch', 'mm', 'm'],
            'alternatives'    => 'mm, m',
            'notes'           => 'Use for readability; retain exact source values.',
        ],
        'weight' => [
            'label'           => 'Weight',
            'attributes'      => 'Product / net / gross / shipping weight',
            'default_display' => 'kg',
            'options'         => ['kg', 'lb'],
            'alternatives'    => 'lb',
            'notes'           => 'kg is primary.',
        ],
        'airflow' => [
            'label'           => 'Airflow',
            'attributes'      => 'Airflow / fresh air / supply / exhaust / CADR',
            'default_display' => 'CFM',
            'options'         => ['CFM', 'm³/h', 'L/s'],
            'alternatives'    => 'm³/h, L/s',
            'notes'           => 'Do not convert to sq ft.',
        ],
        'power' => [
            'label'           => 'Power',
            'attributes'      => 'Power consumption / rated power',
            'default_display' => 'W',
            'options'         => ['W', 'kW'],
            'alternatives'    => 'kW',
            'notes'           => 'Use kW for large values where appropriate.',
        ],
        'voltage' => [
            'label'           => 'Voltage',
            'attributes'      => 'Voltage',
            'default_display' => 'V',
            'options'         => ['V'],
            'alternatives'    => '—',
            'notes'           => 'Do not convert.',
        ],
        'frequency' => [
            'label'           => 'Frequency',
            'attributes'      => 'Electrical frequency',
            'default_display' => 'Hz',
            'options'         => ['Hz'],
            'alternatives'    => '—',
            'notes'           => 'Do not convert.',
        ],
        'pressure' => [
            'label'           => 'Pressure',
            'attributes'      => 'Static / pressure drop / working pressure',
            'default_display' => 'Pa',
            'options'         => ['Pa', 'in.w.g.', 'kPa', 'bar'],
            'alternatives'    => 'in.w.g., kPa, bar',
            'notes'           => 'Choose alternative according to pressure type.',
        ],
        'air_velocity' => [
            'label'           => 'Air velocity',
            'attributes'      => 'Air velocity',
            'default_display' => 'FPM',
            'options'         => ['FPM', 'm/s'],
            'alternatives'    => 'm/s',
            'notes'           => 'FPM is storefront default.',
        ],
        'temperature' => [
            'label'           => 'Temperature',
            'attributes'      => 'Operating / storage temperature',
            'default_display' => '°C',
            'options'         => ['°C', '°F'],
            'alternatives'    => '°F',
            'notes'           => 'Use offset formula.',
        ],
        'noise' => [
            'label'           => 'Noise',
            'attributes'      => 'Noise / sound pressure',
            'default_display' => 'dB(A)',
            'options'         => ['dB(A)', 'dB'],
            'alternatives'    => 'dB',
            'notes'           => 'Retain measurement method and conditions.',
        ],
        'humidity' => [
            'label'           => 'Humidity',
            'attributes'      => 'Relative humidity',
            'default_display' => '% RH',
            'options'         => ['% RH'],
            'alternatives'    => '—',
            'notes'           => 'No conversion.',
        ],
        'particle_size' => [
            'label'           => 'Particle size',
            'attributes'      => 'Particle size',
            'default_display' => 'µm',
            'options'         => ['µm', 'nm'],
            'alternatives'    => 'nm',
            'notes'           => 'Use only where source supports it.',
        ],
        'energy' => [
            'label'           => 'Energy',
            'attributes'      => 'Energy consumption',
            'default_display' => 'kWh',
            'options'         => ['kWh', 'Wh'],
            'alternatives'    => 'Wh',
            'notes'           => 'Use kWh for consumption.',
        ],
        'currency' => [
            'label'           => 'Currency',
            'attributes'      => 'Retail / product price',
            'default_display' => 'BDT',
            'options'         => ['BDT', 'USD'],
            'alternatives'    => 'USD',
            'notes'           => 'Use local configured price; FX conversion is optional.',
        ],
        'time' => [
            'label'           => 'Time',
            'attributes'      => 'Warranty / interval / runtime',
            'default_display' => 'hours, days, months, years',
            'options'         => ['hours, days, months, years'],
            'alternatives'    => '—',
            'notes'           => 'Choose unit appropriate to attribute.',
        ],
    ],

    'currency_symbols' => [
        'BDT' => '৳',
        'USD' => '$',
    ],
];
