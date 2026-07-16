

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-center align-items-center">
    <div class="col-md-5">
        <div class="card shadow-lg p-5 rounded-4" style="width: 500px;">
            <div class="card-header bg-white text-center py-3">
                <h2 class="mb-0 fw-bold">Espace Administration</h2>
            </div>
            
            <div class="card-body p-4">
                
                <?php if($errors->any()): ?>
                    <div class="alert alert-danger mb-4">
                        <ul class="mb-0">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?php echo e(url('/admin/login')); ?>" class="form1">
                    <?php echo csrf_field(); ?> 

                    <div class="mb-3">
                        <label for="email" class="form-label fw-bold">Adresse Email</label>
                        <input type="email" name="email" class="form-control fw-bold" id="email" value="<?php echo e(old('email')); ?>" required autofocus placeholder="email">
                    </div>

                    
                    <div class="mb-3">
                        <label for="password" class="form-label fw-bold">Mot de passe</label>
                        <div class="position-relative">
                            <input type="password" name="password" class="form-control rounded-3 pe-5" id="password" required>
                            <span onclick="toggleAdminPassword('password', this)" id="mdp" class="position-absolute end-0 top-50 translate-middle-y me-3" style="cursor: pointer; z-index: 10; user-select: none;">👁️</span>
                        </div>
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label" for="remember">Se souvenir de moi</label>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg fw-bold rounded-3 shadow">S'authentifier</button>
                    </div>
                </form>

                <div class="mt-4 text-center">
                    <a href="<?php echo e(url('/login')); ?>" class="text-xs font-medium text-secondary underline">
                        ← Revenir au portail standard
                    </a>
                </div>
            </div> 
        </div>
    </div>
</div> 


<script>
function toggleAdminPassword(inputId, iconElement) {
    const input = document.getElementById(inputId);
    
    if (input.type === "password") {
        input.type = "text";
        iconElement.textContent = "🙈";
    } else {
        input.type = "password";
        iconElement.textContent = "👁️";
    }
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\HP\Documents\gestion_examens\resources\views/authentification/admin-login.blade.php ENDPATH**/ ?>