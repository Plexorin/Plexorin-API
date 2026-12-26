<?php

// Bir sohbete yanıt gönderir. Mesaj müşteriye hemen gider ve geri alınamaz.
// Gereken anahtar izni: Mesajları ve yorumları yanıtlama
// Doküman: https://api.plexorin.com/docs

// API anahtarınızı buraya yerleştirin
$apiKey = 'API_ANAHTARINIZI_BURAYA_YAZIN';

// Gönderilecek JSON verisi
$data = [
    'conversation_id' => 9041, // get-messages yanıtındaki conversation_id
    'message'         => 'Evet, 10:00 ile 18:00 arası açığız.'
];

$curl = curl_init();

curl_setopt_array($curl, [
    CURLOPT_URL            => 'https://api.plexorin.com/send-message',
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
    *    "data": { "sent": true, "conversation_id": 9041 }
    * }
    */
    // 504 aldıysanız istek yine de işlenmiş olabilir. Tekrar göndermeden önce kontrol edin.
    // Hatalarda HTTP durum kodu da "code" ile aynıdır: curl_getinfo($curl, CURLINFO_RESPONSE_CODE)
    echo $response;
}
