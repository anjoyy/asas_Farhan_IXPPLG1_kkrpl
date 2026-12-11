
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo $__env->yieldContent('title', 'PPLG SMKN 4 Tasikmalaya'); ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f8ff;
            color: #172b4d;
        }

        .navbar {
            background: linear-gradient(90deg, #c7ddff, #8dbaff);
            padding: 12px 35px;
            box-shadow: 0 3px 10px rgba(0,0,0,.08);
        }

        .navbar-brand {
            font-weight: bold;
            color: #123d80;
        }

        .navbar-brand img {
            width: 42px;
            height: 42px;
            object-fit: contain;
            margin-right: 8px;
        }

        .nav-link {
            color: #173b75 !important;
            font-weight: bold;
            margin-left: 12px;
            border-radius: 20px;
            padding: 8px 15px !important;
        }

        .nav-link:hover,
        .nav-link.active {
            background: #75ed4d;
            color: #173b75 !important;
        }

        .main-content {
            min-height: 75vh;
        }

        footer {
            background: #173d79;
            color: white;
            text-align: center;
            padding: 18px;
            margin-top: 40px;
        }

        .green {
            color: #50c936;
        }
    </style>

    <?php echo $__env->yieldContent('styles'); ?>
</head>

<body>

<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">

        <a class="navbar-brand d-flex align-items-center" href="<?php echo e(route('home')); ?>">
            <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Logo PPLG">
            <span>
                PPLG
                <small class="d-block" style="font-size: 9px;">
                    Pengembangan Perangkat Lunak dan Gim
                </small>
            </span>
        </a>

        <button class="navbar-toggler bg-light" type="button"
            data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->routeIs('home') || request()->routeIs('dashboard') ? 'active' : ''); ?>"
                       href="<?php echo e(route('home')); ?>">
                        <i class="fa-solid fa-house"></i> Dashboard
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->routeIs('about') ? 'active' : ''); ?>"
                       href="<?php echo e(route('about')); ?>">
                        <i class="fa-solid fa-circle-info"></i> About
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->routeIs('data-guru') ? 'active' : ''); ?>"
                       href="<?php echo e(route('data-guru')); ?>">
                        <i class="fa-solid fa-users"></i> Data Guru
                    </a>
                </li>

            </ul>
        </div>

    </div>
</nav>

<div class="main-content">
    <?php echo $__env->yieldContent('content'); ?>
</div>

<footer>
    <p class="mb-0">
        © 2026 PPLG - SMK Negeri 4 Tasikmalaya
    </p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<?php echo $__env->yieldContent('scripts'); ?>

</body>
</html>
<?php /**PATH C:\laragon\www\farhan\resources\views/layouts/app.blade.php ENDPATH**/ ?>