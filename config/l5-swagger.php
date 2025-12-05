<?php

return [

    'default' => 'default',

    'documentations' => [

        'default' => [
            'api' => [
                'title' => 'API Documentation',
            ],

            'routes' => [
                'api' => 'api/documentation',
            ],

            'paths' => [
                'use_absolute_path' => false,
                'docs' => storage_path('api-docs'),
                'docs_yaml' => false,
                'format_to_use_for_docs' => 'json',

                'annotations' => [
                    base_path('app'),
                ],

                'excludes' => [],

                'base' => null,

                // ⚠ WAJIB ADA, FIX ERROR "proxy"
                'proxy' => false,
            ],
        ],
    ],

    'paths' => [
        'use_absolute_path' => false,
        'docs' => storage_path('api-docs'),
        'docs_yaml' => false,
        'format_to_use_for_docs' => 'json',

        'annotations' => [
            base_path('app'),
        ],

        'excludes' => [],

        'base' => null,

        // ⚠ WAJIB ADA
        'proxy' => false,
    ],

    'generate_always' => false,

    'proxy' => false,
];
