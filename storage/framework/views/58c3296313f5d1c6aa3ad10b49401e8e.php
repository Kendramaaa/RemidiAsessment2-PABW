<nav class="navbar navbar-expand-lg bg-body border-bottom shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-semibold text-success d-lg-none" href="<?php echo e(route('dashboard')); ?>">
            Menu AgriSense
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
                aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-lg-1">
                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->routeIs('dashboard') ? 'active fw-semibold text-success' : ''); ?>"
                       href="<?php echo e(route('dashboard')); ?>">
                        <i class="bi bi-speedometer2 me-1"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->routeIs('sensor.*') ? 'active fw-semibold text-success' : ''); ?>"
                       href="<?php echo e(route('sensor.index')); ?>">
                        <i class="bi bi-cpu me-1"></i> Sensor
                    </a>
                </li>
                <?php if(auth()->user()->role === 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('sensor.create') ? 'active fw-semibold text-success' : ''); ?>"
                           href="<?php echo e(route('sensor.create')); ?>">
                            <i class="bi bi-plus-circle me-1"></i> Tambah Sensor
                        </a>
                    </li>
                <?php endif; ?>
                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->routeIs('laporan.*') ? 'active fw-semibold text-success' : ''); ?>"
                       href="<?php echo e(route('laporan.index')); ?>">
                        <i class="bi bi-file-earmark-text me-1"></i> Laporan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->routeIs('profile.*') ? 'active fw-semibold text-success' : ''); ?>"
                       href="<?php echo e(route('profile.edit')); ?>">
                        <i class="bi bi-person-circle me-1"></i> Profile
                    </a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-3">
                <div class="small text-body-secondary">
                    <span class="fw-semibold text-body"><?php echo e(auth()->user()->name); ?></span>
                    <span class="badge <?php echo e(auth()->user()->role === 'admin' ? 'text-bg-success' : 'text-bg-primary'); ?> ms-1 text-uppercase">
                        <?php echo e(auth()->user()->role); ?>

                    </span>
                </div>
                <form action="<?php echo e(route('logout')); ?>" method="POST" class="m-0">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn btn-sm btn-outline-danger">
                        <i class="bi bi-box-arrow-right me-1"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
<?php /**PATH D:\SEM3\PABW\REMIDI ASS 2\agrisense\resources\views/partials/navbar.blade.php ENDPATH**/ ?>