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
    "accounts"         => [512], // get-accounts yanıtındaki id değerleri ya da tüm hesaplar için ["ALL"]
    "title"            => "İçerik Başlığı",
    "description"      => "İçerik açıklama yazısı",
    "content_type"     => "post", // post/reels/stories/video/carousel/feed/document
    // Herkese açık adres, en fazla 100 MB. Dosya uzantısıyla bitmelidir: jpg, jpeg, png, webp, mp4, mov, m4v
    "content_url"      => "https://example.com/gorsel.jpg",
    // Carousel için content_url yerine 2-10 adres. Fotoğraf ve video karıştırılamaz:
    // "content_urls"  => ["https://example.com/1.jpg", "https://example.com/2.jpg"],
    // İsteğe bağlı kapak görseli:
    // "cover_image_url" => "https://example.com/kapak.jpg",
    // UTC saati. Göndermezseniz ya da "NOW" yazarsanız gönderi hemen yayınlanır.
    "publish_date"     => "2027-01-15 10:00:00"
];

// Guzzle Client örneği oluştur
$client = new Client();

try {
    // create-content endpoint’ine POST isteği gönder
    $response = $client->request('POST', 'https://api.plexorin.com/create-content', [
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
    *    "message": "Content successfully created.",
    *    "data": {
    *        "accounts": ["512"],
    *        "title": "İçerik Başlığı",
    *        "description": "İçerik açıklama yazısı",
    *        "content_type": "post",
    *        "content_url": "https://example.com/gorsel.jpg",
    *        "cover_image_url": "",
    *        "link": "",
    *        "publish_date": "2027-01-15 10:00:00",
    *        "created_contents_data": [
    *            {
    *                "content_id": 12345,
    *                "account_id": "512",
    *                "platform": "Instagram",
    *                "content_url": null
    *            }
    *        ]
    *    }
    * }
    */
    /*
    * Örnek hatalı parametre yanıtı (json):
    * {
    *     "code": 400,
    *     "message": "Invalid parameters"
    * }
    */
    // Hatalarda HTTP durum kodu da "code" ile aynıdır: $response->getStatusCode()
    echo $body;

} catch (GuzzleException $e) {
    // Guzzle kaynaklı bir hata oluşursa
    echo 'Guzzle Hatası: ' . $e->getMessage();
}
