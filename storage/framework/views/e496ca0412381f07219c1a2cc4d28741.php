


<?php $__env->startSection('title', 'Dashboard PPLG'); ?>

<?php $__env->startSection('styles'); ?>
<style>
    .hero {
        min-height: 390px;
        background: linear-gradient(120deg, #dceaff, #91baff);
        border-radius: 18px;
        padding: 45px;
        position: relative;
        overflow: hidden;
    }

    .hero h1 {
        font-size: 36px;
        font-weight: 800;
        color: #173d79;
    }

    .hero p {
        max-width: 500px;
        color: #344d70;
    }

    .hero-icon {
        font-size: 130px;
        color: #397bc9;
        opacity: .8;
    }

    .label-green {
        background: #70ed4c;
        display: inline-block;
        padding: 7px 15px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: bold;
    }

    .info-section {
        background: #dceaff;
        border-radius: 15px;
        padding: 25px;
    }

    .info-card {
        background: #70ed4c;
        border-radius: 15px;
        padding: 22px;
        text-align: center;
        color: #173d79;
        height: 100%;
        box-shadow: 0 4px 10px #0002;
    }

    .info-card i {
        font-size: 35px;
        margin-bottom: 12px;
    }

    @media(max-width: 768px) {
        .hero {
            padding: 25px;
        }

        .hero h1 {
            font-size: 27px;
        }

        .hero-icon {
            font-size: 70px;
        }
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<div class="container-fluid px-4 mt-4">

    <div class="hero">
        <div class="row align-items-center">

            <div class="col-md-7">

                <span class="label-green">
                    Selamat Datang di Website PPLG
                </span>

                <h1 class="mt-4">
                    Jurusan PPLG
                    <br>
                    Pengembangan Perangkat Lunak,
                    dan Gim
                </h1>

                <p class="mt-3">
                    Mempersiapkan generasi kreatif dan kompeten
                    di bidang teknologi, pemrograman, serta
                    pengembangan aplikasi dan gim.
                </p>

                <a href="<?php echo e(route('about')); ?>"
                   class="btn btn-success rounded-pill px-4">
                    Tentang Jurusan
                </a>

            </div>

            <div class="col-md-5 text-center mt-4 mt-md-0">
                <i class="fa-solid fa-code hero-icon"></i>
            </div>

        </div>
    </div>

    <div class="info-section mt-4">

        <div class="row align-items-center">

            <div class="col-md-7">
                <h4 class="fw-bold">
                    TENTANG JURUSAN PPLG
                </h4>

                <p>
                    PPLG adalah jurusan yang berfokus pada
                    pengembangan perangkat lunak, pembuatan
                    website, aplikasi, dan gim.
                </p>
            </div>

            <div class="col-md-5">
                <div class="row g-3">

                    <div class="col-6">
                        <div class="info-card">
                            <i class="fa-solid fa-laptop-code"></i>
                            <h6 class="fw-bold">Lab Komputer</h6>
                            <small>Belajar pemrograman</small>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="info-card">
                            <i class="fa-solid fa-wifi"></i>
                            <h6 class="fw-bold">Teknologi</h6>
                            <small>Belajar teknologi digital</small>
                        </div>
                    </div>

                </div>
            </div>

        </div>

    </div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\farhan\resources\views/portofolio/dashboard.blade.php ENDPATH**/ ?>