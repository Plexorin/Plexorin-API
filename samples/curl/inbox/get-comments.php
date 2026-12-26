<?php

// Yanıt bekleyen yorumları listeler.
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
    CURLOPT_URL            => 'https://api.plexorin.com/get-comments?' . http_build_query($query),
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
    *        "items": [
    *            {
    *                "comment_id": "17900000000000001",
    *                "platform": "instagram",
    *                "sender_name": "ayse.k",
    *                "content_id": "18000000000000002",
    *                "comment": "Fiyatı nedir?",
    *                "like_count": 0,
    *                "is_read": false,
    *                "created_at": "2026-12-25 09:12:00",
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
