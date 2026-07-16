

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4 d-print-none">
        <h2  class="fw-bold text-center fs-1 text-uppercase">Liste des Résultats</h2>
        <div>
            <button onclick="window.print()" class="btn btn-primary shadow-sm">Imprimer / PDF</button>
            <span class="badge bg-secondary p-2 ms-2">Filière : <?php echo e($user->filiere->nom ?? 'Général'); ?></span>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th width="5%">N°</th>
                        <th>Matière / Cours</th>
                        <th>Examen</th>
                        <th>Note Finale</th>
                        <th>Mention</th>
                        <th>Décision</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $exams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $exam): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            // Récupération de la note chargée par la relation directe
                            $studentAnswer = $exam->answers->first();
                            $noteSur20 = $studentAnswer ? $studentAnswer->note : null;

                            // Calcul des mentions conditionnelles
                            if ($noteSur20 !== null) {
                                if ($noteSur20 >= 16) { $mention = 'Très Bien'; $mentionClass = 'bg-success text-white'; }
                                elseif ($noteSur20 >= 14) { $mention = 'Bien'; $mentionClass = 'bg-info text-dark'; }
                                elseif ($noteSur20 >= 12) { $mention = 'Assez Bien'; $mentionClass = 'bg-warning text-dark'; }
                                elseif ($noteSur20 >= 10) { $mention = 'Passable'; $mentionClass = 'bg-light text-dark border'; }
                                else { $mention = 'Insuffisant'; $mentionClass = 'bg-danger text-white'; }

                                $decision = $noteSur20 >= 10 ? 'Admis' : 'Ajourné';
                                $decisionClass = $noteSur20 >= 10 ? 'text-success fw-bold' : 'text-danger fw-bold';
                            } else {
                                $mention = 'En attente'; $mentionClass = 'bg-secondary text-white';
                                $decision = 'Non délibéré'; $decisionClass = 'text-muted italic';
                            }
                        ?>

                        <tr>
                            <td><?php echo e($index + 1); ?></td>
                            <td><strong><?php echo e($exam->cours->nom ?? 'Matière'); ?></strong></td>
                            <td><?php echo e($exam->titre); ?></td>
                            <td>
                                <?php if($noteSur20 !== null): ?>
                                    <span class="fs-5 fw-bold"><?php echo e(number_format($noteSur20, 2)); ?></span> <span class="text-muted">/ 20</span>
                                <?php else: ?>
                                    <span class="text-muted small">Pas encore noté</span>
                                <?php endif; ?>
                            </td>
                            <td><span class="badge <?php echo e($mentionClass); ?>"><?php echo e($mention); ?></span></td>
                            <td class="<?php echo e($decisionClass); ?>"><?php echo e($decision); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Aucun examen n'est programmé pour votre filière.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\HP\Documents\gestion_examens\resources\views/Etudiants/resultats.blade.php ENDPATH**/ ?>