<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Idioma único soportado por la ingesta de contenidos
    |--------------------------------------------------------------------------
    */
    'locale' => 'es',
    'available_locales' => ['es'],

    /*
    |--------------------------------------------------------------------------
    | Política ante categorías desconocidas ('create' | 'ignore')
    |--------------------------------------------------------------------------
    */
    'unknown_categories_policy' => env('CONTENT_INGESTION_UNKNOWN_CATEGORIES', 'create'),

    /*
    |--------------------------------------------------------------------------
    | Política ante etiquetas desconocidas ('create' | 'ignore')
    |--------------------------------------------------------------------------
    */
    'unknown_tags_policy' => env('CONTENT_INGESTION_UNKNOWN_TAGS', 'create'),

    /*
    |--------------------------------------------------------------------------
    | Política ante tecnologías desconocidas ('create' | 'ignore')
    |--------------------------------------------------------------------------
    */
    'unknown_technologies_policy' => env('CONTENT_INGESTION_UNKNOWN_TECHNOLOGIES', 'create'),

    /*
    |--------------------------------------------------------------------------
    | Colecciones activas para ingesta por API V2 (`/api/v2/content/{collection}`)
    |--------------------------------------------------------------------------
    | Todas operan sobre el modelo `Content` filtrando por `content_available_types.slug`.
    */
    'collections' => [
        'blog' => [
            'type_slug' => 'blog',
            'label' => 'Blog / Artículos',
            'aliases' => ['posts'],
        ],
        'pages' => [
            'type_slug' => 'page',
            'label' => 'Páginas',
            'aliases' => ['page'],
        ],
        'projects' => [
            'type_slug' => 'project',
            'label' => 'Proyectos',
            'aliases' => ['project'],
        ],
        'news' => [
            'type_slug' => 'new',
            'label' => 'Noticias',
            'aliases' => ['new'],
        ],
        'documentation' => [
            'type_slug' => 'documentation',
            'label' => 'Documentación',
            'aliases' => ['docs'],
        ],
        'sections' => [
            'type_slug' => 'section',
            'label' => 'Secciones',
            'aliases' => ['section'],
        ],
        'devices' => [
            'type_slug' => 'device',
            'label' => 'Dispositivos',
            'aliases' => ['device'],
        ],
        'products' => [
            'type_slug' => 'product',
            'label' => 'Productos',
            'aliases' => ['product'],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Alias de colecciones
    |--------------------------------------------------------------------------
    */
    'aliases' => [
        'posts' => 'blog',
        'page' => 'pages',
        'project' => 'projects',
        'new' => 'news',
        'docs' => 'documentation',
        'section' => 'sections',
        'device' => 'devices',
        'product' => 'products',
    ],
];
