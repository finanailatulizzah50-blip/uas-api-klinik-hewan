<?php

return [
    'db' => [
        'host' => '127.0.0.1',
        'port' => '3306',
        'name' => 'klinik_hewan',
        'user' => 'root',
        'password' => '',
    ],
    'app' => [
        'base_url' => 'http://localhost/UAS_API_soal',
    ],
    'omniroute' => [
        'endpoint' => 'https://omni.ib-center.com/v1/chat/completions',
        'api_key' => '',
        'model' => '',
        'timeout' => 20,
    ],
    'ai_enabled' => false,
];
