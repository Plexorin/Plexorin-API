<?php

// Guzzle'ı "composer require guzzlehttp/guzzle" komutu ile projenize kurduktan sonra
// aşağıdaki gibi "vendor/autoload.php" yi dahil edebilirsiniz.
require __DIR__ . '/vendor/autoload.php';

// Yanıt bekleyen sohbetleri listeler.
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
    $response = $client->request('GET', 'https://api.plexorin.com/get-messages', [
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
    *        "view": "conversations",
    *        "items": [
    *            {
    *                "conversation_id": 9041,
    *                "message_id": "m_abc",
    *                "platform": "instagram",
    *                "message": "Pazar günü açık mısınız?",
    *                "sender_name": "Deniz",
    *                "is_read": false,
    *                "last_message_at": "2026-12-25 09:30:00",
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
