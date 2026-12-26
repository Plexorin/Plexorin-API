<?php

// Guzzle'ı "composer require guzzlehttp/guzzle" komutu ile projenize kurduktan sonra
// aşağıdaki gibi "vendor/autoload.php" yi dahil edebilirsiniz.
require __DIR__ . '/vendor/autoload.php';

// Bir yoruma herkese açık yanıt verir. Yanıt hemen yayınlanır.
// Gereken anahtar izni: Mesajları ve yorumları yanıtlama
// Doküman: https://api.plexorin.com/docs

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

// API anahtarınızı buraya yerleştirin
$apiKey = 'API_ANAHTARINIZI_BURAYA_YAZIN';

// Gönderilecek JSON verisi
$data = [
    'comment_id' => '17900000000000001', // get-comments yanıtındaki comment_id
    'message'    => 'Teşekkürler! Ayrıntıları mesajla gönderdik.'
];

$client = new Client();

try {
    $response = $client->request('POST', 'https://api.plexorin.com/reply-comment', [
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
    *    "data": { "sent": true, "comment_id": "17900000000000001" }
    * }
    */
    // 504 aldıysanız istek yine de işlenmiş olabilir. Tekrar göndermeden önce kontrol edin.
    // Hatalarda HTTP durum kodu da "code" ile aynıdır: $response->getStatusCode()
    echo $response->getBody();
} catch (GuzzleException $e) {
    echo 'Guzzle Hatası: ' . $e->getMessage();
}
