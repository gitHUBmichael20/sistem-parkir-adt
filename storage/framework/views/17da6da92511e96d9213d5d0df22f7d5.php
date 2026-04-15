<?php $__env->startSection('title', 'CUSTOMER — PARKIR SYSTEM'); ?>
<?php $__env->startSection('back', true); ?>

<?php $__env->startSection('content'); ?>
    <p class="section-label">● MODE CUSTOMER</p>
    <h1 class="page-title">TIKET<br>BARU</h1>

    <form action="<?php echo e(route('customer.create')); ?>" method="POST" id="ticketForm">
        <?php echo csrf_field(); ?>
        <button type="submit" class="btn btn-primary btn-block" id="submitBtn">
            🎫 GENERATE & CETAK TIKET
        </button>
    </form>

    <div style="margin-top: 48px; border-top: 1px solid #2a2a2a; padding-top: 24px;">
        <p style="font-family: 'Share Tech Mono', monospace; font-size: 0.68rem; letter-spacing: 2px; color: #555; line-height: 1.9;">
            INFO TARIF:<br>
            JAM PERTAMA &nbsp;&nbsp;&nbsp; Rp 2.000<br>
            JAM BERIKUTNYA &nbsp; Rp 2.000 / JAM<br>
            MAKSIMUM &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Rp 20.000 / HARI
        </p>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    document.getElementById('ticketForm').addEventListener('submit', function() {
        const btn = document.getElementById('submitBtn');
        btn.textContent = '⏳ MEMPROSES...';
        btn.disabled = true;
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\sistem-parkir-FINAL\sistem-parkir-new-laravel-main\resources\views/customer/index.blade.php ENDPATH**/ ?>