# 🚗 Sistem Parkir — Laravel + Midtrans QRIS

Sistem parkir modern dengan 3 mode operasi:
- **Gate Masuk** `/customer` — cetak tiket parkir
- **Gate Keluar** `/exit` — scan tiket + bayar via QRIS (Midtrans)
- **Admin** `/admin` — dashboard, manajemen tiket, laporan

## Setup

```bash
composer install && npm install && npm run build
cp .env.example .env && php artisan key:generate
php artisan migrate
php artisan serve
```

## Konfigurasi Midtrans (.env)

```env
MIDTRANS_SERVER_KEY=SB-Mid-server-xxxx   # dari dashboard.sandbox.midtrans.com
MIDTRANS_CLIENT_KEY=SB-Mid-client-xxxx
MIDTRANS_IS_PRODUCTION=false

PARKING_RATE_PER_HOUR=2000   # Rp 2.000/jam
PARKING_MAX_RATE=20000        # Maks Rp 20.000
```

## Webhook Midtrans

Daftarkan di dashboard Midtrans:
```
https://yourdomain.com/exit/webhook
```

## Flow Gate Keluar

1. Scan barcode tiket → auto submit
2. QR Code muncul
3. Customer scan dengan e-wallet/banking  
4. Polling status setiap 3 detik
5. Bayar → layar hijau → 5 detik → reset

## Tarif

Rp 2.000/jam, maksimum Rp 20.000/hari (bisa diubah di .env)
