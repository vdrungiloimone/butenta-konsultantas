<?php

/*
 | Klientų užklausų (Postgres) nustatymai. Visos reikšmės keičiamos per .env,
 | kad nereikėtų taisyti kodo, jei jūsų lentelė vadinasi kitaip.
 */
return [
    'requests' => [
        'db' => [
            'driver' => 'pgsql',
            'host' => env('REQUESTS_DB_HOST', '127.0.0.1'),
            'port' => env('REQUESTS_DB_PORT', '5432'),
            'database' => env('REQUESTS_DB_DATABASE'),
            'username' => env('REQUESTS_DB_USERNAME'),
            'password' => env('REQUESTS_DB_PASSWORD'),
            'charset' => 'utf8',
            'prefix' => '',
            'search_path' => env('REQUESTS_DB_SCHEMA', 'public'),
            'sslmode' => env('REQUESTS_DB_SSLMODE', 'prefer'),
        ],

        'table' => env('REQUESTS_TABLE', 'uzklausos'),

        // Stulpelių pavadinimai jūsų lentelėje
        'columns' => [
            'id' => env('REQUESTS_COL_ID', 'id'),
            'message' => env('REQUESTS_COL_MESSAGE', 'zinute'),   // kliento tekstas
            'status' => env('REQUESTS_COL_STATUS', 'statusas'),
            'answer' => env('REQUESTS_COL_ANSWER', 'atsakymas'),  // čia įrašomas atsakymas
            'answered_at' => env('REQUESTS_COL_ANSWERED_AT', ''),  // nebūtina; palikite tuščią, jei nėra
        ],

        // Statusų reikšmės
        'status' => [
            'new' => env('REQUESTS_STATUS_NEW', 'nauja'),            // ką agentas ima apdoroti
            'processing' => env('REQUESTS_STATUS_PROCESSING', 'apdorojama'),
            'draft' => env('REQUESTS_STATUS_DRAFT', 'juodrastis'),   // atsakymas parengtas, laukia žmogaus
            'review' => env('REQUESTS_STATUS_REVIEW', 'perziureti'), // agentas nežino, reikia žmogaus
            'error' => env('REQUESTS_STATUS_ERROR', 'klaida'),
        ],
    ],
];
