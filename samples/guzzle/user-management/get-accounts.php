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
    *     curl --location 'https://api.plexorin.com/get-accounts' \
    *     --header 'Authorization: Bearer apiKey'
    * Guzzle ile aynı isteği yapıyoruz:
    */
    $response = $client->request('GET', 'https://api.plexorin.com/get-accounts', [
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
    *    "data": [
    *        {
    *            "id": 512,
    *            "platform": "instagram",
    *            "account_username": "plexorin",
    *            "account_name": "Plexorin",
    *            "connection_date": "2025-01-01 00:00:00"
    *        }
    *    ]
    * }
    */

    // Hatalarda HTTP durum kodu da "code" ile aynıdır: $response->getStatusCode()
    echo $body;

} catch (GuzzleException $e) {
    // Guzzle kaynaklı bir hata oluşması durumunda hata mesajını yakalayalım
    echo 'Guzzle Hatası: ' . $e->getMessage();
}
