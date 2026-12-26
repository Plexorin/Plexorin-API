# Plexorin API

Plexorin'in resmi API'si için PHP örnekleri. API ile mesajları ve yorumları okuyup yanıtlayabilir, gönderi planlayabilir, otomasyonları ve müşterileri kendi yazılımınızdan yönetebilirsiniz.

**[API dokümanı](https://api.plexorin.com/docs)**: bütün adresler, parametreleri ve örnek istekler.
[openapi.json](https://api.plexorin.com/openapi.json): istemci kodu üretmek ya da kullandığınız API aracına aktarmak için.

## Başlangıç

1. Plexorin'de **Profil > API Erişimi** bölümünden bir anahtar oluşturun.
2. Anahtarın neler yapabileceğini işaretleyin. Her anahtar hesapları listeleyebilir, gönderi oluşturup silebilir. Mesajlar, yorumlar ve diğer adresler için izin gerekir.
3. İlk isteğinizi gönderin:

```bash
curl https://api.plexorin.com/get-accounts \
  -H "Authorization: Bearer API_ANAHTARINIZ"
```

Anahtarı kendi sunucunuzda saklayın; tarayıcıda çalışan koda ya da herkese açık bir depoya koymayın.

## Örnekler

| İşlem | Adres | cURL | Guzzle | Anahtar izni |
| --- | --- | --- | --- | --- |
| Limitler ve kullanım | `GET /me` | [cURL](samples/curl/user-management/me.php) | [Guzzle](samples/guzzle/user-management/me.php) | Gerekmez |
| Bağlı hesaplar | `GET /get-accounts` | [cURL](samples/curl/user-management/get-accounts.php) | [Guzzle](samples/guzzle/user-management/get-accounts.php) | Gerekmez |
| Gönderi planlama ya da yayınlama | `POST /create-content` | [cURL](samples/curl/content-management/create-content.php) | [Guzzle](samples/guzzle/content-management/create-content.php) | Gerekmez |
| Planlanmış gönderiyi silme | `DELETE /delete-content` | [cURL](samples/curl/content-management/delete-content.php) | [Guzzle](samples/guzzle/content-management/delete-content.php) | Gerekmez |
| Mesajları okuma | `GET /get-messages` | [cURL](samples/curl/inbox/get-messages.php) | [Guzzle](samples/guzzle/inbox/get-messages.php) | Mesajları ve yorumları görüntüleme |
| Mesaja yanıt verme | `POST /send-message` | [cURL](samples/curl/inbox/send-message.php) | [Guzzle](samples/guzzle/inbox/send-message.php) | Mesajları ve yorumları yanıtlama |
| Yorumları okuma | `GET /get-comments` | [cURL](samples/curl/inbox/get-comments.php) | [Guzzle](samples/guzzle/inbox/get-comments.php) | Mesajları ve yorumları görüntüleme |
| Yoruma yanıt verme | `POST /reply-comment` | [cURL](samples/curl/inbox/reply-comment.php) | [Guzzle](samples/guzzle/inbox/reply-comment.php) | Mesajları ve yorumları yanıtlama |
| Medya yükleme | `POST /upload-media` | [cURL](samples/curl/planner/upload-media.php) | [Guzzle](samples/guzzle/planner/upload-media.php) | Takvim içeriği oluşturma ve düzenleme |
| Planlayıcıya gönderi ekleme | `POST /create-calendar-content` | [cURL](samples/curl/planner/create-calendar-content.php) | [Guzzle](samples/guzzle/planner/create-calendar-content.php) | Takvim içeriği oluşturma ve düzenleme |

## Dosya boyutu sınırı

| Yükleme yolu | Dosya başına en fazla |
| --- | --- |
| Bağlantıdan: `/create-content` ve `/upload-media` | 100 MB |
| Base64 olarak: `/upload-media` içinde `data_base64` | 20 MB |

API sınırları bütün planlarda aynıdır. Plus ve Premium planlarda YouTube için 500 MB'a kadar video, Plexorin uygulamasındaki planlayıcıdan yüklenebilir. Sosyal medya platformlarının kendi sınırları daha düşük olabilir.

## Yanıtlar ve hatalar

Başarılı yanıtta `code` 200'dür. Hatalarda `code` ve `message` alanlarını okuyun:

```json
{"code": 422, "message": "..."}
```

- HTTP durum kodu her adreste `code` ile aynıdır. Kullandığınız kütüphane 4xx ve 5xx yanıtlarda hata fırlatıyorsa (Guzzle gibi) `message` alanını o hatadan okuyun ya da örneklerdeki gibi `'http_errors' => false` kullanın.
- `400` ve `422`: bir parametre eksik, yanlış ya da bilinmiyor.
- `401`: anahtar eksik ya da yanlış.
- `403`: anahtarın izni yok, kayıt size ait değil ya da yayın tarihi geçmişte.
- `409`: `message` alanını okuyun, kararınız gerekiyor.
- `429`: planınızın limiti doldu.
- `5xx`: istek yine de işlenmiş olabilir. Mesajı ya da gönderiyi tekrar göndermeden önce kontrol edin.
