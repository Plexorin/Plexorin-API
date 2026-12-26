<?php

// Guzzle'ı "composer require guzzlehttp/guzzle" komutu ile projenize kurduktan sonra
// aşağıdaki gibi "vendor/autoload.php" yi dahil edebilirsiniz.
require __DIR__ . '/vendor/autoload.php';

// Planlayıcıya gönderi ekler. Bu örnek taslak kaydeder, yayınlamaz.
// Gereken anahtar izni: Takvim içeriği oluşturma ve düzenleme
// Doküman: https://api.plexorin.com/docs

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

// API anahtarınızı buraya yerleştirin
$apiKey = 'API_ANAHTARINIZI_BURAYA_YAZIN';

// Gönderilecek JSON verisi
$data = [
    'choose_account'     => [512], // get-accounts yanıtındaki id değerleri
    'content_title'      => 'Yeni sezon',
    'caption'            => 'Yeni sezonumuz bugün başlıyor.',
    'content_type'       => 'post',
    'content_start_date' => '2027-01-15T10:00:00+03:00',
    // upload-media yanıtındaki content_file_item, olduğu gibi
    'content_file'       => [['filePath' => 'https://...', 'file_size' => 184320]],
    'save_mode'          => 'draft' // Bu satırı silerseniz gönderi verdiğiniz tarihte yayınlanır
];

$client = new Client();

try {
    $response = $client->request('POST', 'https://api.plexorin.com/create-calendar-content', [
        'headers' => [
            'Authorization' => 'Bearer ' . $apiKey
        ],
        // Hata yanıtlarındaki "message" alanını da okuyabilmek için
        'http_errors' => false,
        'json' => $data
    ]);

    // Başarılı yanıtta yeni gönderilerin id değerleri content_ids alanındadır.
    // Hatalarda HTTP durum kodu da "code" ile aynıdır: $response->getStatusCode()
    echo $response->getBody();
} catch (GuzzleException $e) {
    echo 'Guzzle Hatası: ' . $e->getMessage();
}
