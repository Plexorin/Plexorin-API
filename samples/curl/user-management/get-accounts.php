<?php

// Doküman: https://api.plexorin.com/docs

// API anahtarınızı buraya yerleştirin
$apiKey = 'API_ANAHTARINIZI_BURAYA_YAZIN';

// cURL oturumunu başlat
$curl = curl_init();

// cURL seçeneklerini ayarla
/* 
* cURL kodu;
*     curl --location 'https://api.plexorin.com/get-accounts' \
*     --header 'Authorization: Bearer apiKey'
*/
curl_setopt_array($curl, [
    CURLOPT_URL => 'https://api.plexorin.com/get-accounts',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        'Authorization: Bearer ' . $apiKey
    ]
]);

// İstek gönder ve cevabı al
$response = curl_exec($curl);

// Eğer cURL ile ilgili bir hata oluşmuşsa, hata mesajını yazdır
if (curl_errno($curl)) {
    echo 'cURL Hatası: ' . curl_error($curl);
} else {
    // Hatasız cURL yanıtı
    /*
    * Örnek başarılı yanıt (json):
    * {
    *    "code": 200,
    *    "data": [
    *        {
    *            "id": 512,
    *            "platform": "instagram",
    *            "account_username": "plexorin",
    *            "account_name": "Plexorin",
    *            "connection_date": "2025-01-01 00:00:00"
    *        }
    *    ]
    * }
    */
    // Hatalarda HTTP durum kodu da "code" ile aynıdır: curl_getinfo($curl, CURLINFO_RESPONSE_CODE)
    echo $response;
}
