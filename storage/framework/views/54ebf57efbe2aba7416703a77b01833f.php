<?php $__env->startSection('title', 'Laporan Kondisi Sensor'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <div>
        <h2 class="h4 fw-bold mb-1">Laporan Kondisi Sensor</h2>
        <p class="text-body-secondary small mb-0">
            <?php echo e(auth()->user()->role === 'admin'
                ? 'Daftar seluruh laporan kondisi sensor dari petani.'
                : 'Kirim dan kelola laporan kondisi sensor beserta bukti foto/dokumen tanpa refresh halaman (AJAX).'); ?>

        </p>
    </div>

    <?php if(auth()->user()->role === 'petani'): ?>
        <button type="button" class="btn btn-success" id="btnTambahLaporan">
            <i class="bi bi-plus-circle me-1"></i> Buat Laporan
        </button>
    <?php endif; ?>
</div>

<div id="ajaxAlertContainer"></div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <?php if(auth()->user()->role === 'admin'): ?>
                            <th>Petani</th>
                        <?php endif; ?>
                        <th>Sensor</th>
                        <th>Lokasi</th>
                        <th>Deskripsi Kondisi</th>
                        <th>Bukti</th>
                        <th>Tanggal</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody id="laporanTableBody">
                    <tr>
                        <td colspan="<?php echo e(auth()->user()->role === 'admin' ? 8 : 7); ?>" class="text-center py-4 text-body-secondary">
                            Memuat data laporan...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah/Edit Laporan -->
<div class="modal fade" id="laporanModal" tabindex="-1" aria-labelledby="laporanModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="laporanForm" class="ajax-form" enctype="multipart/form-data" novalidate>
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="laporanModalLabel">Buat Laporan Kondisi Sensor</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="laporan_id" value="">

                    <div class="mb-3">
                        <label for="sensor_id" class="form-label fw-semibold">Pilih Sensor <span class="text-danger">*</span></label>
                        <select id="sensor_id" name="sensor_id" class="form-select">
                            <option value="">-- Pilih Sensor --</option>
                            <?php $__currentLoopData = $sensors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sensor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($sensor->id); ?>"><?php echo e($sensor->nama_sensor); ?> (<?php echo e($sensor->lokasi_lahan); ?>)</option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <div class="invalid-feedback" id="error_sensor_id"></div>
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi_laporan" class="form-label fw-semibold">Deskripsi Kondisi <span class="text-danger">*</span></label>
                        <textarea id="deskripsi_laporan" name="deskripsi_laporan" rows="3" class="form-control"
                                  placeholder="Jelaskan kondisi sensor (misal: pembacaan tidak normal atau sensor rusak)..."></textarea>
                        <div class="invalid-feedback" id="error_deskripsi_laporan"></div>
                    </div>

                    <div class="mb-2">
                        <label for="file_bukti" class="form-label fw-semibold">Upload File Bukti (JPG, PNG, PDF • Maks. 2 MB)</label>
                        <input type="file" id="file_bukti" name="file_bukti" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
                        <div class="invalid-feedback" id="error_file_bukti"></div>
                        <small id="currentFileInfo" class="text-body-secondary d-none mt-1"></small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success" id="btnSubmitLaporan">
                        <i class="bi bi-send me-1"></i> Simpan Laporan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
$(function () {
    const isAdmin = <?php echo json_encode(auth()->user()->role === 'admin', 15, 512) ?>;
    const csrfToken = $('meta[name="csrf-token"]').attr('content');
    const laporanModalEl = document.getElementById('laporanModal');
    const laporanModal = new bootstrap.Modal(laporanModalEl);

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': csrfToken
        }
    });

    function showAjaxAlert(type, message) {
        const icon = type === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill';
        const html = `
            <div class="alert alert-${type} alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi ${icon} me-2"></i>${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        `;
        $('#ajaxAlertContainer').html(html);
    }

    function clearFormErrors() {
        $('#laporanForm .form-control, #laporanForm .form-select').removeClass('is-invalid');
        $('#laporanForm .invalid-feedback').text('');
    }

    function loadLaporans() {
        $.ajax({
            url: '<?php echo e(route("laporan.data")); ?>',
            type: 'GET',
            dataType: 'json',
            beforeSend: function () {
                window.showLoading();
            },
            success: function (res) {
                const tbody = $('#laporanTableBody');
                tbody.empty();

                if (!res.data || res.data.length === 0) {
                    tbody.append(`
                        <tr>
                            <td colspan="${isAdmin ? 8 : 7}" class="text-center py-4 text-body-secondary">
                                Belum ada data laporan.
                            </td>
                        </tr>
                    `);
                    return;
                }

                res.data.forEach(function (item, idx) {
                    const buktiHtml = item.file_url
                        ? `<a href="${item.file_url}" target="_blank" class="btn btn-sm btn-outline-success">
                               <i class="bi bi-paperclip me-1"></i>Lihat Bukti
                           </a>`
                        : `<span class="text-body-secondary small">Tidak ada</span>`;

                    const editBtn = !isAdmin
                        ? `<button type="button" class="btn btn-sm btn-outline-warning btn-edit-laporan me-1" data-id="${item.id}">
                               <i class="bi bi-pencil-square"></i> Edit
                           </button>`
                        : '';

                    const deleteBtn = `<button type="button" class="btn btn-sm btn-outline-danger btn-delete-laporan" data-id="${item.id}">
                                           <i class="bi bi-trash"></i> Hapus
                                       </button>`;

                    const adminCol = isAdmin ? `<td class="fw-semibold">${item.user_name}</td>` : '';

                    tbody.append(`
                        <tr>
                            <td>${idx + 1}</td>
                            ${adminCol}
                            <td class="fw-semibold">${item.nama_sensor}</td>
                            <td>${item.lokasi_lahan}</td>
                            <td>${$('<div>').text(item.deskripsi_laporan).html()}</td>
                            <td>${buktiHtml}</td>
                            <td class="small text-body-secondary">${item.created_at}</td>
                            <td class="text-end text-nowrap">${editBtn}${deleteBtn}</td>
                        </tr>
                    `);
                });
            },
            error: function () {
                showAjaxAlert('danger', 'Gagal memuat data laporan.');
            },
            complete: function () {
                window.hideLoading();
            }
        });
    }

    loadLaporans();

    $('#btnTambahLaporan').on('click', function () {
        clearFormErrors();
        $('#laporanForm')[0].reset();
        $('#laporan_id').val('');
        $('#laporanModalLabel').text('Buat Laporan Kondisi Sensor');
        $('#currentFileInfo').addClass('d-none').text('');
        laporanModal.show();
    });

    $(document).on('click', '.btn-edit-laporan', function () {
        const id = $(this).data('id');
        clearFormErrors();

        $.ajax({
            url: `/laporan/${id}`,
            type: 'GET',
            beforeSend: function () {
                window.showLoading();
            },
            success: function (res) {
                const d = res.data;
                $('#laporan_id').val(d.id);
                $('#sensor_id').val(d.sensor_id);
                $('#deskripsi_laporan').val(d.deskripsi_laporan);
                $('#file_bukti').val('');
                if (d.nama_file) {
                    $('#currentFileInfo').removeClass('d-none').text('File saat ini: ' + d.nama_file);
                } else {
                    $('#currentFileInfo').addClass('d-none').text('');
                }
                $('#laporanModalLabel').text('Edit Laporan Kondisi Sensor');
                laporanModal.show();
            },
            error: function (xhr) {
                const msg = xhr.responseJSON?.message || 'Gagal mengambil data laporan.';
                showAjaxAlert('danger', msg);
            },
            complete: function () {
                window.hideLoading();
            }
        });
    });

    $('#laporanForm').on('submit', function (e) {
        e.preventDefault();
        clearFormErrors();

        const id = $('#laporan_id').val();
        const formData = new FormData(this);
        let url = '<?php echo e(route("laporan.store")); ?>';

        if (id) {
            url = `/laporan/${id}`;
            formData.append('_method', 'PUT');
        }

        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            beforeSend: function () {
                window.showLoading();
                $('#btnSubmitLaporan').prop('disabled', true);
            },
            success: function (res) {
                laporanModal.hide();
                showAjaxAlert('success', res.message || 'Berhasil menyimpan laporan.');
                loadLaporans();
            },
            error: function (xhr) {
                if (xhr.status === 422 && xhr.responseJSON?.errors) {
                    const errors = xhr.responseJSON.errors;
                    Object.keys(errors).forEach(function (field) {
                        $(`#${field}`).addClass('is-invalid');
                        $(`#error_${field}`).text(errors[field][0]);
                    });
                } else {
                    const msg = xhr.responseJSON?.message || 'Terjadi kesalahan saat menyimpan laporan.';
                    showAjaxAlert('danger', msg);
                }
            },
            complete: function () {
                window.hideLoading();
                $('#btnSubmitLaporan').prop('disabled', false);
            }
        });
    });

    $(document).on('click', '.btn-delete-laporan', function () {
        const id = $(this).data('id');
        if (!confirm('Apakah Anda yakin ingin menghapus laporan ini?')) {
            return;
        }

        $.ajax({
            url: `/laporan/${id}`,
            type: 'POST',
            data: { _method: 'DELETE' },
            beforeSend: function () {
                window.showLoading();
            },
            success: function (res) {
                showAjaxAlert('success', res.message || 'Laporan berhasil dihapus.');
                loadLaporans();
            },
            error: function (xhr) {
                const msg = xhr.responseJSON?.message || 'Gagal menghapus laporan.';
                showAjaxAlert('danger', msg);
            },
            complete: function () {
                window.hideLoading();
            }
        });
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\SEM3\PABW\REMIDI ASS 2\agrisense\Modules/Laporan\resources/views/index.blade.php ENDPATH**/ ?>