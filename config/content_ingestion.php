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
    | Metadatos y alias amigables por colección (`/api/v2/content/{collection}`)
    |--------------------------------------------------------------------------
    | La fuente de verdad de los tipos admitidos es la tabla `content_available_types`
    | en base de datos: CUALQUIER tipo existente en esa tabla (incluidos los creados
    | desde Filament o importaciones SQL) queda expuesto dinámicamente por su `slug`
    | sin necesidad de modificar este archivo.
    |
    | Este mapa únicamente define claves canónicas amigables, etiquetas y alias
    | plurales/alternativos para los tipos habituales del sistema.
    */
    'collections' => [
        'blog' => [
            'type_slug' => 'blog',
            'label' => 'Blog / Artículos',
            'aliases' => ['posts'],
        ],
        'guides' => [
            'type_slug' => 'guide',
            'label' => 'Guías',
            'aliases' => ['guide'],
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
        'advertising' => [
            'type_slug' => 'advertising',
            'label' => 'Publicidades',
            'aliases' => [],
        ],
        'sponsored' => [
            'type_slug' => 'sponsored',
            'label' => 'Patrocinados',
            'aliases' => [],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Alias de colecciones
    |--------------------------------------------------------------------------
    */
    'aliases' => [
        'posts' => 'blog',
        'guide' => 'guides',
        'page' => 'pages',
        'project' => 'projects',
        'new' => 'news',
        'docs' => 'documentation',
        'section' => 'sections',
        'device' => 'devices',
        'product' => 'products',
    ],
];
