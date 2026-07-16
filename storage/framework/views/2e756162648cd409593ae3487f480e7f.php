

<?php $__env->startSection('content'); ?>
<div class="row">
    <!-- Formulaire d'ajout de cours -->
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-center text-white fw-bold">Nouveau Cours</div>
            <div class="card-body">
                <form action="<?php echo e(route('Cours.store')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nom du cours</label>
                        <input type="text" name="nom" class="form-control" placeholder="Ex: Laravel 10" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Filière associée</label>
                        <select name="filiere_id" class="form-select" required>
                            <option value="">-- Sélectionner --</option>
                            <?php $__currentLoopData = $filieres; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $filiere): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($filiere->id); ?>"><?php echo e($filiere->nom); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    
                    <div class="mb-4">
                        <label for="salle_id" class="form-label fw-bold">Salle associée par défaut</label>
                        <select name="salle_id" id="salle_id" class="form-select">
                            <option value="">-- Choisir une salle (Optionnel) --</option>
                            <?php if(isset($salles) && $salles->count() > 0): ?>
                                <?php $__currentLoopData = $salles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $salle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($salle->id); ?>">
                                        <?php echo e($salle->nom); ?> (Capacité : <?php echo e($salle->capacite ?? 'N/A'); ?> pl)
                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <?php if(Auth::user()->role === 'admin'): ?>
                        <button type="submit" class="btn btn-success px-5 shadow-lg rounded-pill py-2 fw-bold w-100">Enregistrer</button>     
                    <?php else: ?>
                        <button class="btn btn-success px-5 shadow-lg rounded-pill py-2 fw-bold w-100" disabled>
                            Aperçu (Étudiants)
                        </button>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>

    <!-- Liste des cours -->
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold text-center fs-1 text-lowercase">Liste des Cours par Filière</div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead>
                        <tr style="background: black;">
                            <th><strong>Cours</strong></th>
                            <th><strong>Filière</strong></th>
                            
                            <th><strong>Salle</strong></th>
                            <th class="text-end"><strong>Actions</strong></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><strong><?php echo e($course->nom); ?></strong></td>
                            <td><span class="badge bg-secondary"><?php echo e($course->filiere->nom ?? 'N/A'); ?></span></td>
                            
                            <td>
                                <?php if($course->salle): ?>
                                    <span class="badge bg-info text-dark">🏛️ <?php echo e($course->salle->nom); ?></span>
                                <?php else: ?>
                                    <span class="text-muted small fst-italic">Non assignée</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <form action="<?php echo e(route('Cours.destroy', $course->id)); ?>" method="POST">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <?php if(Auth::user()->role === 'admin'): ?>
                                        <button class="btn btn-outline-danger px-5 shadow-lg rounded-pill py-2 fw-bold">Supprimer</button>
                                    <?php else: ?>
                                        <button class="btn btn-outline-secondary px-5 shadow-lg rounded-pill py-2 fw-bold w-100" disabled>
                                            Supprimer
                                        </button>
                                    <?php endif; ?>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\HP\Documents\gestion_examens\resources\views/Cours/index.blade.php ENDPATH**/ ?>