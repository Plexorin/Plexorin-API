<?php

// Guzzle'ı "composer require guzzlehttp/guzzle" komutu ile projenize kurduktan sonra
// aşağıdaki gibi "vendor/autoload.php" yi dahil edebilirsiniz.
require __DIR__ . '/vendor/autoload.php';

// Bir bağlantıdaki görseli ya da videoyu medya kütüphanenize ekler (en fazla 100 MB).
// Gereken anahtar izni: Takvim içeriği oluşturma ve düzenleme
// Doküman: https://api.plexorin.com/docs

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

// API anahtarınızı buraya yerleştirin
$apiKey = 'API_ANAHTARINIZI_BURAYA_YAZIN';

// Gönderilecek JSON verisi
$data = [
    // Google Drive, Dropbox ve OneDrive paylaşım bağlantıları da olur
    'source_url' => 'https://example.com/gorsel.jpg'
];

$client = new Client();

try {
    $response = $client->request('POST', 'https://api.plexorin.com/upload-media', [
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
    *    "data": {
    *        ...,
    *        "content_file_item": { "filePath": "https://...", "file_size": 184320 } // create-calendar-content için
    *    }
    * }
    */
    // Hatalarda HTTP durum kodu da "code" ile aynıdır: $response->getStatusCode()
    echo $response->getBody();
} catch (GuzzleException $e) {
    echo 'Guzzle Hatası: ' . $e->getMessage();
}
