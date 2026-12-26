<?php

// Planlayıcıya gönderi ekler. Bu örnek taslak kaydeder, yayınlamaz.
// Gereken anahtar izni: Takvim içeriği oluşturma ve düzenleme
// Doküman: https://api.plexorin.com/docs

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

$curl = curl_init();

curl_setopt_array($curl, [
    CURLOPT_URL            => 'https://api.plexorin.com/create-calendar-content',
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
    // Başarılı yanıtta yeni gönderilerin id değerleri content_ids alanındadır.
    // Hatalarda HTTP durum kodu da "code" ile aynıdır: curl_getinfo($curl, CURLINFO_RESPONSE_CODE)
    echo $response;
}
