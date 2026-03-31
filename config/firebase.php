<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Firebase Configuration
    |--------------------------------------------------------------------------
    | Used for push notifications and future communication with mobile apps
    | (client app and chauffeur app). Add your Firebase credentials here.
    |
    */

    'credentials' => [
        'file' => env('FIREBASE_CREDENTIALS', storage_path('app/firebase-credentials.json')),
    ],

    /*
    |--------------------------------------------------------------------------
    | Firebase Project ID
    |--------------------------------------------------------------------------
    */

    'project_id' => env('FIREBASE_PROJECT_ID', ''),

    /*
    |--------------------------------------------------------------------------
    | FCM Server Key (Legacy)
    |--------------------------------------------------------------------------
    | From Firebase Console > Project Settings > Cloud Messaging.
    |
    */

    'server_key' => env('FIREBASE_SERVER_KEY', ''),

    /*
    |--------------------------------------------------------------------------
    | FCM (Firebase Cloud Messaging)
    |--------------------------------------------------------------------------
    | For sending push notifications to client and chauffeur mobile apps.
    |
    */

    'fcm' => [
        'enabled' => env('FIREBASE_FCM_ENABLED', false),
    ],

];
