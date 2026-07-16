

<?php $__env->startSection('content'); ?>
<div class="row">
    <!-- Formulaire d'ajout -->
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">Ajouter une Filière</div>
            <div class="card-body">
                <form action="<?php echo e(route('Filieres.store')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3">
                        <label class="form-label">Nom de la filière</label>
                        <input type="text" name="nom" class="form-control" placeholder="Ex: Informatique" required>
                    </div>
                     <?php if(Auth::user()->role === 'admin'): ?>
                                         <button type="submit" class="btn btn-success w-100">Enregistrer</button>

                                    <!-- <a href="" class="btn btn-outline-success btn-sm w-100">
                                        Commencer l'épreuve
                                    </a> -->
                                <?php else: ?>
                                    <button class="btn btn-outline-secondary btn-sm w-100" disabled>
                                        Aperçu (Etudiants)
                                    </button>
                                <?php endif; ?>
                </form>
            </div>
        </div>
    </div>

    <!-- Liste des filières -->
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold text-center fs-1 text-lowercase">Liste des Filières</div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead>
                        <tr style="background: black;">
                            <th><strong>Nom</strong></th>
                            <th class="text-end"></trong>Actions</strong></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $filieres; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $filiere): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><strong><?php echo e($filiere->nom); ?></strong></td>
                            <td class="text-end">
                                <form action="<?php echo e(route('Filieres.destroy', $filiere->id)); ?>" method="POST">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                     <?php if(Auth::user()->role === 'admin'): ?>
                                     <button class="btn btn-sm btn-danger">Supprimer</button>
                                <?php else: ?>
                                    <button class="btn btn-outline-secondary btn-sm w-100" disabled>
                                        Suprimer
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

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\HP\Documents\gestion_examens\resources\views/Filieres/index.blade.php ENDPATH**/ ?>