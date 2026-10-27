<?php $__env->startSection('title', 'Mi espacio'); ?>

<?php $__env->startSection('hero'); ?>
    <div class="eyebrow">Tu rincón en La Pérgola</div>
    <h1>Qué gusto tenerte, <?php echo e($user->nombre_completo); ?>.</h1>
    <p>Este es tu espacio personal. Aquí pronto podrás descubrir el menú, guardar tus favoritos y preparar tu próxima visita.</p>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <section class="panel welcome-card">
        <div><div class="eyebrow" style="color:var(--sage)">Un momento para ti</div><h2>El café está listo.</h2><p class="subtle" style="line-height:1.8;max-width:520px">Gracias por ser parte de nuestra mesa. Estamos preparando nuevas formas de hacer que cada visita se sienta especial.</p></div>
        <div class="welcome-note"><strong>Tu cuenta</strong><br><?php echo e($user->nombre_completo); ?><br><?php echo e($user->correo); ?><br><br>¿Quieres actualizar tus datos? Nuestro equipo estará encantado de ayudarte en tu próxima visita.</div>
    </section>
    <section class="panel"><div class="panel-head" style="margin-bottom:0"><div><h2>Algo rico te espera</h2><p class="subtle">Un buen café, algo recién hecho y un ratito sin prisa.</p></div><span style="font-size:35px">☕</span></div></section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.cafe', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\keylo\Documents\GitHub\restaurante-desarrollo\resources\views/cliente/inicio.blade.php ENDPATH**/ ?>