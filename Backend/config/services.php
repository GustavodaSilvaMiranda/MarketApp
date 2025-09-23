<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'external_api' => [
        // 🇬🇧 Base URL of the external API (e.g. Parcl).
        // Pulled from the environment variable EXTERNAL_API_URL.
        // 🇪🇸 URL base de la API externa (por ejemplo, Parcl).
        // Se obtiene de la variable de entorno EXTERNAL_API_URL.
        'url' => env('EXTERNAL_API_URL', ''),

        // 🇬🇧 API key used for authentication when making requests.
        // Stored in the environment variable EXTERNAL_API_KEY.
        // 🇪🇸 Clave de API utilizada para la autenticación en las solicitudes.
        // Guardada en la variable de entorno EXTERNAL_API_KEY.
        'key' => env('EXTERNAL_API_KEY', ''),
    ],

];
