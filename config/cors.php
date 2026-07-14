<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Laravel CORS Configuration
    |--------------------------------------------------------------------------
    |
    | Adjust according to your frontend domain (Next.js). If running locally,
    | add both localhost and production domain.
    |
    */

    'paths' => ['api/*', 'oauth/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    'allowed_origins' => [
        'https://gargdental.com',
        'https://dentalnepal.com',
        'https://www.dentalnepal.com',
        'http://localhost:3000',   
        'http://localhost:4444',   
        'http://68.178.169.9:4444',  
    ],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],
    
    'exposed_headers' => ['Authorization'],

    'max_age' => 0,

    'supports_credentials' => true, // set true if you need cookies/auth (Sanctum, JWT with cookie)

];
