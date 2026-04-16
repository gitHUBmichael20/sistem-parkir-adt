<?php $__env->startSection('title', 'CUSTOMER — PARKIR SYSTEM'); ?>
<?php $__env->startSection('back', true); ?>

<?php $__env->startSection('content'); ?>
    <p class="section-label">● MODE CUSTOMER</p>
    <h1 class="page-title">TIKET<br>BARU</h1>

    
    <button type="button" class="btn btn-primary btn-block" id="cetakBtn" onclick="cetakTiket()">
        🖨 CETAK KARCIS
    </button>

    
    <iframe id="printFrame" style="display:none; width:0; height:0; border:none;"></iframe>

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
    const CSRF   = '<?php echo e(csrf_token()); ?>';
    const CREATE = '<?php echo e(route('customer.create')); ?>';
    const TICKET = '<?php echo e(url('customer/ticket')); ?>';

    function cetakTiket() {
        const btn = document.getElementById('cetakBtn');
        btn.textContent = '⏳ MEMPROSES...';
        btn.disabled = true;

        fetch(CREATE, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': CSRF,
                'Accept': 'application/json',
            },
        })
        .then(function(res) {
            if (!res.ok) throw new Error('HTTP ' + res.status);
            return res.json();
        })
        .then(function(data) {
            // Muat halaman tiket ke dalam iframe
            const iframe = document.getElementById('printFrame');
            iframe.src = TICKET + '/' + data.code + '?print_only=1';

            iframe.onload = function() {
                try {
                    iframe.contentWindow.focus();
                    iframe.contentWindow.print();
                } catch(e) {
                    // Fallback: buka tab baru jika iframe diblokir browser
                    window.open(TICKET + '/' + data.code, '_blank');
                }

                // Setelah print dialog muncul, reset tombol agar siap lagi
                setTimeout(function() {
                    btn.textContent = '🖨 CETAK KARCIS';
                    btn.disabled = false;
                }, 1200);
            };
        })
        .catch(function(err) {
            alert('Gagal membuat tiket: ' + err.message);
            btn.textContent = '🖨 CETAK KARCIS';
            btn.disabled = false;
        });
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\sistem-parkir-laravel\resources\views/customer/index.blade.php ENDPATH**/ ?>