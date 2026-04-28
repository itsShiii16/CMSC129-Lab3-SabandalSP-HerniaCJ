<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default AI Provider Names
    |--------------------------------------------------------------------------
    |
    | Here you may specify which of the AI providers below should be the
    | default for AI operations when no explicit provider is provided
    | for the operation. This should be any provider defined below.
    |
    */

    'default' => 'gemini',

    /*
    |--------------------------------------------------------------------------
    | Fallback Model
    |--------------------------------------------------------------------------
    |
    | When the primary model fails (quota, rate limit, unavailable),
    | the system will attempt to use this model as backup.
    | Set to null to disable fallback behavior.
    |
    */

    'fallback_model' => 'gemini-2.0-flash',

    /*
    |--------------------------------------------------------------------------
    | Default AI Provider Names
    |--------------------------------------------------------------------------
    |
    | Here you may specify which of the AI providers below should be the
    | default for AI operations when no explicit provider is provided
    | for the operation. This should be any provider defined below.
    |
    */

    'default_for_images' => 'gemini',
    'default_for_audio' => 'gemini',
    'default_for_transcription' => 'gemini',
    'default_for_embeddings' => 'gemini',
    'default_for_reranking' => 'gemini',

    /*
    |--------------------------------------------------------------------------
    | Caching
    |--------------------------------------------------------------------------
    |
    | Below you may configure caching strategies for AI related operations
    | such as embedding generation. You are free to adjust these values
    | based on your application's available caching stores and needs.
    |
    */

    'caching' => [
        'embeddings' => [
            'cache' => false,
            'store' => env('CACHE_STORE', 'database'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Retry Configuration
    |--------------------------------------------------------------------------
    |
    | Settings for retrying failed AI API calls.
    |
    */

    'retry' => [
        'max_attempts' => 3,
        'initial_delay_ms' => 1000,
        'circuit_threshold' => 3,
        'circuit_recovery_seconds' => 60,
    ],

    /*
    |--------------------------------------------------------------------------
    | AI Providers
    |--------------------------------------------------------------------------
    |
    | Below are each of your AI providers defined for this application. Each
    | represents an AI provider and API key combination which can be used
    | to perform tasks like text, image, and audio creation via agents.
    |
    */

    'providers' => [
        'gemini' => [
            'driver' => 'gemini',
            'key' => env('GEMINI_API_KEY'),
            'model' => 'gemini-3-flash-preview',
        ],

        'gemini_fallback' => [
            'driver' => 'gemini',
            'key' => env('GEMINI_API_KEY'),
            'model' => 'gemini-2.0-flash',
        ],

    ],

];
