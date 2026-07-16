

<?php $__env->startSection('content'); ?>
<div class="container-fluid py-2" style="max-width: 1000px;">
    <h2 class="fw-bold text-dark mb-4">Inbox des Réclamations Étudiants</h2>

    <?php $__empty_1 = true; $__currentLoopData = $reclamations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="card shadow-sm border rounded-3 p-4 bg-white mb-3">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h5 class="fw-bold text-primary mb-1">Étudiant : <?php echo e(strtoupper($rec->etudiant->name)); ?> <?php echo e($rec->etudiant->prenom); ?></h5>
                    <span class="text-muted small">Épreuve : <strong><?php echo e($rec->exam->titre); ?></strong></span>
                </div>
                 <div class="text-end">
            <?php if($rec->noteContestee): ?>
                <div class="fs-4 fw-bold text-danger mb-1"><?php echo e($rec->noteContestee->note); ?> <span class="fs-6 text-muted">/ 20</span></div>
                <small class="text-muted d-block small">Note attribuée</small>
            <?php else: ?>
                <span class="badge bg-light text-muted border">Aucune note</span>
            <?php endif; ?>
        </div>
    </div>

    <div class="p-3 bg-light rounded-3 text-secondary mb-3 small border-start border-danger border-3">
        <strong>Motif du litige :</strong> "<?php echo e($rec->message); ?>"
    </div>
                <div>
                    <?php if($rec->status === 'en_attente'): ?>
                        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">Nouveau</span>
                    <?php else: ?>
                        <span class="badge bg-light text-secondary border px-3 py-2 rounded-pill text-uppercase"><?php echo e($rec->status); ?></span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="p-3 bg-light rounded-3 text-secondary mb-3 small">
                💬 "<?php echo e($rec->message); ?>"
            </div>

            <?php if($rec->status === 'en_attente'): ?>
                <!-- Formulaire de traitement rapide pour l'enseignant -->
                <form action="<?php echo e(route('Reclamations.repondre', $rec->id)); ?>" method="POST" class="border-top pt-3">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Votre décision & réponse pédagogique</label>
                        <textarea name="reponse_professeur" class="form-control form-control-sm rounded-2" rows="2" placeholder="Entrez vos remarques (Ex: Note corrigée après vérification du barème...)" required></textarea>
                    </div>
                    <div class="d-flex gap-2 justify-content-end">
                        <button type="submit" name="status" value="rejete" class="btn btn-sm btn-outline-danger px-3 fw-bold rounded-2">❌ Rejeter</button>
                        <button type="submit" name="status" value="traite" class="btn btn-sm btn-success px-4 fw-bold rounded-2">✅ Valider & Corriger</button>
                    </div>
                </form>
            <?php else: ?>
                <div class="text-muted small">
                    🏁 <strong>Votre réponse historique :</strong> <?php echo e($rec->reponse_professeur); ?>

                </div>
            <?php endif; ?>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="card p-5 text-center text-muted border border-dashed rounded-3 bg-white">
            🎉 Boîte de réception vide ! Aucune réclamation en attente pour vos épreuves.
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\HP\Documents\gestion_examens\resources\views/Reclamations/repondre.blade.php ENDPATH**/ ?>