


<?php $__env->startSection('title', 'Data Guru PPLG'); ?>

<?php $__env->startSection('styles'); ?>
<style>
    .page-title {
        color: #173d79;
        font-weight: bold;
    }

    .search-box {
        max-width: 300px;
        border-radius: 20px;
    }

    .guru-card {
        background: #70ed4c;
        border-radius: 20px;
        padding: 22px 15px;
        text-align: center;
        min-height: 230px;
        box-shadow: 0 4px 8px #0002;
        color: #173d79;
        transition: .3s;
    }

    .guru-card:hover {
        transform: translateY(-5px);
    }

    .guru-card i {
        font-size: 40px;
        margin-bottom: 12px;
    }

    .guru-card img {
        width: 65px;
        height: 65px;
        object-fit: cover;
        border-radius: 50%;
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<div class="container-fluid px-4">

    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?php echo e(session('success')); ?>

            <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">

        <div>
            <h2 class="page-title">Data Guru</h2>
            <p>Daftar Guru Jurusan PPLG</p>

            <?php if(auth()->guard()->check()): ?>
                <a href="<?php echo e(route('data-guru.create')); ?>"
                   class="btn btn-success rounded-pill">
                    <i class="fa-solid fa-plus"></i>
                    Tambah Data Guru
                </a>
            <?php endif; ?>
        </div>

        <input type="text"
               id="searchGuru"
               class="form-control search-box"
               placeholder="Cari nama guru...">

    </div>

    <div class="row g-4" id="guruContainer">

        <?php $__empty_1 = true; $__currentLoopData = $dataGuru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $guru): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

            <div class="col-6 col-md-4 col-lg-3 guru-item">

                <div class="guru-card">

                    <?php if($guru->foto): ?>
                        <img src="<?php echo e(asset('storage/'.$guru->foto)); ?>"
                             alt="Foto Guru"
                             class="mb-3">
                    <?php else: ?>
                        <i class="fa-regular fa-user"></i>
                    <?php endif; ?>

                    <h6 class="fw-bold"><?php echo e($guru->nama_guru); ?></h6>

                    <p class="mb-1">
                        NIP: <?php echo e($guru->nip ?? '-'); ?>

                    </p>

                    <p class="mb-2">
                        Mapel: <?php echo e($guru->mapel->nama_mapel ?? '-'); ?>

                    </p>

                    <?php if(auth()->guard()->check()): ?>
                        <div class="d-flex justify-content-center gap-2">

                            <a href="<?php echo e(route('data-guru.edit', $guru->id_guru)); ?>"
                               class="btn btn-primary btn-sm">
                                <i class="fa-solid fa-pen"></i> Edit
                            </a>

                            <form action="<?php echo e(route('data-guru.destroy', $guru->id_guru)); ?>"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus data guru ini?')">

                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>

                                <button type="submit"
                                        class="btn btn-danger btn-sm">
                                    <i class="fa-solid fa-trash"></i> Hapus
                                </button>

                            </form>

                        </div>
                    <?php endif; ?>

                </div>

            </div>

        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

            <div class="col-12 text-center">
                <p>Belum ada data guru.</p>
            </div>

        <?php endif; ?>

    </div>

</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
    document.getElementById('searchGuru').addEventListener('input', function() {
        let keyword = this.value.toLowerCase();

        document.querySelectorAll('.guru-item').forEach(function(item) {
            item.style.display = item.textContent.toLowerCase().includes(keyword)
                ? ''
                : 'none';
        });
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\farhan\resources\views/portofolio/data-guru.blade.php ENDPATH**/ ?>