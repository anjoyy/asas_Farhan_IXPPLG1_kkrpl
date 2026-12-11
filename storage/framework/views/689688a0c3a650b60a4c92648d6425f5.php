<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <?php echo e($errors->first()); ?>

        </div>
    <?php endif; ?>

    <div class="card shadow-lg p-3 position-absolute top-50 start-50 translate-middle" style="width: 25rem;">
        <div class="card-body">
            <h5 class="card-title text-center">LOGIN SEBAGAI ADMIN</h5>

            <form method="POST" action="<?php echo e(route('proses_login')); ?>">
                <?php echo csrf_field(); ?>

                <div class="mb-3">
                    <label class="form-label">Email address</label>
                    <input name="email" type="email" class="form-control" value="<?php echo e(old('email')); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input name="password" type="password" class="form-control" required>
                </div>

                <button class="btn btn-primary" type="submit">
                    Masuk
                </button>
            </form>
        </div>
    </div>

</body>
</html><?php /**PATH C:\laragon\www\farhan\resources\views/auth/login.blade.php ENDPATH**/ ?>