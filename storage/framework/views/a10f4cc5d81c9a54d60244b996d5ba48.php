<?php $__env->startSection('title', 'DETAIL TIKET — ' . $ticket->code); ?>
<?php $__env->startSection('back', true); ?>

<?php $__env->startSection('content'); ?>
    <p class="section-label">● DETAIL TIKET</p>
    <h1 class="page-title"><?php echo e($ticket->code); ?></h1>

    <?php if(session('success')): ?>
        <div class="alert alert-success">✓ <?php echo e(session('success')); ?></div>
    <?php endif; ?>

    
    <div style="margin-bottom: 28px;">
        <?php if($ticket->status === 'paid'): ?>
            <span style="display:inline-block; background: rgba(0,230,118,0.12); border: 1px solid #00e676; color: #00e676; font-family: 'Share Tech Mono', monospace; font-size: 0.75rem; letter-spacing: 4px; padding: 8px 20px;">
                ● LUNAS
            </span>
        <?php else: ?>
            <span style="display:inline-block; background: rgba(245,197,24,0.1); border: 1px solid #f5c518; color: #f5c518; font-family: 'Share Tech Mono', monospace; font-size: 0.75rem; letter-spacing: 4px; padding: 8px 20px;">
                ● AKTIF
            </span>
        <?php endif; ?>
    </div>

    
    <div class="card" style="margin-bottom: 20px;">
        <div class="card-row">
            <span class="card-row-label">KODE TIKET</span>
            <span class="card-row-value"><?php echo e($ticket->code); ?></span>
        </div>
        <div class="card-row">
            <span class="card-row-label">WAKTU MASUK</span>
            <span class="card-row-value"><?php echo e($ticket->entry_time->format('d/m/Y H:i:s')); ?></span>
        </div>
        <?php if($ticket->exit_time): ?>
            <div class="card-row">
                <span class="card-row-label">WAKTU KELUAR</span>
                <span class="card-row-value"><?php echo e($ticket->exit_time->format('d/m/Y H:i:s')); ?></span>
            </div>
        <?php endif; ?>
        <div class="card-row">
            <span class="card-row-label">DURASI</span>
            <span class="card-row-value">
                <?php
                    $mins = $ticket->duration_minutes ?? (int)$ticket->entry_time->diffInMinutes(now());
                    $h = floor($mins / 60); $m = $mins % 60;
                ?>
                <?php echo e($h > 0 ? $h . ' JAM ' : ''); ?><?php echo e($m); ?> MENIT
            </span>
        </div>
        <div class="card-row">
            <span class="card-row-label">TOTAL BAYAR</span>
            <span class="card-row-value big">
                Rp <?php echo e(number_format($ticket->total_price ?? $ticket->current_price, 0, ',', '.')); ?>

            </span>
        </div>
        <?php if($ticket->payment_method): ?>
            <div class="card-row">
                <span class="card-row-label">METODE BAYAR</span>
                <span class="card-row-value" style="color: #00e676;">
                    <?php echo e(strtoupper($ticket->payment_method)); ?>

                </span>
            </div>
        <?php endif; ?>
    </div>

    
    <?php if($ticket->midtrans_order_id): ?>
        <p class="section-heading">● INFO TRANSAKSI MIDTRANS</p>
        <div class="card" style="margin-bottom: 20px;">
            <div class="card-row">
                <span class="card-row-label">ORDER ID</span>
                <span class="card-row-value" style="font-size:0.8rem;"><?php echo e($ticket->midtrans_order_id); ?></span>
            </div>
            <?php if($ticket->midtrans_transaction_id): ?>
                <div class="card-row">
                    <span class="card-row-label">TRANSACTION ID</span>
                    <span class="card-row-value" style="font-size:0.8rem;"><?php echo e($ticket->midtrans_transaction_id); ?></span>
                </div>
            <?php endif; ?>
            <?php if($ticket->payment_status): ?>
                <div class="card-row">
                    <span class="card-row-label">PAYMENT STATUS</span>
                    <span class="card-row-value" style="color: <?php echo e($ticket->payment_status === 'settlement' ? '#00e676' : '#f5c518'); ?>; font-size:0.78rem; letter-spacing:3px;">
                        <?php echo e(strtoupper($ticket->payment_status)); ?>

                    </span>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    
    <?php if($ticket->status === 'active'): ?>
        <form action="<?php echo e(route('admin.checkout')); ?>" method="POST" style="margin-bottom: 12px;">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="code" value="<?php echo e($ticket->code); ?>">
            <button type="submit" class="btn btn-danger btn-block"
                onclick="return confirm('Checkout manual (cash) untuk tiket <?php echo e($ticket->code); ?>?')">
                💵 CHECKOUT MANUAL (CASH)
            </button>
        </form>
    <?php endif; ?>

    <?php if($ticket->status === 'active'): ?>
        <form action="<?php echo e(route('admin.tickets.destroy', $ticket->code)); ?>" method="POST" style="margin-bottom: 12px;">
            <?php echo csrf_field(); ?>
            <?php echo method_field('DELETE'); ?>
            <button type="submit" class="btn btn-ghost btn-block"
                style="border-color: #7f1d1d; color: #c0392b;"
                onclick="return confirm('Hapus tiket ini?\nTidak bisa dibatalkan!')">
                🗑 HAPUS TIKET INI
            </button>
        </form>
    <?php endif; ?>

    <a href="<?php echo e(route('admin.tickets')); ?>" class="btn btn-ghost btn-block" style="margin-top: 8px;">
        ← KEMBALI KE DAFTAR TIKET
    </a>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\sistem-parkir-FINAL\sistem-parkir-new-laravel-main\resources\views/admin/show.blade.php ENDPATH**/ ?>