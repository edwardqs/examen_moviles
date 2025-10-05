<?php

return [
    // Nombre del proyecto por defecto (debe ser un string)
    'default' => env('FIREBASE_PROJECT', 'app'),

    // Definición de proyectos disponibles
    'projects' => [
        'app' => [
            // Ruta al archivo JSON de credenciales del Service Account
            // Recomendado: establecer FIREBASE_CREDENTIALS en .env
            'credentials' => env('FIREBASE_CREDENTIALS', storage_path('app/firebase/service-account.json')),

            // Configuración de Realtime Database (opcional)
            'database' => [
                'url' => env('FIREBASE_DATABASE_URL'),
            ],

            // Configuración de Cloud Storage (opcional)
            'storage' => [
                'default_bucket' => env('FIREBASE_STORAGE_BUCKET'),
            ],

            // Opcional: ID de proyecto de Firebase/Google Cloud
            'project_id' => env('FIREBASE_PROJECT_ID'),
        ],
    ],
];