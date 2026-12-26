<?php

// Guzzle'ı "composer require guzzlehttp/guzzle" komutu ile projenize kurduktan sonra
// aşağıdaki gibi "vendor/autoload.php" yi dahil edebilirsiniz.
require __DIR__ . '/vendor/autoload.php';

// Yanıt bekleyen yorumları listeler.
// Gereken anahtar izni: Mesajları ve yorumları görüntüleme
// Doküman: https://api.plexorin.com/docs

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

// API anahtarınızı buraya yerleştirin
$apiKey = 'API_ANAHTARINIZI_BURAYA_YAZIN';

// Adrese eklenecek parametreler
$query = [
    'unanswered' => 'true', // yalnızca yanıt bekleyenler
    'limit'      => 20
];

$client = new Client();

try {
    $response = $client->request('GET', 'https://api.plexorin.com/get-comments', [
        'headers' => [
            'Authorization' => 'Bearer ' . $apiKey
        ],
        // Hata yanıtlarındaki "message" alanını da okuyabilmek için
        'http_errors' => false,
        'query' => $query
    ]);

    /*
    * Örnek başarılı yanıt (json):
    * {
    *    "code": 200,
    *    "data": {
    *        "items": [
    *            {
    *                "comment_id": "17900000000000001",
    *                "platform": "instagram",
    *                "sender_name": "ayse.k",
    *                "content_id": "18000000000000002",
    *                "comment": "Fiyatı nedir?",
    *                "like_count": 0,
    *                "is_read": false,
    *                "created_at": "2026-12-25 09:12:00",
    *                "account": { "id": 512, "platform": "instagram", ... }
    *            }
    *        ],
    *        "count": 1,
    *        "has_more": false, // true ise next_offset değerini offset olarak gönderip devam edin
    *        "next_offset": null
    *    }
    * }
    */
    // Hatalarda HTTP durum kodu da "code" ile aynıdır: $response->getStatusCode()
    echo $response->getBody();
} catch (GuzzleException $e) {
    echo 'Guzzle Hatası: ' . $e->getMessage();
}
