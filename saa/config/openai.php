<?php

return [

    /*
    |--------------------------------------------------------------------------
    | OpenAI API Configuration
    |--------------------------------------------------------------------------
    */

    'api_key'      => env('OPENAI_API_KEY'),
    'organization' => env('OPENAI_ORGANIZATION'),
    'model'        => env('OPENAI_MODEL', 'gpt-4o'),
    'request_timeout' => env('OPENAI_REQUEST_TIMEOUT', 30),

];
