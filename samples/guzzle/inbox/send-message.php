<?php

// Guzzle'ı "composer require guzzlehttp/guzzle" komutu ile projenize kurduktan sonra
// aşağıdaki gibi "vendor/autoload.php" yi dahil edebilirsiniz.
require __DIR__ . '/vendor/autoload.php';

// Bir sohbete yanıt gönderir. Mesaj müşteriye hemen gider ve geri alınamaz.
// Gereken anahtar izni: Mesajları ve yorumları yanıtlama
// Doküman: https://api.plexorin.com/docs

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

// API anahtarınızı buraya yerleştirin
$apiKey = 'API_ANAHTARINIZI_BURAYA_YAZIN';

// Gönderilecek JSON verisi
$data = [
    'conversation_id' => 9041, // get-messages yanıtındaki conversation_id
    'message'         => 'Evet, 10:00 ile 18:00 arası açığız.'
];

$client = new Client();

try {
    $response = $client->request('POST', 'https://api.plexorin.com/send-message', [
        'headers' => [
            'Authorization' => 'Bearer ' . $apiKey
        ],
        // Hata yanıtlarındaki "message" alanını da okuyabilmek için
        'http_errors' => false,
        'json' => $data
    ]);

    /*
    * Örnek başarılı yanıt (json):
    * {
    *    "code": 200,
    *    "data": { "sent": true, "conversation_id": 9041 }
    * }
    */
    // 504 aldıysanız istek yine de işlenmiş olabilir. Tekrar göndermeden önce kontrol edin.
    // Hatalarda HTTP durum kodu da "code" ile aynıdır: $response->getStatusCode()
    echo $response->getBody();
} catch (GuzzleException $e) {
    echo 'Guzzle Hatası: ' . $e->getMessage();
}
