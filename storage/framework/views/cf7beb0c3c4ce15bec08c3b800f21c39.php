

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Daftar Peminjaman</h1>
    <a href="<?php echo e(route('peminjaman.create')); ?>" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Tambah Peminjaman
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Anggota</th>
                        <th>Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Tanggal Kembali</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $peminjamen; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $peminjaman): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($peminjaman->id); ?></td>
                            <td><?php echo e($peminjaman->anggota->nama); ?></td>
                            <td><?php echo e($peminjaman->buku->judul); ?></td>
                            <td><?php echo e($peminjaman->tanggal_pinjam); ?></td>
                            <td><?php echo e($peminjaman->tanggal_jatuh_tempo); ?></td>
                            <td><?php echo e($peminjaman->tanggal_kembali ?? '-'); ?></td>
                            <td>
                                <?php if($peminjaman->status == 'dipinjam'): ?>
                                    <span class="badge bg-warning">Dipinjam</span>
                                <?php elseif($peminjaman->status == 'kembali'): ?>
                                    <span class="badge bg-success">Dikembalikan</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Terlambat</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($peminjaman->status == 'dipinjam'): ?>
                                    <a href="<?php echo e(route('peminjaman.kembalikan.form', $peminjaman->id)); ?>" class="btn btn-sm btn-info">
                                        Kembalikan
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="8" class="text-center">Tidak ada data peminjaman</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\perpustakaan\resources\views/peminjaman/index.blade.php ENDPATH**/ ?>