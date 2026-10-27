<?php $__env->startSection('title', 'Administración de equipo'); ?>

<?php $__env->startSection('hero'); ?>
    <div class="eyebrow">Espacio de administración</div>
    <h1>Un equipo que hace buenos momentos.</h1>
    <p>Gestiona las cuentas y los accesos de las personas que forman parte de La Pérgola.</p>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <?php if(session('mensaje')): ?><div class="alert alert-success"><?php echo e(session('mensaje')); ?></div><?php endif; ?>
    <?php if(session('error')): ?><div class="alert alert-error"><?php echo e(session('error')); ?></div><?php endif; ?>

    <div class="stats">
        <div class="stat"><div class="stat-label">Personas en el equipo</div><div class="stat-value"><?php echo e($usuarios->count()); ?></div></div>
        <div class="stat"><div class="stat-label">Administradores</div><div class="stat-value"><?php echo e($usuarios->where('rol', 'administrador')->count()); ?></div></div>
        <div class="stat"><div class="stat-label">Clientes</div><div class="stat-value"><?php echo e($usuarios->where('rol', 'cliente')->count()); ?></div></div>
    </div>

    <section class="panel">
        <div class="panel-head">
            <div><h2>Personas y accesos</h2><p class="subtle">Crea, actualiza y administra las cuentas de tu restaurante.</p></div>
            <a href="<?php echo e(route('admin.usuarios.create')); ?>" class="button">＋ Añadir usuario</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Persona</th><th>Teléfono</th><th>Rol</th><th>Acciones</th></tr></thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $usuarios; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $usuario): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><div class="person"><span class="avatar"><?php echo e(mb_strtoupper(mb_substr($usuario->nombre_completo, 0, 1))); ?></span><span><span class="person-name"><?php echo e($usuario->nombre_completo); ?></span><span class="person-email"><?php echo e($usuario->correo); ?></span></span></div></td>
                            <td><?php echo e($usuario->telefono ?: '—'); ?></td>
                            <td><span class="badge <?php echo e($usuario->rol === 'administrador' ? 'badge-admin' : ''); ?>"><?php echo e($usuario->rol); ?></span></td>
                            <td><div class="actions"><a class="button button-light button-small" href="<?php echo e(route('admin.usuarios.edit', $usuario)); ?>">Editar</a>
                                <?php if($usuario->id !== auth()->id()): ?>
                                    <form class="inline-form" action="<?php echo e(route('admin.usuarios.destroy', $usuario)); ?>" method="POST" onsubmit="return confirm('¿Eliminar esta cuenta?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="button button-danger button-small" type="submit">Eliminar</button></form>
                                <?php endif; ?>
                            </div></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="4" class="empty">Aún no hay personas registradas.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.cafe', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\keylo\Documents\GitHub\restaurante-desarrollo\resources\views/admin/usuarios/index.blade.php ENDPATH**/ ?>