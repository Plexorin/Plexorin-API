<?php

// Guzzle ile çalışmak için autoload dosyasını dahil etmeniz gerekir.
// "composer require guzzlehttp/guzzle" komutu ile Guzzle'ı projenize kurduktan sonra 
// aşağıdaki gibi "vendor/autoload.php" yi dahil edebilirsiniz.
require __DIR__ . '/vendor/autoload.php';

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

// Doküman: https://api.plexorin.com/docs

// API anahtarınızı buraya yerleştirin
$apiKey = 'API_ANAHTARINIZI_BURAYA_YAZIN';

// Guzzle Client oluşturun
$client = new Client();

try {
    /*
    * cURL karşılığı:
    *     curl --location 'https://api.plexorin.com/me' \
    *     --header 'Authorization: Bearer apiKey'
    * Guzzle ile aynı isteği yapıyoruz:
    */
    $response = $client->request('GET', 'https://api.plexorin.com/me', [
        // Hata yanıtlarındaki "message" alanını da okuyabilmek için
        'http_errors' => false,
        'headers' => [
            'Authorization' => 'Bearer ' . $apiKey
        ]
    ]);

    // Dönen yanıtı alalım
    $body = (string) $response->getBody();

    /*
    * Örnek başarılı yanıt (json):
    * {
    *    "code": 200,
    *    "data": {
    *        "id": 1,
    *        "domain": null,
    *        "api_key": "plx_live_a1b2c3d4…",
    *        "usages": {
    *            "total_publish": 0,
    *            "daily_usage": 0
    *        },
    *        "limits": {
    *            "daily_publish_limit": 100,
    *            "account_limit": 20
    *        },
    *        "connected_at": "2025-01-19 00:00:00",
    *        "created_at": "2025-01-19 00:00:00"
    *    }
    * }
    */

    // Hatalarda HTTP durum kodu da "code" ile aynıdır: $response->getStatusCode()
    echo $body;

} catch (GuzzleException $e) {
    // Guzzle kaynaklı bir hata oluşması durumunda hata mesajını yakalayalım
    echo 'Guzzle Hatası: ' . $e->getMessage();
}
