<?php

// Doküman: https://api.plexorin.com/docs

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

// cURL oturumunu başlat
$curl = curl_init();

// cURL seçeneklerini ayarla
curl_setopt_array($curl, [
    CURLOPT_URL            => 'https://api.plexorin.com/create-content',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true, // POST isteğini belirtir
    CURLOPT_HTTPHEADER     => [
        'Authorization: Bearer ' . $apiKey,
        'Content-Type: application/json'
    ],
    // Göndereceğimiz veriyi JSON’a çevirip POSTFIELDS olarak ekliyoruz
    CURLOPT_POSTFIELDS     => json_encode($data)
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
    // Hatalarda HTTP durum kodu da "code" ile aynıdır: curl_getinfo($curl, CURLINFO_RESPONSE_CODE)
    echo $response;
}
