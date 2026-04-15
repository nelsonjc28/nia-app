<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Filesystem Disk
    |--------------------------------------------------------------------------
    |
    | Este proyecto usa sobre todo FILESYSTEM_DRIVER (p. ej. b2). Si también
    | defines FILESYSTEM_DISK (convención Laravel), sin esta prioridad podría
    | quedar en "local" y nada se subiría a Backblaze.
    |
    */

    'default' => env('FILESYSTEM_DRIVER', env('FILESYSTEM_DISK', 'local')),

    /*
    |--------------------------------------------------------------------------
    | Grupos (fotos) en B2/S3
    |--------------------------------------------------------------------------
    |
    | Debe coincidir con la carpeta que ves en el bucket (p. ej. Cyberduck:
    | Niacursos → public → groups). Si dejas solo "groups/", no aparecerá
    | junto al resto de carpetas bajo public/groups.
    |
    */

    'groups_path' => env('FILESYSTEM_GROUPS_PATH', 'public/groups'),

    /*
    |--------------------------------------------------------------------------
    | Filesystem Disks
    |--------------------------------------------------------------------------
    */

    'disks' => [

        'local' => [
            'driver' => 'local',
            'root' => storage_path('app'),
        ],

        'public' => [
            'driver' => 's3',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION'),
            'bucket' => env('AWS_BUCKET'),
            'endpoint' => env('AWS_ENDPOINT'),
            'url' => env('AWS_URL'),
            'use_path_style_endpoint' => true,
            // B2: la ACL del objeto debe coincidir con la del bucket (p. ej. bucket público → public-read).
            'visibility' => env('AWS_VISIBILITY', 'public'),
        ],

        /*
        |--------------------------------------------------------------------------
        | Amazon S3
        |--------------------------------------------------------------------------
        */

        's3' => [
            'driver' => 's3',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION'),
            'bucket' => env('AWS_BUCKET'),
            'url' => env('AWS_URL'),
            'endpoint' => env('AWS_ENDPOINT'),
            'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', false),
            'visibility' => env('AWS_VISIBILITY', 'public'),
        ],

        /*
        |--------------------------------------------------------------------------
        | Backblaze B2
        |--------------------------------------------------------------------------
        | Compatible con API S3
        */

        'b2' => [
            'driver' => 's3',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION'),
            'bucket' => env('AWS_BUCKET'),
            'endpoint' => env('AWS_ENDPOINT'),
            'url' => env('AWS_URL'),
            'use_path_style_endpoint' => true,
            'bucket_endpoint' => false,
            'throw' => true,
            'visibility' => env('AWS_VISIBILITY', 'public'),
        ],


        'backblaze' => [
            'driver' => 'local', // Lo mantenemos simple para recuperación de URL
            'root' => public_path(),
            'url' => env('BACKBLAZE_URL'),
            'visibility' => 'public',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Symbolic Links
    |--------------------------------------------------------------------------
    */

    'links' => [
        public_path('storage') => storage_path('app/public'),
    ],

];
