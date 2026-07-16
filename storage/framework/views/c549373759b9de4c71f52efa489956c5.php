

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-center align-items-center py-5">
    <div class="card shadow-lg p-5 rounded-4" style="width: 500px;">
        <div class="card-header bg-white text-center border-0 pb-3">
            <h4 class="mb-0 fw-bold text-dark">Mot de passe oublié ?</h4>
            <p class="text-muted small mt-2 mb-0">Entrez votre adresse email pour recevoir un lien de récupération.</p>
        </div>
        <div class="card-body p-0 pt-3">
            <?php if(session('success')): ?>
                <div class="alert alert-success small mb-3"><?php echo e(session('success')); ?></div>
            <?php endif; ?>
            <?php if($errors->any()): ?>
                <div class="alert alert-danger small mb-3">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div><?php echo e($error); ?></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(url('/forgot_passwords')); ?>">
                <?php echo csrf_field(); ?>
                <div class="mb-4">
                    <label for="email" class="form-label fw-bold small text-secondary">Votre adresse Email</label>
                    <input type="email" name="email" id="email" class="form-control rounded-3 py-2" required autofocus>
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary fw-bold py-2 rounded-3 shadow-sm">Envoyer le lien</button>
                    <a href="<?php echo e(route('login')); ?>" class="btn btn-light border fw-bold py-2 rounded-3 text-secondary small">Retour à la connexion</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\HP\Documents\gestion_examens\resources\views/Authentification/forgot_passwords.blade.php ENDPATH**/ ?>