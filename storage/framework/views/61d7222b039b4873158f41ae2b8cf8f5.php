<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TIKET PARKIR — <?php echo e($ticket->code); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Lora:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <style>
        :root {
            --bg:      #0d0d0d;
            --surface: #161616;
            --border:  #2a2a2a;
            --accent:  #f5c518;
            --text:    #e8e8e8;
            --muted:   #555;
            --serif:   'Lora', Georgia, 'Times New Roman', serif;
            --display: 'Playfair Display', Georgia, serif;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            background: var(--bg);
            color: var(--text);
            font-family: var(--serif);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            padding: 40px 20px;
            background-image:
                linear-gradient(rgba(245,197,24,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(245,197,24,0.03) 1px, transparent 1px);
            background-size: 40px 40px;
        }
        .screen-header {
            width: 100%;
            max-width: 420px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 32px;
        }
        .screen-header a {
            font-family: var(--serif);
            font-size: 0.78rem;
            letter-spacing: 1px;
            color: var(--muted);
            text-decoration: none;
            border: 1px solid var(--border);
            padding: 8px 16px;
            transition: all 0.2s;
        }
        .screen-header a:hover { color: var(--accent); border-color: var(--accent); }
        .screen-header .logo {
            font-family: var(--display);
            font-size: 1.4rem;
            font-weight: 900;
            letter-spacing: 3px;
            color: var(--accent);
        }
        .ticket {
            width: 100%;
            max-width: 380px;
            background: var(--surface);
            border: 1px solid var(--border);
            position: relative;
            margin-bottom: 32px;
        }
        .ticket-header {
            background: var(--accent);
            color: #000;
            padding: 20px 28px;
            text-align: center;
        }
        .ticket-header .t-title {
            font-family: var(--display);
            font-weight: 900;
            font-size: 2rem;
            letter-spacing: 4px;
        }
        .ticket-header .t-sub {
            font-family: var(--serif);
            font-size: 0.62rem;
            letter-spacing: 2px;
            margin-top: 4px;
            opacity: 0.7;
        }
        .ticket-tear {
            height: 20px;
            background: var(--bg);
            position: relative;
            overflow: hidden;
        }
        .ticket-tear::before {
            content: '';
            position: absolute;
            top: 0; left: -10px; right: -10px;
            height: 20px;
            background: radial-gradient(circle at 50% 0, var(--bg) 10px, transparent 10px);
            background-size: 24px 20px;
            background-repeat: repeat-x;
        }
        .ticket-body { padding: 24px 28px; }
        .ticket-row {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            padding: 10px 0;
            border-bottom: 1px dashed #222;
        }
        .ticket-row:last-child { border-bottom: none; padding-bottom: 0; }
        .t-label {
            font-family: var(--serif);
            font-size: 0.65rem;
            letter-spacing: 2px;
            color: var(--muted);
            text-transform: uppercase;
        }
        .t-value {
            font-family: var(--serif);
            font-weight: 700;
            font-size: 0.9rem;
            color: var(--text);
            text-align: right;
        }
        .ticket-qr-block {
            margin-top: 24px;
            background: #fff;
            padding: 20px 16px 14px;
            text-align: center;
            border: 1px dashed #333;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }
        .qr-label {
            font-family: var(--serif);
            font-size: 0.58rem;
            letter-spacing: 2px;
            color: #888;
            text-transform: uppercase;
        }
        #qrcode { display: flex; justify-content: center; }
        #qrcode canvas, #qrcode img { display: block; }
        .t-code {
            font-family: var(--display);
            font-weight: 700;
            font-size: 1.2rem;
            letter-spacing: 3px;
            color: #111;
            margin-top: 4px;
        }
        .ticket-footer {
            padding: 16px 28px;
            border-top: 1px solid var(--border);
            text-align: center;
        }
        .t-footer-text {
            font-family: var(--serif);
            font-size: 0.6rem;
            letter-spacing: 1.5px;
            color: var(--muted);
            line-height: 1.9;
        }
        .print-btn {
            display: block;
            width: 100%;
            max-width: 380px;
            font-family: var(--display);
            font-weight: 700;
            font-size: 1.3rem;
            letter-spacing: 3px;
            padding: 18px;
            background: var(--accent);
            color: #000;
            border: none;
            cursor: pointer;
            transition: all 0.15s;
            margin-bottom: 12px;
        }
        .print-btn:hover { background: #ffd740; }
        .new-ticket-link {
            display: block;
            width: 100%;
            max-width: 380px;
            text-align: center;
            font-family: var(--serif);
            font-size: 0.75rem;
            letter-spacing: 2px;
            color: var(--muted);
            text-decoration: none;
            padding: 14px;
            border: 1px solid var(--border);
            transition: all 0.2s;
        }
        .new-ticket-link:hover { color: var(--text); border-color: #555; }

        /* ===== PRINT STYLES — THERMAL KASIR 80mm ===== */
        @media print {
            @page {
                size: 80mm auto;
                margin: 0;
            }
            body {
                background: #fff !important;
                color: #000 !important;
                padding: 0 !important;
                display: block !important;
                background-image: none !important;
                width: 80mm;
                /* Serif sangat baik di thermal: stroke tebal & kontras tinggi */
                font-family: Georgia, 'Times New Roman', serif !important;
            }
            .screen-header, .print-btn, .new-ticket-link { display: none !important; }
            .ticket {
                background: #fff !important;
                border: none !important;
                max-width: 100% !important;
                width: 80mm !important;
                margin: 0 !important;
                box-shadow: none !important;
            }
            .ticket-header {
                background: #000 !important;
                color: #fff !important;
                padding: 14px 16px !important;
            }
            .ticket-header .t-title {
                font-family: Georgia, serif !important;
                font-size: 1.6rem !important;
                color: #fff !important;
                letter-spacing: 3px !important;
                font-weight: bold !important;
            }
            .ticket-header .t-sub {
                font-family: Georgia, serif !important;
                color: #ccc !important;
                font-size: 0.55rem !important;
                letter-spacing: 1.5px !important;
            }
            .ticket-tear { display: none !important; }
            .ticket-body { padding: 10px 14px !important; }
            .ticket-row { border-color: #ddd !important; padding: 6px 0 !important; }
            .t-label {
                font-family: Georgia, serif !important;
                color: #444 !important;
                font-size: 0.6rem !important;
                letter-spacing: 1px !important;
            }
            .t-value {
                font-family: Georgia, serif !important;
                color: #000 !important;
                font-size: 0.85rem !important;
                font-weight: bold !important;
            }
            .ticket-qr-block {
                background: #fff !important;
                border: 1px solid #999 !important;
                padding: 12px 10px 10px !important;
                margin-top: 10px !important;
                gap: 6px !important;
            }
            .qr-label {
                font-family: Georgia, serif !important;
                color: #444 !important;
                font-size: 0.7rem !important;
                letter-spacing: 0.5px !important;
                font-weight: bold !important;
            }
            .t-code {
                font-family: Georgia, serif !important;
                color: #000 !important;
                font-size: 0.88rem !important;
                letter-spacing: 2px !important;
                font-weight: bold !important;
            }
            .ticket-footer {
                border-top: 2px solid #000 !important;
                padding: 10px 14px !important;
                background: #f0f0f0 !important;
            }
            .t-footer-text {
                font-family: Georgia, serif !important;
                color: #000 !important;
                font-size: 0.78rem !important;
                font-weight: bold !important;
                letter-spacing: 0.3px !important;
                line-height: 2 !important;
            }
        }
    </style>
</head>
<body>
    <?php if (! (request()->boolean('print_only'))): ?>
    <div class="screen-header">
        <a href="<?php echo e(route('customer.index')); ?>">← Kembali</a>
        <span class="logo">PARKIR</span>
        <a href="<?php echo e(route('home')); ?>">Home</a>
    </div>
    <?php endif; ?>

    <div class="ticket" id="printTicket">
        <div class="ticket-header">
            <div class="t-title">TIKET PARKIR</div>
            <div class="t-sub">Simpan Tiket Ini &middot; Jangan Hilangkan</div>
        </div>
        <div class="ticket-tear"></div>
        <div class="ticket-body">
            <div class="ticket-row">
                <span class="t-label">Tgl. Masuk</span>
                <span class="t-value"><?php echo e($ticket->entry_time->format('d/m/Y')); ?></span>
            </div>
            <div class="ticket-row">
                <span class="t-label">Jam Masuk</span>
                <span class="t-value"><?php echo e($ticket->entry_time->format('H:i:s')); ?></span>
            </div>
            <div class="ticket-qr-block">
                <span class="qr-label">Scan QR Code untuk Checkout</span>
                <div id="qrcode"></div>
                <div class="t-code"><?php echo e($ticket->code); ?></div>
            </div>
        </div>
        <div class="ticket-footer">
            <div class="t-footer-text">
                Tarif: Rp 2.000/Jam &middot; Maks. Rp 20.000/Hari<br>
                Tunjukkan tiket saat keluar<br>
                Tiket hilang dikenakan tarif maksimum
            </div>
        </div>
    </div>

    <?php if (! (request()->boolean('print_only'))): ?>
    <button class="print-btn" onclick="window.print()">🖨 Cetak Tiket</button>
    <a href="<?php echo e(route('customer.index')); ?>" class="new-ticket-link">+ Tiket Baru</a>
    <?php endif; ?>

    <script>
        new QRCode(document.getElementById("qrcode"), {
            text: '<?php echo e($ticket->code); ?>',
            width:  200,
            height: 200,
            colorDark:  "#000000",
            colorLight: "#ffffff",
            correctLevel: QRCode.CorrectLevel.M
        });

        window.addEventListener('load', function () {
            setTimeout(function () {
                window.print();
            }, 700);
        });
    </script>
</body>
</html>
<?php /**PATH D:\sistem-parkir-laravel\resources\views/customer/ticket.blade.php ENDPATH**/ ?>