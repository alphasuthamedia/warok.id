<?php

return [

    'crawl' => true,

    'paths' => [
        '/',
        // '/riset',
        // '/riset/vggt-historical-site-reconstruction',
    ],

    'include_files' => [
        'public' => '',
    ],

    'exclude_file_patterns' => [
        '/\.php$/',
        '/mix-manifest\.json$/',
        '/hot$/',
        '/\.dev\.json$/',
        '/\.htaccess$/',
    ],

    'before' => [
        'assets' => 'npm run build',
    ],

    'after' => [],

];