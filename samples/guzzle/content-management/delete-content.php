<?php

// Guzzle ile çalışmak için autoload dosyasını dahil etmeniz gerekir.
// "composer require guzzlehttp/guzzle" komutu ile Guzzle'ı projenize kurduktan sonra 
// aşağıdaki gibi "vendor/autoload.php" yi dahil edebilirsiniz.
require __DIR__ . '/vendor/autoload.php';

// Doküman: https://api.plexorin.com/docs

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

// API anahtarınızı buraya yerleştirin
$apiKey = 'API_ANAHTARINIZI_BURAYA_YAZIN';

// Gönderilecek JSON verisi
$data = [
    "content_id" => 12345, // create-content yanıtındaki content_id. Yalnızca henüz yayınlanmamış gönderi silinebilir.
];

// Guzzle Client örneği oluştur
$client = new Client();

try {
    // delete-content endpoint’ine DELETE isteği gönder
    $response = $client->request('DELETE', 'https://api.plexorin.com/delete-content', [
        // Hata yanıtlarındaki "message" alanını da okuyabilmek için
        'http_errors' => false,
        'headers' => [
            'Authorization' => 'Bearer ' . $apiKey,
            'Content-Type'  => 'application/json'
        ],
        // Göndereceğimiz veriyi `json` parametresi üzerinden tanımlıyoruz
        'json' => $data
    ]);

    // Dönen yanıtı alalım
    $body = (string) $response->getBody();

    /*
    * Örnek başarılı yanıt (json):
    * {
    *    "code": 200,
    *    "message": "Content successfully deleted."
    * }
    */
    // Hatalarda HTTP durum kodu da "code" ile aynıdır: $response->getStatusCode()
    echo $body;

} catch (GuzzleException $e) {
    // Guzzle kaynaklı bir hata oluşursa
    echo 'Guzzle Hatası: ' . $e->getMessage();
}
