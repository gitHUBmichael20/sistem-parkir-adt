<?php $__env->startSection('title', 'DAFTAR TIKET — PARKIR SYSTEM'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    /* ===== SEARCH BAR ===== */
    .search-wrap {
        margin-bottom: 28px;
    }
    .search-wrap form {
        display: flex;
        gap: 0;
    }
    .search-input {
        flex: 1;
        background: #161616;
        border: 1px solid #2a2a2a;
        border-right: none;
        color: #e8e8e8;
        font-family: 'Share Tech Mono', monospace;
        font-size: 1.05rem;
        padding: 16px 20px;
        letter-spacing: 2px;
        outline: none;
        transition: border-color 0.2s;
    }
    .search-input:focus { border-color: #f5c518; }
    .search-input::placeholder { color: #444; letter-spacing: 1px; }
    .search-btn {
        background: #f5c518;
        color: #000;
        border: none;
        font-family: 'Bebas Neue', cursive;
        font-size: 1.2rem;
        letter-spacing: 3px;
        padding: 16px 28px;
        cursor: pointer;
        transition: background 0.15s;
        white-space: nowrap;
    }
    .search-btn:hover { background: #ffd740; }

    /* ===== TABLE ===== */
    .ticket-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.85rem;
        font-family: 'Share Tech Mono', monospace;
    }
    .ticket-table thead tr {
        background: #1c1c1c;
        border-bottom: 1px solid #333;
    }
    .ticket-table th {
        padding: 12px 14px;
        text-align: left;
        font-size: 0.65rem;
        letter-spacing: 3px;
        color: #666;
        white-space: nowrap;
    }
    .ticket-table th.right { text-align: right; }
    .ticket-table th.center { text-align: center; }
    .ticket-table tbody tr {
        border-bottom: 1px solid #1e1e1e;
        transition: background 0.1s;
    }
    .ticket-table tbody tr:hover { background: #191919; }
    .ticket-table td {
        padding: 12px 14px;
        vertical-align: middle;
    }
    .ticket-table td.right { text-align: right; }
    .ticket-table td.center { text-align: center; }

    .badge-active  { color: #f5c518; font-size: 0.72rem; letter-spacing: 2px; }
    .badge-paid    { color: #4ade80; font-size: 0.72rem; letter-spacing: 2px; }

    .action-btn {
        display: inline-block;
        font-family: 'Share Tech Mono', monospace;
        font-size: 0.7rem;
        letter-spacing: 1px;
        padding: 5px 10px;
        border: 1px solid #333;
        background: transparent;
        color: #aaa;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.15s;
        white-space: nowrap;
    }
    .action-btn:hover { border-color: #f5c518; color: #f5c518; }
    .action-btn.checkout { border-color: #ff4b1f; color: #ff4b1f; }
    .action-btn.checkout:hover { background: #ff4b1f; color: #fff; }
    .action-btn.delete { border-color: #6b1010; color: #c0392b; }
    .action-btn.delete:hover { background: #7f1d1d; color: #fff; }

    /* ===== PAGINATION ===== */
    .pagination-wrap {
        margin-top: 32px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }
    .pagination-info {
        font-family: 'Share Tech Mono', monospace;
        font-size: 0.68rem;
        letter-spacing: 2px;
        color: #555;
    }
    .pagination-links {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }
    .page-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 36px;
        height: 36px;
        padding: 0 10px;
        font-family: 'Share Tech Mono', monospace;
        font-size: 0.75rem;
        letter-spacing: 1px;
        color: #666;
        border: 1px solid #2a2a2a;
        background: transparent;
        text-decoration: none;
        transition: all 0.15s;
        cursor: pointer;
    }
    .page-link:hover:not(.disabled):not(.active) {
        border-color: #f5c518;
        color: #f5c518;
    }
    .page-link.active {
        background: #f5c518;
        border-color: #f5c518;
        color: #000;
        font-weight: 700;
    }
    .page-link.disabled {
        opacity: 0.3;
        cursor: default;
        pointer-events: none;
    }
    .page-link svg {
        width: 14px;
        height: 14px;
        fill: none;
        stroke: currentColor;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        font-family: 'Share Tech Mono', monospace;
        font-size: 0.75rem;
        letter-spacing: 3px;
        color: #444;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
    <p class="section-label">● MODE ADMIN</p>
    <h1 class="page-title">DAFTAR<br>TIKET</h1>

    
    <div class="search-wrap">
        <form method="GET" action="<?php echo e(route('admin.tickets')); ?>">
            <input
                type="text"
                name="search"
                class="search-input"
                placeholder="CARI KODE TIKET..."
                value="<?php echo e(request('search')); ?>"
                autocomplete="off"
                autocapitalize="characters"
                autofocus
            >
            <button type="submit" class="search-btn">CARI</button>
        </form>
    </div>

    <?php if($tickets->isEmpty()): ?>
        <div class="empty-state">
            ○ TIDAK ADA TIKET DITEMUKAN
        </div>
    <?php else: ?>
        <table class="ticket-table">
            <thead>
                <tr>
                    <th>KODE</th>
                    <th>MASUK</th>
                    <th>KELUAR</th>
                    <th class="right">TAGIHAN</th>
                    <th class="center">METODE</th>
                    <th class="center">STATUS</th>
                    <th class="center">AKSI</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $tickets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ticket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($ticket->code); ?></td>
                    <td><?php echo e($ticket->entry_time->format('d/m H:i')); ?></td>
                    <td><?php echo e($ticket->exit_time ? $ticket->exit_time->format('d/m H:i') : '—'); ?></td>
                    <td class="right">Rp <?php echo e(number_format($ticket->total_price ?? $ticket->current_price)); ?></td>
                    <td class="center" style="font-size:0.68rem; color: #888; letter-spacing:1px;">
                        <?php echo e($ticket->payment_method ? strtoupper($ticket->payment_method) : '—'); ?>

                    </td>
                    <td class="center">
                        <?php if($ticket->status === 'paid'): ?>
                            <span class="badge-paid">● LUNAS</span>
                        <?php else: ?>
                            <span class="badge-active">● AKTIF</span>
                        <?php endif; ?>
                    </td>
                    <td class="center" style="white-space: nowrap;">
                        <a href="<?php echo e(route('admin.tickets.show', $ticket->code)); ?>" class="action-btn">DETAIL</a>

                        <?php if($ticket->status === 'active'): ?>
                            <form action="<?php echo e(route('admin.checkout')); ?>" method="POST" style="display:inline;" onsubmit="return confirm('Checkout tiket <?php echo e($ticket->code); ?>?')">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="code" value="<?php echo e($ticket->code); ?>">
                                <button type="submit" class="action-btn checkout">CHECKOUT</button>
                            </form>
                        <?php endif; ?>

                        <form action="<?php echo e(route('admin.tickets.destroy', $ticket->code)); ?>" method="POST" style="display:inline;" onsubmit="return confirm('Hapus tiket ini?\nTidak bisa dibatalkan!')">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="action-btn delete">HAPUS</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>

        
        <?php if($tickets->hasPages()): ?>
        <div class="pagination-wrap">
            <div class="pagination-info">
                HALAMAN <?php echo e($tickets->currentPage()); ?> / <?php echo e($tickets->lastPage()); ?>

                &nbsp;·&nbsp;
                <?php echo e($tickets->total()); ?> TIKET
            </div>
            <div class="pagination-links">
                
                <?php if($tickets->onFirstPage()): ?>
                    <span class="page-link disabled">
                        <svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"></polyline></svg>
                    </span>
                <?php else: ?>
                    <a href="<?php echo e($tickets->previousPageUrl()); ?>&search=<?php echo e(request('search')); ?>" class="page-link">
                        <svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"></polyline></svg>
                    </a>
                <?php endif; ?>

                
                <?php
                    $start = max(1, $tickets->currentPage() - 2);
                    $end   = min($tickets->lastPage(), $tickets->currentPage() + 2);
                ?>

                <?php if($start > 1): ?>
                    <a href="<?php echo e($tickets->url(1)); ?>&search=<?php echo e(request('search')); ?>" class="page-link">1</a>
                    <?php if($start > 2): ?><span class="page-link disabled">…</span><?php endif; ?>
                <?php endif; ?>

                <?php for($i = $start; $i <= $end; $i++): ?>
                    <?php if($i == $tickets->currentPage()): ?>
                        <span class="page-link active"><?php echo e($i); ?></span>
                    <?php else: ?>
                        <a href="<?php echo e($tickets->url($i)); ?>&search=<?php echo e(request('search')); ?>" class="page-link"><?php echo e($i); ?></a>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if($end < $tickets->lastPage()): ?>
                    <?php if($end < $tickets->lastPage() - 1): ?><span class="page-link disabled">…</span><?php endif; ?>
                    <a href="<?php echo e($tickets->url($tickets->lastPage())); ?>&search=<?php echo e(request('search')); ?>" class="page-link"><?php echo e($tickets->lastPage()); ?></a>
                <?php endif; ?>

                
                <?php if($tickets->hasMorePages()): ?>
                    <a href="<?php echo e($tickets->nextPageUrl()); ?>&search=<?php echo e(request('search')); ?>" class="page-link">
                        <svg viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"></polyline></svg>
                    </a>
                <?php else: ?>
                    <span class="page-link disabled">
                        <svg viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"></polyline></svg>
                    </span>
                <?php endif; ?>
            </div>
        </div>
        <?php else: ?>
        <div class="pagination-wrap">
            <div class="pagination-info"><?php echo e($tickets->total()); ?> TIKET</div>
        </div>
        <?php endif; ?>
    <?php endif; ?>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    // Auto-uppercase search input
    const searchInput = document.querySelector('.search-input');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const pos = this.selectionStart;
            this.value = this.value.toUpperCase();
            this.setSelectionRange(pos, pos);
        });
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\sistem-parkir-FINAL\sistem-parkir-new-laravel-main\resources\views/admin/tickets.blade.php ENDPATH**/ ?>