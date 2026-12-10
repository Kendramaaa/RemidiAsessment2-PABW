<?php $__env->startSection('title', '403 - Akses Ditolak'); ?>

<?php $__env->startSection('content'); ?>
<div class="row justify-content-center py-5">
    <div class="col-md-7 col-lg-5 text-center">
        <div class="card border-0 shadow-sm p-4">
            <div class="card-body">
                <div class="text-danger mb-3">
                    <i class="bi bi-shield-exclamation" style="font-size: 4rem;"></i>
                </div>
                <h2 class="display-5 fw-bold text-danger mb-2">403</h2>
                <h3 class="h5 fw-bold mb-2">Akses Ditolak (Forbidden)</h3>
                <p class="text-body-secondary mb-4">
                    <?php echo e($exception->getMessage() ?: 'Maaf, Anda tidak memiliki hak akses untuk membuka halaman khusus Admin ini.'); ?>

                </p>
                <a href="<?php echo e(route('dashboard')); ?>" class="btn btn-success">
                    <i class="bi bi-house-door me-1"></i> Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\SEM3\PABW\REMIDI ASS 2\agrisense\resources\views/errors/403.blade.php ENDPATH**/ ?>