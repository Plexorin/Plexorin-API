<?php

// Bir yoruma herkese açık yanıt verir. Yanıt hemen yayınlanır.
// Gereken anahtar izni: Mesajları ve yorumları yanıtlama
// Doküman: https://api.plexorin.com/docs

// API anahtarınızı buraya yerleştirin
$apiKey = 'API_ANAHTARINIZI_BURAYA_YAZIN';

// Gönderilecek JSON verisi
$data = [
    'comment_id' => '17900000000000001', // get-comments yanıtındaki comment_id
    'message'    => 'Teşekkürler! Ayrıntıları mesajla gönderdik.'
];

$curl = curl_init();

curl_setopt_array($curl, [
    CURLOPT_URL            => 'https://api.plexorin.com/reply-comment',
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
    *    "data": { "sent": true, "comment_id": "17900000000000001" }
    * }
    */
    // 504 aldıysanız istek yine de işlenmiş olabilir. Tekrar göndermeden önce kontrol edin.
    // Hatalarda HTTP durum kodu da "code" ile aynıdır: curl_getinfo($curl, CURLINFO_RESPONSE_CODE)
    echo $response;
}
