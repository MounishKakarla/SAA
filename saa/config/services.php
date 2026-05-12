<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Exact Online
    |--------------------------------------------------------------------------
    */

    'exact' => [
        'client_id'     => env('EXACT_CLIENT_ID'),
        'client_secret' => env('EXACT_CLIENT_SECRET'),
        'redirect_uri'  => env('EXACT_REDIRECT_URI'),
        'base_url'      => env('EXACT_BASE_URL', 'https://start.exactonline.nl'),
    ],

    /*
    |--------------------------------------------------------------------------
    | OpenAI (via openai-php/laravel)
    |--------------------------------------------------------------------------
    */

    'openai' => [
        'api_key'      => env('OPENAI_API_KEY'),
        'organization' => env('OPENAI_ORGANIZATION'),
        'model'        => env('OPENAI_MODEL', 'gpt-4o'),
    ],

];
