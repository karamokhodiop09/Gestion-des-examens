 

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-center align-items-center">
    <div class="col-md-5">
        <div class="card shadow-lg p-5 rounded-4" style="width: 500px;">
            <div class="card-header bg-white text-center py-3">
                <h4 class="mb-0 fw-bold">Connexion à votre espace</h4>
            </div>
            <div class="card-body p-4">
                
                
                <?php if($errors->any()): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?php echo e(route('login')); ?>" class="form1">
                    <?php echo csrf_field(); ?> 

                    <div class="mb-3">
                        <label for="email" class="form-label fw-bold">Adresse Email</label>
                        <input type="email" name="email" class="form-control fw-bold" id="email" value="<?php echo e(old('email')); ?>" required autofocus placeholder="email">
                    </div>

                    
                    <div class="mb-3">
                        <label for="password" class="form-label fw-bold">Mot de passe</label>
                        <div class="position-relative">
                            <input type="password" name="password" class="form-control rounded-3 pe-5" id="password" required>
                            <span onclick="toggleLoginPassword('password', this)" id="mdp" class="position-absolute end-0 top-50 translate-middle-y me-3" style="cursor: pointer; z-index: 10; user-select: none;">👁️</span>
                        </div>
                    </div>

                    <div class="mb-3 d-flex justify-content-between align-items-center">
                        <div class="form-check m-0">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember">
                            <label class="form-check-label small" for="remember">Se souvenir de moi</label>
                        </div>
                        <!-- AJOUT DU LIEN ICI -->
                        <a href="<?php echo e(route('password.request')); ?>" class="small fw-bold text-decoration-none text-primary">Mot de passe oublié ?</a>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg fw-bold rounded-3 shadow">Se connecter</button>
                    </div>
                </form>

                <!-- ======================================================= -->
                <!-- ZONE : CHOIX DU TYPE D'INSCRIPTION                      -->
                <!-- ======================================================= -->
                <div class="mt-4 pt-3 border-top text-center">
                    <p class="mb-3 text-muted small fw-bold text-uppercase">Pas encore de compte ? S'inscrire en tant que :</p>

                    <div class="d-flex gap-2 justify-content-center">
                        <!-- Bouton Inscription Étudiant -->
                        <a href="<?php echo e(route('register', ['role' => 'etudiant'])); ?>" class="btn btn-outline-success fw-bold flex-grow-1 py-2 rounded-3 shadow-sm">
                            🎓 Compte Étudiant
                        </a>
                        
                        <!-- Bouton Inscription Professeur -->
                        <a href="<?php echo e(route('register', ['role' => 'professeur'])); ?>" class="btn btn-outline-info text-dark fw-bold flex-grow-1 py-2 rounded-3 shadow-sm">
                            👨‍🏫 Compte Professeur
                        </a>
                    </div>
                </div>
                <!-- ======================================================= -->

            </div>
        </div>
    </div>
</div>


<script>
function toggleLoginPassword(inputId, iconElement) {
    const input = document.getElementById(inputId);
    
    if (input.type === "password") {
        input.type = "text";
        iconElement.textContent = "🙈"; // Icône quand visible
    } else {
        input.type = "password";
        iconElement.textContent = "👁️"; // Icône quand caché
    }
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\HP\Documents\gestion_examens\resources\views/authentification/user-login.blade.php ENDPATH**/ ?>