<?php $__env->startSection('title', 'Editar usuario'); ?>

<?php $__env->startSection('hero'); ?>
    <div class="eyebrow">Equipo La Pérgola</div><h1>Actualizar los detalles.</h1><p>Modifica el perfil, el rol o la contraseña de esta cuenta.</p>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <section class="panel" style="max-width:820px;margin-inline:auto">
        <div class="panel-head"><div><h2>Editar <?php echo e($usuario->nombre_completo); ?></h2><p class="subtle">Deja la contraseña en blanco si quieres conservarla.</p></div><a href="<?php echo e(route('admin.usuarios')); ?>" class="button button-light">← Volver al equipo</a></div>
        <?php if($errors->any()): ?><div class="alert alert-error">Revisa los campos marcados antes de continuar.</div><?php endif; ?>
        <form action="<?php echo e(route('admin.usuarios.update', $usuario)); ?>" method="POST"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
            <div class="form-grid">
                <div class="field"><label for="nombre_completo">Nombre completo</label><input id="nombre_completo" name="nombre_completo" value="<?php echo e(old('nombre_completo', $usuario->nombre_completo)); ?>" required maxlength="120"><?php $__errorArgs = ['nombre_completo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
                <div class="field"><label for="correo">Correo electrónico</label><input id="correo" type="email" name="correo" value="<?php echo e(old('correo', $usuario->correo)); ?>" required><?php $__errorArgs = ['correo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
                <div class="field"><label for="telefono">Teléfono</label><input id="telefono" name="telefono" value="<?php echo e(old('telefono', $usuario->telefono)); ?>" maxlength="20"><?php $__errorArgs = ['telefono'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
                <div class="field"><label for="rol">Tipo de cuenta</label><select id="rol" name="rol" required><?php $__currentLoopData = ['administrador' => 'Administrador', 'mesero' => 'Salón', 'cocina' => 'Cocina', 'cliente' => 'Cliente']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($value); ?>" <?php if(old('rol', $usuario->rol) === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select><?php $__errorArgs = ['rol'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
                <div class="field full"><label for="direccion">Dirección</label><input id="direccion" name="direccion" value="<?php echo e(old('direccion', $usuario->direccion)); ?>" maxlength="255"><?php $__errorArgs = ['direccion'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
                <div class="field full"><label for="password">Nueva contraseña <span class="field-hint">(opcional)</span></label><input id="password" type="password" name="password" autocomplete="new-password"><div class="field-hint">Si la cambias, usa al menos 8 caracteres, con una letra y un número.</div><?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
            </div>
            <button class="button" type="submit">Guardar cambios</button>
        </form>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.cafe', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\keylo\Documents\GitHub\restaurante-desarrollo\resources\views/admin/usuarios/edit.blade.php ENDPATH**/ ?>