# Dijital Cüzdan

PHP ile yazılmış basit bir cüzdan uygulaması. Bakiyeden harcama yapılır ya da kumbaraya para aktarılır.

## Özellikler

- 15.000 TL başlangıç bakiyesi
- TL, USD ve EUR ile işlem (sabit örnek kurlar: 1 USD = 32 TL, 1 EUR = 35 TL)
- Kumbaraya aktarımda %1,5 bonus
- Negatif tutar ve yetersiz bakiye kontrolü

Bakiye PHP oturumunda (session) tutulur. Veritabanı yoktur, oturum kapanınca bilgiler sıfırlanır.

## Teknolojiler

PHP · Bootstrap

## Çalıştırma

PHP kurulu olmalı.

```bash
php -S localhost:8000
```

Ardından http://localhost:8000 adresini açın.
