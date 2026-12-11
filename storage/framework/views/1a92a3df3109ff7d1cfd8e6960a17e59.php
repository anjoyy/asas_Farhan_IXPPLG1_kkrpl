


<?php $__env->startSection('title', 'About PPLG'); ?>

<?php $__env->startSection('styles'); ?>
<style>
    .about-header {
        background: linear-gradient(120deg, #dceaff, #91baff);
        padding: 45px;
        border-radius: 18px;
        color: #173d79;
    }

    .about-card {
        background: white;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 3px 12px #0001;
        height: 100%;
    }

    .about-card i {
        font-size: 38px;
        color: #50c936;
        margin-bottom: 15px;
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<div class="container-fluid px-4">

    <div class="about-header mb-4">
        <h1 class="fw-bold">Tentang Jurusan PPLG</h1>

        <p class="mb-0">
            Pengembangan Perangkat Lunak dan Gim
            SMK Negeri 4 Tasikmalaya.
        </p>
    </div>

    <div class="about-card mb-4">
        <h3 class="fw-bold">Apa itu PPLG?</h3>

        <p>
            PPLG merupakan program keahlian yang mempelajari
            pengembangan perangkat lunak, pembuatan website,
            aplikasi, database, dan pengembangan gim.
        </p>
    </div>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="about-card">
                <i class="fa-solid fa-code"></i>
                <h5>Programming</h5>
                <p>Mempelajari berbagai bahasa pemrograman.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="about-card">
                <i class="fa-solid fa-database"></i>
                <h5>Database</h5>
                <p>Mempelajari pengelolaan dan penyimpanan data.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="about-card">
                <i class="fa-solid fa-gamepad"></i>
                <h5>Game Development</h5>
                <p>Mempelajari pembuatan dan pengembangan gim.</p>
            </div>
        </div>

    </div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\farhan\resources\views/portofolio/about.blade.php ENDPATH**/ ?>