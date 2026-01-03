

<?php $__env->startSection('content'); ?>
<div class="jumbotron bg-light p-5 rounded">
    <h1 class="display-4">Selamat Datang di Sistem Perpustakaan</h1>
    <p class="lead">Sistem informasi perpustakaan mini yang dibangun dengan Laravel.</p>
    <hr class="my-4">
    <p>Gunakan menu navigasi di atas untuk mengelola data peminjaman, buku, dan anggota perpustakaan.</p>
    <a class="btn btn-primary btn-lg" href="<?php echo e(route('peminjaman.index')); ?>" role="button">Kelola Peminjaman</a>
</div>

<div class="row mt-4">
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <h5 class="card-title">Peminjaman</h5>
                <p class="card-text">Kelola data peminjaman dan pengembalian buku.</p>
                <a href="<?php echo e(route('peminjaman.index')); ?>" class="btn btn-primary">Buka</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <h5 class="card-title">Buku</h5>
                <p class="card-text">Lihat daftar buku yang tersedia di perpustakaan.</p>
                <a href="<?php echo e(route('buku.index')); ?>" class="btn btn-primary">Buka</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <h5 class="card-title">Anggota</h5>
                <p class="card-text">Lihat daftar anggota perpustakaan.</p>
                <a href="<?php echo e(route('anggota.index')); ?>" class="btn btn-primary">Buka</a>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\perpustakaan\resources\views/welcome.blade.php ENDPATH**/ ?>