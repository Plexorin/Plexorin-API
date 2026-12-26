<?php

// Bir bağlantıdaki görseli ya da videoyu medya kütüphanenize ekler (en fazla 100 MB).
// Gereken anahtar izni: Takvim içeriği oluşturma ve düzenleme
// Doküman: https://api.plexorin.com/docs

// API anahtarınızı buraya yerleştirin
$apiKey = 'API_ANAHTARINIZI_BURAYA_YAZIN';

// Gönderilecek JSON verisi
$data = [
    // Google Drive, Dropbox ve OneDrive paylaşım bağlantıları da olur
    'source_url' => 'https://example.com/gorsel.jpg'
];

$curl = curl_init();

curl_setopt_array($curl, [
    CURLOPT_URL            => 'https://api.plexorin.com/upload-media',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_HTTPHEADER     => [
        'Authorization: Bearer ' . $apiKey,
        'Content-Type: application/json'
    ],
    CURLOPT_POSTFIELDS     => json_encode($data)
]);

$response = curl_exec($curl);

if (curl_errno($curl)) {
    echo 'cURL Hatası: ' . curl_error($curl);
} else {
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
    // Hatalarda HTTP durum kodu da "code" ile aynıdır: curl_getinfo($curl, CURLINFO_RESPONSE_CODE)
    echo $response;
}
