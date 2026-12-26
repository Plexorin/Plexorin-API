<?php

// Yanıt bekleyen sohbetleri listeler.
// Gereken anahtar izni: Mesajları ve yorumları görüntüleme
// Doküman: https://api.plexorin.com/docs

// API anahtarınızı buraya yerleştirin
$apiKey = 'API_ANAHTARINIZI_BURAYA_YAZIN';

// Adrese eklenecek parametreler
$query = [
    'unanswered' => 'true', // yalnızca yanıt bekleyenler
    'limit'      => 20
];

$curl = curl_init();

curl_setopt_array($curl, [
    CURLOPT_URL            => 'https://api.plexorin.com/get-messages?' . http_build_query($query),
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER     => [
        'Authorization: Bearer ' . $apiKey
    ]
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
    // Hatalarda HTTP durum kodu da "code" ile aynıdır: curl_getinfo($curl, CURLINFO_RESPONSE_CODE)
    echo $response;
}
