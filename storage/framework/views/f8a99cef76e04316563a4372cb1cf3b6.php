<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GATE KELUAR — PARKIR SYSTEM</title>
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Share+Tech+Mono&family=Bebas+Neue&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
    <style>
        :root {
            --bg:      #0d0d0d;
            --surface: #161616;
            --border:  #2a2a2a;
            --accent:  #f5c518;
            --green:   #00e676;
            --red:     #ff4b1f;
            --text:    #e8e8e8;
            --muted:   #555;
            --mono:    'Share Tech Mono', monospace;
            --display: 'Bebas Neue', cursive;
            --body:    'DM Sans', sans-serif;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: var(--body);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background-image:
                linear-gradient(rgba(245,197,24,0.025) 1px, transparent 1px),
                linear-gradient(90deg, rgba(245,197,24,0.025) 1px, transparent 1px);
            background-size: 40px 40px;
        }

        /* ── TOP BAR ── */
        .topbar {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 10px 28px;
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .topbar-back {
            text-decoration: none;
            font-family: var(--mono);
            font-size: 0.7rem;
            letter-spacing: 3px;
            color: var(--muted);
            transition: color 0.2s;
        }
        .topbar-back:hover { color: var(--accent); }
        .topbar-title {
            font-family: var(--mono);
            font-size: 0.7rem;
            letter-spacing: 4px;
            color: var(--accent);
        }
        .topbar-time {
            font-family: var(--mono);
            font-size: 0.7rem;
            letter-spacing: 2px;
            color: var(--muted);
            margin-left: auto;
        }

        /* ── SCREENS ── */
        .screen { display: none; flex: 1; }
        .screen.active { display: flex; }

        /* ── SCAN SCREEN ── */
        #screen-scan {
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px 24px;
        }

        .scan-label {
            font-family: var(--mono);
            font-size: 0.7rem;
            letter-spacing: 6px;
            color: var(--accent);
            margin-bottom: 20px;
        }
        .scan-title {
            font-family: var(--display);
            font-size: clamp(3rem, 12vw, 6rem);
            letter-spacing: 6px;
            text-align: center;
            line-height: 0.9;
            margin-bottom: 8px;
        }
        .scan-sub {
            font-family: var(--mono);
            font-size: 0.7rem;
            letter-spacing: 4px;
            color: var(--muted);
            margin-bottom: 48px;
        }

        .scan-input-wrap {
            position: relative;
            width: 100%;
            max-width: 600px;
        }
        .scan-input {
            width: 100%;
            background: var(--surface);
            border: 2px solid var(--border);
            color: var(--text);
            font-family: var(--mono);
            font-size: clamp(1.4rem, 5vw, 2.2rem);
            letter-spacing: 6px;
            text-align: center;
            padding: 28px 24px;
            outline: none;
            text-transform: uppercase;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .scan-input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(245,197,24,0.1);
        }
        .scan-input::placeholder {
            color: var(--muted);
            letter-spacing: 4px;
        }

        .scan-hint {
            font-family: var(--mono);
            font-size: 0.65rem;
            letter-spacing: 3px;
            color: var(--muted);
            text-align: center;
            margin-top: 16px;
        }

        .scan-error {
            background: rgba(255,75,31,0.1);
            border: 1px solid var(--red);
            color: var(--red);
            font-family: var(--mono);
            font-size: 0.75rem;
            letter-spacing: 2px;
            padding: 14px 20px;
            text-align: center;
            margin-top: 16px;
            width: 100%;
            max-width: 600px;
            display: none;
        }
        .scan-error.show { display: block; }

        /* ── PAYMENT SCREEN ── */
        #screen-payment {
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 32px 24px;
            gap: 0;
        }

        .payment-header {
            text-align: center;
            margin-bottom: 28px;
        }
        .payment-label {
            font-family: var(--mono);
            font-size: 0.65rem;
            letter-spacing: 5px;
            color: var(--accent);
            margin-bottom: 8px;
        }
        .payment-title {
            font-family: var(--display);
            font-size: clamp(2.5rem, 8vw, 4.5rem);
            letter-spacing: 4px;
        }

        .payment-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            width: 100%;
            max-width: 700px;
            margin-bottom: 24px;
        }

        .payment-card {
            background: var(--surface);
            border: 1px solid var(--border);
            padding: 20px;
        }
        .payment-card-label {
            font-family: var(--mono);
            font-size: 0.6rem;
            letter-spacing: 3px;
            color: var(--muted);
            margin-bottom: 6px;
        }
        .payment-card-value {
            font-family: var(--mono);
            font-size: 1rem;
            letter-spacing: 2px;
            color: var(--text);
        }
        .payment-card-value.big {
            font-family: var(--display);
            font-size: 1.8rem;
            letter-spacing: 3px;
            color: var(--accent);
        }

        .qr-section {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 16px;
            margin-bottom: 20px;
        }

        .qr-wrapper {
            background: white;
            padding: 16px;
            display: inline-block;
            border: 3px solid var(--accent);
        }

        /* BCA VA block */
        .va-section {
            width: 100%;
            max-width: 420px;
            background: var(--surface);
            border: 1px solid var(--border);
            padding: 12px 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 12px;
            border-radius: 8px;
        }
        .va-bank {
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 56px;
            height: 56px;
            background: #0033A0;
            border-radius: 8px;
            color: white;
            font-weight: 700;
            font-family: var(--mono);
        }
        .va-details {
            flex: 1;
            min-width: 0;
        }
        .va-label {
            font-family: var(--mono);
            font-size: 0.7rem;
            color: var(--muted);
            letter-spacing: 2px;
            margin-bottom: 6px;
        }
        .va-row { display:flex; align-items:center; gap:10px; }
        .va-number {
            font-family: var(--mono);
            font-size: 1.05rem;
            letter-spacing: 2px;
            color: var(--text);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .va-copy-btn {
            background: var(--accent);
            border: none;
            color: #111;
            padding: 6px 10px;
            border-radius: 6px;
            font-family: var(--mono);
            font-size: 0.75rem;
            cursor: pointer;
        }
        .va-amount { font-family: var(--mono); font-size:0.75rem; color:var(--muted); margin-top:6px; }

        .qr-instruction {
            font-family: var(--mono);
            font-size: 0.7rem;
            letter-spacing: 3px;
            color: var(--muted);
            text-align: center;
        }

        .payment-status {
            font-family: var(--mono);
            font-size: 0.75rem;
            letter-spacing: 3px;
            color: var(--muted);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .pulse-dot {
            width: 8px; height: 8px;
            border-radius: 50%;
            background: var(--accent);
            animation: pulse 1.5s infinite;
            flex-shrink: 0;
        }
        .expire-bar-wrap {
            width: 100%;
            max-width: 400px;
            background: var(--surface);
            border: 1px solid var(--border);
            height: 4px;
            margin-top: 8px;
        }
        .expire-bar {
            height: 100%;
            background: var(--accent);
            transition: width 1s linear;
        }

        /* ── SUCCESS SCREEN ── */
        #screen-success {
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px 24px;
            text-align: center;
        }

        .success-icon {
            font-size: 5rem;
            margin-bottom: 24px;
            animation: popIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275) both;
        }
        .success-title {
            font-family: var(--display);
            font-size: clamp(4rem, 14vw, 8rem);
            letter-spacing: 6px;
            color: var(--green);
            line-height: 0.9;
            margin-bottom: 12px;
            animation: fadeUp 0.5s 0.1s ease both;
        }
        .success-sub {
            font-family: var(--mono);
            font-size: 0.75rem;
            letter-spacing: 4px;
            color: var(--muted);
            margin-bottom: 40px;
            animation: fadeUp 0.5s 0.2s ease both;
        }
        .success-card {
            background: var(--surface);
            border: 1px solid var(--green);
            padding: 24px 40px;
            font-family: var(--mono);
            font-size: 0.8rem;
            letter-spacing: 2px;
            line-height: 2;
            text-align: left;
            animation: fadeUp 0.5s 0.3s ease both;
            box-shadow: 0 0 30px rgba(0,230,118,0.1);
        }
        .success-card .key { color: var(--muted); }
        .success-card .val { color: var(--text); }
        .success-card .val.green { color: var(--green); }

        .countdown-bar-wrap {
            width: 100%;
            max-width: 400px;
            background: var(--surface);
            border: 1px solid var(--border);
            height: 4px;
            margin-top: 28px;
            animation: fadeUp 0.5s 0.4s ease both;
        }
        .countdown-bar {
            height: 100%;
            background: var(--green);
            transition: width 0.1s linear;
        }
        .countdown-text {
            font-family: var(--mono);
            font-size: 0.65rem;
            letter-spacing: 3px;
            color: var(--muted);
            margin-top: 8px;
            animation: fadeUp 0.5s 0.4s ease both;
        }

        /* ── LOADING ── */
        .loading-overlay {
            position: fixed;
            inset: 0;
            background: rgba(13,13,13,0.85);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 100;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.2s;
        }
        .loading-overlay.show {
            opacity: 1;
            pointer-events: all;
        }
        .loading-spinner {
            width: 48px; height: 48px;
            border: 3px solid var(--border);
            border-top-color: var(--accent);
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.2; }
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        @keyframes popIn {
            from { opacity: 0; transform: scale(0.5); }
            to   { opacity: 1; transform: scale(1); }
        }
    </style>
</head>
<body>

<div class="topbar">
    <a href="<?php echo e(route('home')); ?>" class="topbar-back">← HOME</a>
    <span class="topbar-title">● GATE KELUAR</span>
    <span class="topbar-time" id="clock">--:--:--</span>
</div>

<!-- ═══ SCREEN 1: SCAN INPUT ═══ -->
<div id="screen-scan" class="screen active">
    <p class="scan-label">● GATE KELUAR</p>
    <h1 class="scan-title">SCAN<br>TIKET</h1>
    <p class="scan-sub">ARAHKAN SCANNER KE BARCODE TIKET</p>

    <div class="scan-input-wrap">
        <input
            type="text"
            id="ticket-input"
            class="scan-input"
            placeholder="PKR-XXXXXXXX-XXXX"
            autocomplete="off"
            autofocus
        >
    </div>

    <div id="scan-error" class="scan-error"></div>

    <p class="scan-hint" style="margin-top: 24px;">
        TEKAN <kbd style="background:#222;padding:2px 6px;border:1px solid #333;">ENTER</kbd>
        ATAU TUNGGU SCAN OTOMATIS
    </p>
</div>

<!-- ═══ SCREEN 2: PAYMENT / QRIS ═══ -->
<div id="screen-payment" class="screen">
    <div class="payment-header">
        <p class="payment-label">● PEMBAYARAN VIA QRIS</p>
        <h1 class="payment-title">SCAN & BAYAR</h1>
    </div>

    <div class="payment-grid">
        <div class="payment-card">
            <p class="payment-card-label">KODE TIKET</p>
            <p class="payment-card-value" id="pay-code">—</p>
        </div>
        <div class="payment-card">
            <p class="payment-card-label">WAKTU MASUK</p>
            <p class="payment-card-value" id="pay-entry">—</p>
        </div>
        <div class="payment-card">
            <p class="payment-card-label">DURASI PARKIR</p>
            <p class="payment-card-value" id="pay-duration">—</p>
        </div>
        <div class="payment-card">
            <p class="payment-card-label">TOTAL BAYAR</p>
            <p class="payment-card-value big" id="pay-amount">—</p>
        </div>
    </div>

    <div class="qr-section">
        <div class="qr-wrapper">
            <div id="qrcode"></div>
        </div>

        <!-- BCA Virtual Account (visual helper) -->
        <div class="va-section" id="va-section" aria-hidden="true">
            <div class="va-bank">BCA</div>
            <div class="va-details">
                <div class="va-label">VIRTUAL ACCOUNT (BCA)</div>
                <div class="va-row">
                    <div id="va-number" class="va-number">—</div>
                    <button id="va-copy-btn" class="va-copy-btn" aria-label="Salin nomor VA">SALIN</button>
                </div>
                <div id="va-amount" class="va-amount">—</div>
            </div>
        </div>

        <p class="qr-instruction">SCAN QR CODE MENGGUNAKAN APLIKASI E-WALLET / BANKING</p>

        <div class="payment-status">
            <span class="pulse-dot"></span>
            <span id="pay-status-text">MENUNGGU PEMBAYARAN...</span>
        </div>

        <div class="expire-bar-wrap">
            <div class="expire-bar" id="expire-bar" style="width:100%"></div>
        </div>
        <p style="font-family:var(--mono);font-size:0.6rem;letter-spacing:2px;color:var(--muted);">
            QR BERLAKU: <span id="expire-countdown">15:00</span>
        </p>
    </div>
</div>

<!-- ═══ SCREEN 3: SUCCESS ═══ -->
<div id="screen-success" class="screen">
    <div class="success-icon">✅</div>
    <h1 class="success-title">PEMBAYARAN<br>BERHASIL</h1>
    <p class="success-sub">TERIMA KASIH · SELAMAT JALAN</p>

    <div class="success-card" id="success-details">
        <div><span class="key">TIKET &nbsp;&nbsp;&nbsp;&nbsp; : </span><span class="val" id="succ-code">—</span></div>
        <div><span class="key">MASUK &nbsp;&nbsp;&nbsp; : </span><span class="val" id="succ-entry">—</span></div>
        <div><span class="key">DURASI &nbsp;&nbsp; : </span><span class="val" id="succ-duration">—</span></div>
        <div><span class="key">TOTAL &nbsp;&nbsp;&nbsp;&nbsp; : </span><span class="val green" id="succ-amount">—</span></div>
    </div>

    <div class="countdown-bar-wrap">
        <div class="countdown-bar" id="countdown-bar" style="width:100%"></div>
    </div>
    <p class="countdown-text" id="countdown-text">KEMBALI KE HALAMAN SCAN DALAM 5 DETIK...</p>
</div>

<!-- Loading overlay -->
<div class="loading-overlay" id="loading">
    <div class="loading-spinner"></div>
</div>

<script>
// ── STATE ──────────────────────────────────────────────────────────────
let currentOrderId     = null;
let pollInterval       = null;
let expireInterval     = null;
let expireSeconds      = 900; // 15 min
let countdownInterval  = null;
let ticketData         = null;

// ── CLOCK ──────────────────────────────────────────────────────────────
function updateClock() {
    document.getElementById('clock').textContent =
        new Date().toLocaleTimeString('id-ID', { hour12: false });
}
updateClock();
setInterval(updateClock, 1000);

// ── SCREENS ────────────────────────────────────────────────────────────
function showScreen(id) {
    document.querySelectorAll('.screen').forEach(s => s.classList.remove('active'));
    document.getElementById(id).classList.add('active');
}

// ── LOADING ────────────────────────────────────────────────────────────
function setLoading(show) {
    document.getElementById('loading').classList.toggle('show', show);
}

// ── INPUT HANDLING ─────────────────────────────────────────────────────
const input = document.getElementById('ticket-input');
let inputTimer = null;

// Auto-submit after typing stops (for barcode scanner)
input.addEventListener('input', () => {
    clearTimeout(inputTimer);
    const val = input.value.trim();
    if (val.length >= 15) {
        // Long enough to be a valid code — submit immediately
        inputTimer = setTimeout(submitCode, 300);
    } else if (val.length > 0) {
        inputTimer = setTimeout(submitCode, 1200);
    }
});

input.addEventListener('keydown', (e) => {
    if (e.key === 'Enter') {
        clearTimeout(inputTimer);
        submitCode();
    }
});

// ── SUBMIT CODE ────────────────────────────────────────────────────────
async function submitCode() {
    const code = input.value.trim().toUpperCase();
    if (!code) return;

    const errorEl = document.getElementById('scan-error');
    errorEl.classList.remove('show');

    setLoading(true);

    try {
        const res = await fetch('<?php echo e(route("exit.lookup")); ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({ code }),
        });

        const data = await res.json();

        if (!res.ok) {
            showError(data.error || 'Terjadi kesalahan.');
            input.value = '';
            input.focus();
            return;
        }

        // Store ticket info
        ticketData = data.ticket;
        currentOrderId = data.payment.order_id;

        // Populate payment screen
        document.getElementById('pay-code').textContent     = data.ticket.code;
        document.getElementById('pay-entry').textContent    = data.ticket.entry_time;
        document.getElementById('pay-duration').textContent = formatDuration(data.ticket.duration_minutes);
        document.getElementById('pay-amount').textContent   = data.ticket.amount_formatted;

        // Generate QR
        document.getElementById('qrcode').innerHTML = '';
        if (data.payment.qr_string) {
            new QRCode(document.getElementById('qrcode'), {
                text:          data.payment.qr_string,
                width:         240,
                height:        240,
                colorDark:     '#000000',
                colorLight:    '#ffffff',
                correctLevel:  QRCode.CorrectLevel.M,
            });
        } else {
            document.getElementById('qrcode').innerHTML =
                '<div style="width:240px;height:240px;display:flex;align-items:center;justify-content:center;background:#f5f5f5;color:#333;font-size:0.7rem;text-align:center;padding:16px;">' +
                'QR STRING TIDAK TERSEDIA<br><br>Cek konfigurasi<br>MIDTRANS_SERVER_KEY<br>di .env' +
                '</div>';
        }

        // Prepare BCA VA visual (placeholder). Use actual VA if backend provides one.
        try {
            const vaEl = document.getElementById('va-number');
            const vaAmountEl = document.getElementById('va-amount');
            const copyBtn = document.getElementById('va-copy-btn');
            const vaSection = document.getElementById('va-section');

            // prefer server-provided VA (data.payment.va_number), fallback to derived from order id
            const vaFromServer = data.payment?.va_number || null;
            const vaValue = vaFromServer || generateVaFromOrder(data.payment?.order_id || currentOrderId);

            // show the section
            if (vaSection) vaSection.removeAttribute('aria-hidden');

            // display formatted (grouped) and store raw value on dataset
            const formatted = (vaValue || '—').toString().replace(/(\d{4})(?=\d)/g, '$1 ');
            if (vaEl) { vaEl.textContent = formatted; vaEl.dataset.value = vaValue; }
            if (vaAmountEl) vaAmountEl.textContent = data.ticket.amount_formatted || '—';

            if (copyBtn) {
                copyBtn.onclick = async () => {
                    try {
                        const toCopy = (vaEl && vaEl.dataset.value) ? vaEl.dataset.value : (vaEl ? vaEl.textContent.replace(/\s/g, '') : '');
                        await navigator.clipboard.writeText(toCopy);
                        const prev = copyBtn.textContent;
                        copyBtn.textContent = 'TERSALIN';
                        setTimeout(() => copyBtn.textContent = prev, 1400);
                    } catch (e) {
                        // ignore
                    }
                };
            }
        } catch (e) {
            // ignore if DOM nodes not present
        }

        // Start expire countdown
        startExpireCountdown(15 * 60);

        // Start polling
        startPolling();

        showScreen('screen-payment');

    } catch (err) {
        showError('Koneksi gagal. Coba lagi.');
        input.value = '';
        input.focus();
    } finally {
        setLoading(false);
    }
}

function showError(msg) {
    const el = document.getElementById('scan-error');
    el.textContent = '⚠ ' + msg.toUpperCase();
    el.classList.add('show');
    setTimeout(() => el.classList.remove('show'), 4000);
}

// ── POLLING ────────────────────────────────────────────────────────────
function startPolling() {
    stopPolling();
    pollInterval = setInterval(checkPayment, 3000);
}

function stopPolling() {
    if (pollInterval) {
        clearInterval(pollInterval);
        pollInterval = null;
    }
}

async function checkPayment() {
    if (!currentOrderId) return;

    try {
        const res = await fetch(`<?php echo e(route("exit.check")); ?>?order_id=${encodeURIComponent(currentOrderId)}`);
        const data = await res.json();

        if (data.status === 'paid') {
            stopPolling();
            stopExpireCountdown();
            showSuccess();
        } else if (['expire', 'cancel', 'deny'].includes(data.status)) {
            stopPolling();
            stopExpireCountdown();
            document.getElementById('pay-status-text').textContent = 'PEMBAYARAN KADALUARSA / DIBATALKAN';
            setTimeout(resetToScan, 3000);
        }
    } catch (e) {
        // Silent — will retry next tick
    }
}

// ── EXPIRE COUNTDOWN ───────────────────────────────────────────────────
function startExpireCountdown(seconds) {
    expireSeconds = seconds;
    stopExpireCountdown();

    updateExpireDisplay();
    expireInterval = setInterval(() => {
        expireSeconds--;
        updateExpireDisplay();
        if (expireSeconds <= 0) {
            stopExpireCountdown();
            stopPolling();
            resetToScan();
        }
    }, 1000);
}

function stopExpireCountdown() {
    if (expireInterval) {
        clearInterval(expireInterval);
        expireInterval = null;
    }
}

function updateExpireDisplay() {
    const mins = Math.floor(expireSeconds / 60);
    const secs = expireSeconds % 60;
    document.getElementById('expire-countdown').textContent =
        `${String(mins).padStart(2,'0')}:${String(secs).padStart(2,'0')}`;

    const pct = (expireSeconds / (15 * 60)) * 100;
    document.getElementById('expire-bar').style.width = pct + '%';
}

// ── SUCCESS ────────────────────────────────────────────────────────────
function showSuccess() {
    if (ticketData) {
        document.getElementById('succ-code').textContent     = ticketData.code;
        document.getElementById('succ-entry').textContent    = ticketData.entry_time;
        document.getElementById('succ-duration').textContent = formatDuration(ticketData.duration_minutes);
        document.getElementById('succ-amount').textContent   = ticketData.amount_formatted;
    }

    showScreen('screen-success');
    startSuccessCountdown(5);
}

function startSuccessCountdown(seconds) {
    let remaining = seconds;
    const bar  = document.getElementById('countdown-bar');
    const text = document.getElementById('countdown-text');

    text.textContent = `KEMBALI KE HALAMAN SCAN DALAM ${remaining} DETIK...`;

    countdownInterval = setInterval(() => {
        remaining--;
        bar.style.width = (remaining / seconds * 100) + '%';
        text.textContent = `KEMBALI KE HALAMAN SCAN DALAM ${remaining} DETIK...`;

        if (remaining <= 0) {
            clearInterval(countdownInterval);
            resetToScan();
        }
    }, 1000);
}

// ── RESET ──────────────────────────────────────────────────────────────
function resetToScan() {
    stopPolling();
    stopExpireCountdown();
    if (countdownInterval) clearInterval(countdownInterval);

    currentOrderId = null;
    ticketData     = null;

    input.value = '';
    document.getElementById('scan-error').classList.remove('show');
        document.getElementById('pay-status-text').textContent = 'MENUNGGU PEMBAYARAN...';

        // clear BCA VA visual fields
        try {
            const vaEl = document.getElementById('va-number'); if (vaEl) { vaEl.textContent = '—'; vaEl.dataset.value = ''; }
            const vaAmountEl = document.getElementById('va-amount'); if (vaAmountEl) vaAmountEl.textContent = '—';
            const copyBtn = document.getElementById('va-copy-btn'); if (copyBtn) copyBtn.onclick = null;
        } catch (e) {}

    showScreen('screen-scan');
    setTimeout(() => input.focus(), 100);
}

// ── HELPERS ────────────────────────────────────────────────────────────
function formatDuration(minutes) {
    if (minutes < 60) return `${minutes} MENIT`;
    const h = Math.floor(minutes / 60);
    const m = minutes % 60;
    return m > 0 ? `${h} JAM ${m} MENIT` : `${h} JAM`;
}

// Generate a visual BCA VA string derived from order id (display only)
function generateVaFromOrder(orderId) {
    let digits = (orderId || '').toString().replace(/\D/g, '');
    if (digits.length < 10) {
        digits = digits + String(Date.now()).slice(-10);
    }
    // limit to 15 digits for readability
    digits = digits.slice(0, 15);
    return digits;
}

// Ensure VA section hidden initially
document.addEventListener('DOMContentLoaded', () => {
    const vaSection = document.getElementById('va-section');
    if (vaSection) vaSection.setAttribute('aria-hidden', 'true');
});

// ── INIT ──────────────────────────────────────────────────────────────
input.focus();
</script>
</body>
</html>
<?php /**PATH D:\sistem-parkir-laravel\resources\views/exit/index.blade.php ENDPATH**/ ?>