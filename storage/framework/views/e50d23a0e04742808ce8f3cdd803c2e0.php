<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'AgriSense'); ?> — Monitoring Sensor Pertanian Kabupaten Bandung</title>

    <!-- Bootstrap 5.3 CSS & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: background-color 0.2s ease, color 0.2s ease;
        }
        main {
            flex: 1;
        }
        .agrisense-header {
            background: linear-gradient(135deg, #14532d 0%, #15803d 100%);
            color: #ffffff;
        }
        [data-bs-theme="dark"] .agrisense-header {
            background: linear-gradient(135deg, #052e16 0%, #14532d 100%);
        }
        #globalLoadingOverlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.35);
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(2px);
        }
        #globalLoadingOverlay.show {
            display: flex;
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="bg-body-tertiary">
    <!-- Loading Overlay -->
    <div id="globalLoadingOverlay" aria-hidden="true">
        <div class="card shadow-lg border-0 p-4 text-center">
            <div class="spinner-border text-success mx-auto mb-2" role="status">
                <span class="visually-hidden">Memproses...</span>
            </div>
            <div class="fw-semibold small">Memproses data...</div>
        </div>
    </div>

    <header class="agrisense-header py-3 shadow-sm">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-moisture fs-4"></i>
                <div>
                    <h1 class="h5 mb-0 fw-bold">AgriSense – Monitoring Sensor Pertanian Kabupaten Bandung</h1>
                    <small class="opacity-75">Dinas Pertanian Kabupaten Bandung • Sistem Pertanian Presisi</small>
                </div>
            </div>
            <button type="button" id="themeToggleBtn" class="btn btn-sm btn-outline-light" title="Ubah Mode Terang/Gelap">
                <i class="bi bi-moon-stars" id="themeIcon"></i>
                <span id="themeLabel" class="ms-1">Mode Gelap</span>
            </button>
        </div>
    </header>

    <?php if(auth()->guard()->check()): ?>
        <?php echo $__env->make('partials.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php endif; ?>

    <main class="container py-4">
        <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i><?php echo e(session('success')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo e(session('error')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <footer class="border-top bg-body py-3 mt-auto">
        <div class="container text-center text-body-secondary small">
            &copy; 2025 AgriSense Bandung
        </div>
    </footer>

    <!-- jQuery 3.7 & Bootstrap 5.3 JS -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        (function () {
            const htmlEl = document.documentElement;
            const toggleBtn = document.getElementById('themeToggleBtn');
            const themeIcon = document.getElementById('themeIcon');
            const themeLabel = document.getElementById('themeLabel');

            function applyTheme(theme) {
                htmlEl.setAttribute('data-bs-theme', theme);
                localStorage.setItem('agrisense_theme', theme);
                if (theme === 'dark') {
                    themeIcon.className = 'bi bi-sun-fill';
                    themeLabel.textContent = 'Mode Terang';
                } else {
                    themeIcon.className = 'bi bi-moon-stars';
                    themeLabel.textContent = 'Mode Gelap';
                }
            }

            const savedTheme = localStorage.getItem('agrisense_theme') || 'light';
            applyTheme(savedTheme);

            if (toggleBtn) {
                toggleBtn.addEventListener('click', function () {
                    const current = htmlEl.getAttribute('data-bs-theme');
                    applyTheme(current === 'dark' ? 'light' : 'dark');
                });
            }

            window.showLoading = function () {
                document.getElementById('globalLoadingOverlay').classList.add('show');
            };

            window.hideLoading = function () {
                document.getElementById('globalLoadingOverlay').classList.remove('show');
            };

            document.addEventListener('submit', function (e) {
                if (!e.target.classList.contains('ajax-form') && !e.target.hasAttribute('data-no-loading')) {
                    window.showLoading();
                }
            });
        })();
    </script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH D:\SEM3\PABW\REMIDI ASS 2\agrisense\resources\views/layouts/main.blade.php ENDPATH**/ ?>