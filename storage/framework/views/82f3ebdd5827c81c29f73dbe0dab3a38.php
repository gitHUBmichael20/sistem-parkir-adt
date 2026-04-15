<?php $__env->startSection('title', 'ADMIN DASHBOARD — PARKIR SYSTEM'); ?>

<?php $__env->startSection('content'); ?>
    <p class="section-label">● MODE ADMIN</p>
    <h1 class="page-title">DASHBOARD</h1>

    <?php if(session('success')): ?>
        <div class="alert alert-success">✓ <?php echo e(session('success')); ?></div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="alert alert-error">⚠ <?php echo e(session('error')); ?></div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin: 28px 0;">
        <div class="card">
            <div class="card-row">
                <span class="card-row-label">TIKET AKTIF</span>
                <span class="card-row-value big" style="color: #f5c518;"><?php echo e($activeCount); ?></span>
            </div>
        </div>
        <div class="card">
            <div class="card-row">
                <span class="card-row-label">PENDAPATAN HARI INI</span>
                <span class="card-row-value big" style="color: #00e676; font-size: 1.3rem;">
                    Rp <?php echo e(number_format($todayRevenue, 0, ',', '.')); ?>

                </span>
            </div>
        </div>
        <div class="card">
            <div class="card-row">
                <span class="card-row-label">LUNAS HARI INI</span>
                <span class="card-row-value big" style="color: #00e676;"><?php echo e($todayPaidCount); ?></span>
            </div>
        </div>
        <div class="card">
            <div class="card-row">
                <span class="card-row-label">TOTAL TIKET</span>
                <span class="card-row-value big"><?php echo e($totalTickets); ?></span>
            </div>
        </div>
    </div>

    <h2 class="section-heading">● TIKET TERBARU</h2>
    <div class="card">
        <?php $__empty_1 = true; $__currentLoopData = $recentTickets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="card-row" style="padding: 14px 0; border-bottom: 1px solid #1e1e1e;">
                <div>
                    <span style="font-family: 'Share Tech Mono', monospace; font-size: 0.88rem;"><?php echo e($t->code); ?></span>
                    <br>
                    <span style="font-family: 'Share Tech Mono', monospace; font-size: 0.62rem; color: #555; letter-spacing: 2px;">
                        <?php echo e($t->entry_time->format('d/m/Y H:i')); ?>

                        <?php if($t->payment_method): ?> · <?php echo e(strtoupper($t->payment_method)); ?> <?php endif; ?>
                    </span>
                </div>
                <div style="text-align: right;">
                    <span style="color: <?php echo e($t->status === 'paid' ? '#00e676' : '#f5c518'); ?>; font-family: 'Share Tech Mono', monospace; font-size: 0.72rem; letter-spacing: 2px; display: block;">
                        <?php echo e($t->status === 'paid' ? '● LUNAS' : '● AKTIF'); ?>

                    </span>
                    <?php if($t->total_price): ?>
                        <span style="font-family: 'Share Tech Mono', monospace; font-size: 0.72rem; color: #888;">
                            Rp <?php echo e(number_format($t->total_price, 0, ',', '.')); ?>

                        </span>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="card-row" style="color: #444; font-family: 'Share Tech Mono', monospace; font-size: 0.75rem; letter-spacing: 2px;">
                BELUM ADA TIKET
            </div>
        <?php endif; ?>
    </div>

    <div style="margin-top: 32px; display: flex; flex-direction: column; gap: 12px;">
        <a href="<?php echo e(route('admin.lookup.get')); ?>" class="btn btn-primary btn-block">🔍 CEK / CHECKOUT TIKET (CASH)</a>
        <a href="<?php echo e(route('admin.tickets')); ?>" class="btn btn-ghost btn-block">📋 LIHAT SEMUA TIKET →</a>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\sistem-parkir-FINAL\sistem-parkir-new-laravel-main\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>