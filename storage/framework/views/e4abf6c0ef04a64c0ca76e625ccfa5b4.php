<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel - Restaurante</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="card shadow-sm mx-auto" style="max-width: 600px;">
            <div class="card-body">
                <h3 class="card-title mb-3">Panel</h3>

                <?php if(session('mensaje')): ?>
                    <div class="alert alert-success"><?php echo e(session('mensaje')); ?></div>
                <?php endif; ?>

                <p><strong>Nombre:</strong> <?php echo e($user->nombre_completo); ?></p>
                <p><strong>Correo:</strong> <?php echo e($user->correo); ?></p>
                <p><strong>Rol:</strong> <?php echo e($user->rol); ?></p>

                <form action="<?php echo e(route('logout')); ?>" method="POST" class="mt-4">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn btn-danger">Cerrar sesión</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\Users\keylo\Documents\GitHub\restaurante-desarrollo\resources\views/panel.blade.php ENDPATH**/ ?>