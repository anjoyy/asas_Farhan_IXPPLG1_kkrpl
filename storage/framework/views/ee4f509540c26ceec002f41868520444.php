


<?php $__env->startSection('title', 'Tambah Data Guru'); ?>

<?php $__env->startSection('content'); ?>

<div class="container mt-4">

    <div class="card shadow border-0">

        <div class="card-header text-white" style="background:#173d79;">
            <h4 class="mb-0">Tambah Data Guru</h4>
        </div>

        <div class="card-body p-4">

            <?php if($errors->any()): ?>
                <div class="alert alert-danger">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <p class="mb-0"><?php echo e($error); ?></p>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>

            <form action="<?php echo e(route('data-guru.store')); ?>"
                  method="POST"
                  enctype="multipart/form-data">

                <?php echo csrf_field(); ?>

                <div class="mb-3">
                    <label class="form-label">NIP</label>
                    <input type="text" name="nip"
                           class="form-control"
                           value="<?php echo e(old('nip')); ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Guru</label>
                    <input type="text" name="nama_guru"
                           class="form-control"
                           value="<?php echo e(old('nama_guru')); ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Mata Pelajaran</label>

                    <select name="id_mapel" class="form-select" required>
                        <option value="">Pilih Mata Pelajaran</option>

                        <?php $__currentLoopData = $mapel; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($m->id_mapel); ?>">
                                <?php echo e($m->nama_mapel); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Foto Guru</label>
                    <input type="file" name="foto"
                           class="form-control"
                           accept="image/*">
                </div>

                <button type="submit" class="btn btn-success">
                    Simpan Data
                </button>

                <a href="<?php echo e(route('data-guru')); ?>"
                   class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\farhan\resources\views/portofolio/tambah-guru.blade.php ENDPATH**/ ?>