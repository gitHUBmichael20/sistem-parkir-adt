<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'PARKIR SYSTEM'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Share+Tech+Mono&family=Bebas+Neue&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg:        #0d0d0d;
            --surface:   #161616;
            --border:    #2a2a2a;
            --accent:    #f5c518;
            --accent2:   #ff4b1f;
            --text:      #e8e8e8;
            --muted:     #666;
            --success:   #2ecc71;
            --mono:      'Share Tech Mono', monospace;
            --display:   'Bebas Neue', cursive;
            --body-font: 'DM Sans', sans-serif;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: var(--body-font);
            min-height: 100vh;
            /* Subtle grid texture */
            background-image:
                linear-gradient(rgba(245,197,24,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(245,197,24,0.03) 1px, transparent 1px);
            background-size: 40px 40px;
        }

        .topbar {
            border-bottom: 1px solid var(--border);
            padding: 12px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: var(--surface);
        }

        .topbar-logo {
            font-family: var(--display);
            font-size: 1.5rem;
            letter-spacing: 3px;
            color: var(--accent);
        }

        .topbar-logo span {
            color: var(--muted);
            font-family: var(--mono);
            font-size: 0.65rem;
            display: block;
            letter-spacing: 4px;
        }

        .topbar-back {
            font-family: var(--mono);
            font-size: 0.75rem;
            color: var(--muted);
            text-decoration: none;
            letter-spacing: 1px;
            border: 1px solid var(--border);
            padding: 6px 14px;
            transition: all 0.2s;
        }
        .topbar-back:hover { color: var(--accent); border-color: var(--accent); }

        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 60px 24px;
        }

        .section-label {
            font-family: var(--mono);
            font-size: 0.7rem;
            letter-spacing: 4px;
            color: var(--accent);
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .page-title {
            font-family: var(--display);
            font-size: clamp(2.5rem, 8vw, 4rem);
            letter-spacing: 4px;
            line-height: 1;
            margin-bottom: 48px;
        }

        /* Alerts */
        .alert {
            padding: 14px 18px;
            border-left: 3px solid;
            font-family: var(--mono);
            font-size: 0.8rem;
            margin-bottom: 24px;
            background: rgba(255,255,255,0.03);
        }
        .alert-error  { border-color: var(--accent2); color: var(--accent2); }
        .alert-success { border-color: var(--success); color: var(--success); }
        .alert-info   { border-color: var(--accent); color: var(--accent); }

        /* Buttons */
        .btn {
            display: inline-block;
            font-family: var(--display);
            font-size: 1.4rem;
            letter-spacing: 3px;
            padding: 18px 40px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.15s;
            position: relative;
            overflow: hidden;
        }

        .btn-primary {
            background: var(--accent);
            color: #000;
        }
        .btn-primary:hover {
            background: #ffd740;
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(245,197,24,0.25);
        }
        .btn-primary:active { transform: translateY(0); }

        .btn-danger {
            background: var(--accent2);
            color: #fff;
        }
        .btn-danger:hover {
            background: #ff6b3d;
            transform: translateY(-2px);
        }

        .btn-ghost {
            background: transparent;
            color: var(--text);
            border: 1px solid var(--border);
        }
        .btn-ghost:hover { border-color: var(--text); }

        .btn-block { display: block; width: 100%; text-align: center; }

        /* Form elements */
        .form-group { margin-bottom: 20px; }
        .form-label {
            display: block;
            font-family: var(--mono);
            font-size: 0.7rem;
            letter-spacing: 3px;
            color: var(--muted);
            margin-bottom: 8px;
        }
        .form-control {
            width: 100%;
            background: var(--surface);
            border: 1px solid var(--border);
            color: var(--text);
            font-family: var(--mono);
            font-size: 1.1rem;
            padding: 16px 18px;
            letter-spacing: 2px;
            outline: none;
            transition: border-color 0.2s;
        }
        .form-control:focus { border-color: var(--accent); }
        .form-control::placeholder { color: var(--muted); }
        .form-control.is-invalid { border-color: var(--accent2); }
        .invalid-feedback {
            font-family: var(--mono);
            font-size: 0.72rem;
            color: var(--accent2);
            margin-top: 6px;
        }

        /* Card */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            padding: 32px;
        }
        .card-row {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            padding: 12px 0;
            border-bottom: 1px solid var(--border);
        }
        .card-row:last-child { border-bottom: none; }
        .card-row-label {
            font-family: var(--mono);
            font-size: 0.72rem;
            letter-spacing: 2px;
            color: var(--muted);
        }
        .card-row-value {
            font-family: var(--mono);
            font-size: 0.95rem;
            color: var(--text);
        }
        .card-row-value.big {
            font-family: var(--display);
            font-size: 2rem;
            color: var(--accent);
            letter-spacing: 2px;
        }
        .card-row-value.paid-badge {
            color: var(--success);
            font-size: 0.8rem;
            letter-spacing: 3px;
        }

        .section-heading {
            font-family: var(--mono);
            font-size: 0.72rem;
            letter-spacing: 4px;
            color: #666;
            margin: 32px 0 16px;
        }

        @media (max-width: 480px) {
            .container { padding: 40px 16px; }
            .topbar { padding: 12px 16px; }
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    <div class="topbar">
        <div class="topbar-logo">
            PARKIR
            <span>MANAGEMENT SYSTEM</span>
        </div>
        <?php if (! empty(trim($__env->yieldContent('back')))): ?>
            <a href="<?php echo e(url()->previous() == url()->current() ? '/' : url()->previous()); ?>" class="topbar-back">← BACK</a>
        <?php endif; ?>
    </div>

    <div class="container">
        <?php if(session('success')): ?>
            <div class="alert alert-success">✓ <?php echo e(session('success')); ?></div>
        <?php endif; ?>
        <?php if(session('info')): ?>
            <div class="alert alert-info">ℹ <?php echo e(session('info')); ?></div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </div>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH D:\sistem-parkir-FINAL\sistem-parkir-new-laravel-main\resources\views/layouts/app.blade.php ENDPATH**/ ?>