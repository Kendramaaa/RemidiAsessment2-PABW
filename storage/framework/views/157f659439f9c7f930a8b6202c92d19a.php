<?php $__env->startSection('title', 'Daftar Sensor'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <div>
        <h2 class="h4 fw-bold mb-1">Daftar Sensor Pertanian</h2>
        <p class="text-body-secondary small mb-0">Data sensor terpasang di lahan pertanian Kabupaten Bandung.</p>
    </div>

    <?php if(auth()->user()->role === 'admin'): ?>
        <a href="<?php echo e(route('sensor.create')); ?>" class="btn btn-success">
            <i class="bi bi-plus-circle me-1"></i> Tambah Sensor
        </a>
    <?php endif; ?>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form action="<?php echo e(route('sensor.index')); ?>" method="GET" class="row g-2 align-items-center">
            <div class="col-md-8 col-lg-6">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" value="<?php echo e($search); ?>" class="form-control"
                           placeholder="Cari nama sensor, jenis sensor, atau lokasi lahan...">
                </div>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-success">Cari</button>
                <?php if($search): ?>
                    <a href="<?php echo e(route('sensor.index')); ?>" class="btn btn-outline-secondary">Reset</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nama Sensor</th>
                        <th>Jenis Sensor</th>
                        <th>Lokasi Lahan</th>
                        <th>Ambang Batas</th>
                        <th>Deskripsi</th>
                        <?php if(auth()->user()->role === 'admin'): ?>
                            <th class="text-end">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $sensors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $sensor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($sensors->firstItem() + $index); ?></td>
                            <td class="fw-semibold"><?php echo e($sensor->nama_sensor); ?></td>
                            <td><span class="badge text-bg-info"><?php echo e($sensor->jenis_sensor); ?></span></td>
                            <td><?php echo e($sensor->lokasi_lahan); ?></td>
                            <td><?php echo e($sensor->ambang_batas ?? '-'); ?></td>
                            <td class="small text-body-secondary"><?php echo e($sensor->deskripsi ?: '-'); ?></td>
                            <?php if(auth()->user()->role === 'admin'): ?>
                                <td class="text-end text-nowrap">
                                    <a href="<?php echo e(route('sensor.edit', $sensor->id)); ?>" class="btn btn-sm btn-outline-warning">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-delete-sensor"
                                            data-bs-toggle="modal" data-bs-target="#deleteSensorModal"
                                            data-action="<?php echo e(route('sensor.destroy', $sensor->id)); ?>"
                                            data-name="<?php echo e($sensor->nama_sensor); ?>">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="<?php echo e(auth()->user()->role === 'admin' ? 7 : 6); ?>" class="text-center py-4 text-body-secondary">
                                Data sensor tidak ditemukan.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php if($sensors->hasPages()): ?>
        <div class="card-footer bg-body">
            <?php echo e($sensors->links()); ?>

        </div>
    <?php endif; ?>
</div>

<?php if(auth()->user()->role === 'admin'): ?>
    <!-- Modal Konfirmasi Hapus Sensor -->
    <div class="modal fade" id="deleteSensorModal" tabindex="-1" aria-labelledby="deleteSensorModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="deleteSensorModalLabel">Konfirmasi Hapus Sensor</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    Apakah Anda yakin ingin menghapus sensor <strong id="deleteSensorName"></strong>?
                    Semua laporan terkait sensor ini juga akan ikut terhapus.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <form id="deleteSensorForm" method="POST" action="">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<?php if(auth()->user()->role === 'admin'): ?>
<script>
    $(function () {
        $('.btn-delete-sensor').on('click', function () {
            const action = $(this).data('action');
            const name = $(this).data('name');
            $('#deleteSensorForm').attr('action', action);
            $('#deleteSensorName').text(name);
        });
    });
</script>
<?php endif; ?>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\SEM3\PABW\REMIDI ASS 2\agrisense\Modules/Sensor\resources/views/index.blade.php ENDPATH**/ ?>