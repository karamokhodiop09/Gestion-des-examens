

<?php $__env->startSection('content'); ?>
<div class="container py-8" style="width: 100%; background-color: #f8f5f5;">
    
    <!-- En-tête minimaliste style Notion -->
    <div class="mb-2">
        <div class="fs-1 mb-2">📚</div>
        <h1 class="fw-bold tracking-tight text-dark mb-1" style="font-size: 2.5rem;">Gestion des Examens et des Devoirs</h1>
        <p class="text-muted">
            Bienvenue, <span class="fw-semibold text-dark"><?php echo e(Auth::user()->prenom); ?></span> &middot; 
            Statut : <span class="badge bg-light text-dark border px-2 py-1"><?php echo e(ucfirst(Auth::user()->role)); ?></span>
        </p>
    </div>

    <!-- Liens rapides / Raccourcis sous forme de mini-boutons textuels -->
    <div class="row g-3 mb-5 border-bottom pb-4">
        <div class="col-md-4">
            <div class="fw-bold fs-6 text-dark mb-1">📕 Matières</div>
            <a href="<?php echo e(route('Cours.index')); ?>" class="text-muted small text-primary text-decoration-none hover-dark">&plus; Ajouter ou consulter</a>
        </div>
        <div class="col-md-4">
            <div class="fw-bold fs-6 text-dark mb-1">📝 Examens & Épreuves</div>
            <?php if(Auth::user()->role === 'admin'): ?>
                <a href="<?php echo e(route('Exams.index')); ?>" class="text-muted small text-decoration-none">&rarr; Gérer la liste globale</a>
            <?php else: ?>
                <a href="#liste-examens" class="text-muted small text-decoration-none">&rarr; Accéder aux sessions</a>
            <?php endif; ?>
        </div>
        <div class="col-md-4">
            <div class="fw-bold fs-6 text-dark mb-1">📊 Résultats & Notes</div>
            <a href="<?php echo e(route('Etudiants.resultats')); ?>" class="text-muted small text-decoration-none">&rarr; Consulter le registre</a>
        </div>
    </div>

    <!-- SECTION PRINCIPALE : DEVOIRS ET RENDUS -->
    <div class="row g-4">
        
        <!-- Colonne Gauche : Liste des Examens disponibles -->
        <div id="liste-examens" class="col-lg-7">
            <h4 class="fw-bold text-dark mb-4 d-flex align-items-center">
                <span class="me-2">📌</span> <?php echo e(Auth::user()->role ===   'Etudiant' ? 'Tous les examens' : 'Examens disponibles'); ?>

            </h4>
            
            <div class="row g-3">
                <?php $__empty_1 = true; $__currentLoopData = $exams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $examItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="col-md-6">
                        <div class="card h-100 bg-white border rounded-3 p-3 shadow-sm hover-shadow transition">
                            <div class="card-body p-0 d-flex flex-col justify-content-between">
                                <div>
                                    <div class="text-muted small mb-1">⏱️ <?php echo e($examItem->duree); ?> min</div>
                                    <h5 class="fw-bold text-dark mb-3"><?php echo e($examItem->titre); ?></h5>
                                </div>
                                
                                <?php if(Auth::user()->role === 'etudiant'): ?>
                                    <a href="" class="btn btn-light border btn-sm w-100 fw-bold rounded-2 text-success">
                                        Commencer l'épreuve
                                    </a>
                                <?php else: ?>
                                    <button class="btn btn-light border btn-sm w-100 fw-bold rounded-2 text-muted" disabled>
                                        Aperçu Enseignant
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="col-12">
                        <div class="p-4 border rounded-3 bg-light text-center text-muted small">
                            Aucun examen n'est répertorié pour le moment.
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Bloc d'information contextuel en bas (Avis de rappel style Notion) -->
            <div class="mt-4 p-3 rounded-3 border-start border-4 border-success bg-light text-muted small">
                💡 <strong>Note globale :</strong> C'est ici que s'affichent vos épreuves récentes. Pour ajouter ou modifier des critères, veuillez utiliser les privilèges de votre compte.
            </div>
        </div>

        <!-- Colonne Droite : Statistiques & Graphique -->
        <div class="col-lg-5">
            <h4 class="fw-bold text-dark mb-4 d-flex align-items-center">
                <span class="me-2">📈</span> Données analytiques
            </h4>
            
            <div class="card border rounded-3 shadow-sm bg-white mb-4">
                <div class="card-header bg-success border-bottom fw-bold text-white text-center py-3">
                    Taux de Réussite par Filière
                </div>
                <div class="card-body p-3" style="position: relative; height:35vh; width:100%">
                    <canvas id="reussiteChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- SECTION SECONDAIRE : CLASSEMENT ET ETUDIANTS VALIDES -->
    <div class="row mt-5 pt-4 border-top d-print-none g-4">
        <!-- Colonne : Étudiants ayant Validé -->
        <div class="col-md-6">
            <div class="card border rounded-3 shadow-sm bg-white h-100">
                <div class="card-header bg-white border-bottom text-success fw-bold py-3">
                    ✅ Étudiants ayant Validé
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover align-middle mb-0 small">
                        <tbody class="table-group-divider-0">
                            <?php $__empty_1 = true; $__currentLoopData = $studentsValides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td class="ps-3 py-3">
                                        <span class="fw-bold text-dark text-uppercase"><?php echo e($student->name); ?></span> <?php echo e($student->prenom); ?>

                                    </td>
                                    <td><span class="badge bg-light text-dark border"><?php echo e($student->filiere->nom ?? 'Général'); ?></span></td>
                                    <td class="text-success fw-bold text-end pe-3"><?php echo e(number_format($student->moyenne_generale, 2)); ?> / 20</td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted small">Aucun étudiant n'a validé pour le moment.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Colonne : Étudiants Non Validés -->
        <div class="col-md-6">
            <div class="card border rounded-3 shadow-sm bg-white h-100">
                <div class="card-header bg-white border-bottom text-danger fw-bold py-3">
                    ❌ Étudiants Non Validés
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover align-middle mb-0 small">
                        <tbody class="table-group-divider-0">
                            <?php $__empty_1 = true; $__currentLoopData = $studentsNonValides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td class="ps-3 py-3">
                                        <span class="fw-bold text-dark text-uppercase"><?php echo e($student->name); ?></span> <?php echo e($student->prenom); ?>

                                    </td>
                                    <td><span class="badge bg-light text-dark border"><?php echo e($student->filiere->nom ?? 'Général'); ?></span></td>
                                    <td class="text-danger fw-bold text-end pe-3"><?php echo e(number_format($student->moyenne_generale, 2)); ?> / 20</td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted small">Aucun étudiant sur cette liste.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Quelques règles de style CSS légères pour parfaire le rendu épuré -->
<style>
    .hover-shadow:hover {
        transform: translateY(-2px);
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.08)!important;
    }
    .transition {
        transition: all 0.2s ease-in-out;
    }
    .table > :not(caption) > * > * {
        border-bottom-width: 1px;
        border-color: #f1f3f5;
    }
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\HP\Documents\gestion_examens\resources\views/dashboard.blade.php ENDPATH**/ ?>