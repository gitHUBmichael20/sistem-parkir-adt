<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PARKIR SYSTEM</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Share+Tech+Mono&family=Bebas+Neue&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg:      #0d0d0d;
            --surface: #161616;
            --border:  #2a2a2a;
            --accent:  #f5c518;
            --accent2: #ff4b1f;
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
                linear-gradient(rgba(245,197,24,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(245,197,24,0.03) 1px, transparent 1px);
            background-size: 40px 40px;
        }

        /* Hero */
        .hero {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 60px 24px;
            text-align: center;
        }

        .hero-eyebrow {
            font-family: var(--mono);
            font-size: 0.7rem;
            letter-spacing: 6px;
            color: var(--accent);
            margin-bottom: 20px;
            animation: fadeUp 0.6s ease both;
        }

        .hero-title {
            font-family: var(--display);
            font-size: clamp(4rem, 15vw, 9rem);
            letter-spacing: 8px;
            line-height: 0.9;
            margin-bottom: 8px;
            animation: fadeUp 0.6s 0.1s ease both;
        }

        .hero-title span { color: var(--accent); }

        .hero-sub {
            font-family: var(--mono);
            font-size: 0.75rem;
            letter-spacing: 5px;
            color: var(--muted);
            margin-bottom: 72px;
            animation: fadeUp 0.6s 0.2s ease both;
        }

        /* Role buttons */
        .role-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            width: 100%;
            max-width: 600px;
            animation: fadeUp 0.6s 0.3s ease both;
        }

        .role-btn {
            display: block;
            text-decoration: none;
            border: 1px solid var(--border);
            padding: 40px 24px;
            background: var(--surface);
            transition: all 0.2s;
            position: relative;
            overflow: hidden;
        }

        .role-btn::before {
            content: '';
            position: absolute;
            inset: 0;
            opacity: 0;
            transition: opacity 0.2s;
        }

        .role-btn:hover { transform: translateY(-4px); }
        .role-btn:hover::before { opacity: 1; }

        .role-btn.customer::before { background: rgba(245,197,24,0.06); }
        .role-btn.customer:hover   { border-color: var(--accent); box-shadow: 0 12px 40px rgba(245,197,24,0.15); }

        .role-btn.admin::before { background: rgba(255,75,31,0.06); }
        .role-btn.admin:hover   { border-color: var(--accent2); box-shadow: 0 12px 40px rgba(255,75,31,0.15); }

        .role-btn.exit::before { background: rgba(0,230,118,0.06); }
        .role-btn.exit:hover   { border-color: #00e676; box-shadow: 0 12px 40px rgba(0,230,118,0.15); }
        .role-btn.exit .role-label { color: #00e676; }

        .role-icon {
            font-size: 2rem;
            margin-bottom: 16px;
            display: block;
        }

        .role-label {
            font-family: var(--display);
            font-size: 1.8rem;
            letter-spacing: 4px;
            display: block;
            margin-bottom: 8px;
        }

        .role-btn.customer .role-label { color: var(--accent); }
        .role-btn.admin    .role-label { color: var(--accent2); }

        .role-desc {
            font-family: var(--mono);
            font-size: 0.65rem;
            letter-spacing: 2px;
            color: var(--muted);
        }

        /* Footer */
        .footer {
            text-align: center;
            padding: 24px;
            font-family: var(--mono);
            font-size: 0.65rem;
            letter-spacing: 3px;
            color: var(--muted);
            border-top: 1px solid var(--border);
        }

        /* Status bar */
        .status-bar {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 8px 32px;
            display: flex;
            align-items: center;
            gap: 24px;
        }
        .status-dot {
            width: 6px; height: 6px;
            background: var(--accent);
            border-radius: 50%;
            display: inline-block;
            animation: pulse 2s infinite;
        }
        .status-text {
            font-family: var(--mono);
            font-size: 0.65rem;
            letter-spacing: 3px;
            color: var(--muted);
        }
        .status-time {
            font-family: var(--mono);
            font-size: 0.65rem;
            letter-spacing: 2px;
            color: var(--accent);
            margin-left: auto;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.3; }
        }

        @media (max-width: 480px) {
            .role-grid { grid-template-columns: 1fr; }
            .role-btn  { padding: 32px 20px; }
        }
    </style>
</head>
<body>
    <div class="status-bar">
        <span class="status-dot"></span>
        <span class="status-text">SYSTEM ONLINE</span>
        <span class="status-time" id="clock">--:--:--</span>
    </div>

    <div class="hero">
        <p class="hero-eyebrow">● SELAMAT DATANG ●</p>
        <h1 class="hero-title">PARKIR<br><span>SYSTEM</span></h1>
        <p class="hero-sub">PILIH MODE AKSES</p>

        <div class="role-grid">
            <a href="<?php echo e(route('customer.index')); ?>" class="role-btn customer">
                <span class="role-icon">🚗</span>
                <span class="role-label">MASUK</span>
                <span class="role-desc">CETAK TIKET PARKIR</span>
            </a>
            <a href="<?php echo e(route('exit.index')); ?>" class="role-btn exit">
                <span class="role-icon">💳</span>
                <span class="role-label">KELUAR</span>
                <span class="role-desc">SCAN & BAYAR VIA QRIS</span>
            </a>
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="role-btn admin" style="grid-column: span 2;">
                <span class="role-icon">🔧</span>
                <span class="role-label">ADMIN</span>
                <span class="role-desc">KELOLA SISTEM PARKIR</span>
            </a>
        </div>
    </div>

    <div class="footer">
        PARKIR SYSTEM &nbsp;·&nbsp; <?php echo e(now()->format('Y')); ?> &nbsp;·&nbsp; TARIF Rp 2.000/JAM · MAKS Rp 20.000
    </div>

    <script>
        function updateClock() {
            const now = new Date();
            document.getElementById('clock').textContent =
                now.toLocaleTimeString('id-ID', { hour12: false });
        }
        updateClock();
        setInterval(updateClock, 1000);
    </script>
</body>
</html>
<?php /**PATH D:\sistem-parkir-FINAL\sistem-parkir-new-laravel-main\resources\views/home.blade.php ENDPATH**/ ?>