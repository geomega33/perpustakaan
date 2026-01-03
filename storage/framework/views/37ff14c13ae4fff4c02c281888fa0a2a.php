

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Kembalikan Buku</h1>
    <a href="<?php echo e(route('peminjaman.index')); ?>" class="btn btn-secondary">
        Kembali
    </a>
</div>

<div class="card">
    <div class="card-body">
        <h5 class="card-title">Konfirmasi Pengembalian</h5>
        <p>Apakah Anda yakin ingin mengembalikan buku ini?</p>
        
        <div class="table-responsive mb-4">
            <table class="table table-bordered">
                <tr>
                    <th width="150">ID Peminjaman</th>
                    <td><?php echo e($peminjaman->id); ?></td>
                </tr>
                <tr>
                    <th>Anggota</th>
                    <td><?php echo e($peminjaman->anggota->nama); ?> (<?php echo e($peminjaman->anggota->nim); ?>)</td>
                </tr>
                <tr>
                    <th>Buku</th>
                    <td><?php echo e($peminjaman->buku->judul); ?></td>
                </tr>
                <tr>
                    <th>Tanggal Pinjam</th>
                    <td><?php echo e($peminjaman->tanggal_pinjam); ?></td>
                </tr>
                <tr>
                    <th>Tanggal Jatuh Tempo</th>
                    <td><?php echo e($peminjaman->tanggal_jatuh_tempo); ?></td>
                </tr>
                <tr>
                    <th>Tanggal Kembali</th>
                    <td><?php echo e(now()->toDateString()); ?></td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>
                        <?php if(now()->toDateString() > $peminjaman->tanggal_jatuh_tempo): ?>
                            <span class="badge bg-danger">Terlambat</span>
                        <?php else: ?>
                            <span class="badge bg-success">Tepat Waktu</span>
                        <?php endif; ?>
                    </td>
                </tr>
            </table>
        </div>
        
        <form action="<?php echo e(route('peminjaman.kembalikan', $peminjaman->id)); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="d-flex justify-content-end">
                <a href="<?php echo e(route('peminjaman.index')); ?>" class="btn btn-secondary me-2">Batal</a>
                <button type="submit" class="btn btn-primary">Kembalikan Buku</button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\perpustakaan\resources\views/peminjaman/kembalikan.blade.php ENDPATH**/ ?>