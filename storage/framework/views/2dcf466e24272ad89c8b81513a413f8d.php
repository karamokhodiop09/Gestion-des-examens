

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <!-- ZONE MODIFIÉE : Alignement des boutons sur la même ligne -->
    <div class="d-flex justify-content-between align-items-center mb-4 d-print-none">
        <h2>Liste des Étudiants</h2>
        <div class="d-flex gap-2">
            <!-- Bouton Ajouter Étudiant (Ouvre le Modal) -->
            <button type="button" class="btn btn-success px-4 shadow-lg rounded-pill py-2 fw-bold" data-bs-toggle="modal" data-bs-target="#addStudentModal">
                ➕ Ajouter étudiant
            </button>
            <!-- Bouton Imprimer -->
            <button onclick="window.print()" class="btn btn-primary px-5 shadow-lg rounded-pill py-2 fw-bold"> 
                Imprimer la liste
            </button>
        </div>
    </div>

    <!-- Sélecteur de filière (Masqué à l'impression) -->
    <div class="card mb-4 shadow-sm border-0 bg-light d-print-none">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <label for="filiere_filter" class="form-label fw-bold text-secondary">Filtrer par Filière (Dynamique)</label>
                    <select id="filiere_filter" class="form-select">
                        <option value="">-- Toutes les filières --</option>
                        <?php $__currentLoopData = $filieres; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $filiere): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($filiere->id); ?>"><?php echo e($filiere->nom); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Alertes de succès ou d'erreur -->
    <?php if(session('success')): ?>
        <div class="alert alert-success d-print-none"><?php echo e(session('success')); ?></div>
    <?php endif; ?>
    <?php if($errors->any()): ?>
        <div class="alert alert-danger d-print-none">
            <ul class="mb-0">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- Tableau des résultats -->
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th width="5%">N°</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Filière</th>
                    </tr>
                </thead>
                <tbody id="students_table_body">
                    <?php $__empty_1 = true; $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($index + 1); ?></td>
                            <td class="text-uppercase fw-bold"><?php echo e($student->name); ?></td>
                            <td><?php echo e($student->prenom ?? 'Non renseigné'); ?></td>
                            <td><?php echo e($student->email); ?></td>
                            <td><?php echo e($student->telephone ?? 'Non renseigné'); ?></td>
                            <td>
                                <span class="badge bg-info text-dark">
                                    <?php echo e($student->filiere->nom ?? 'Sans filière'); ?>

                                </span>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr id="no_data_row">
                            <td colspan="6" class="text-center py-4 text-muted">Aucun étudiant inscrit.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- MODAL DE CRÉATION MANUELLE D'ÉTUDIANT      -->
<!-- ========================================== -->
<div class="modal fade" id="addStudentModal" tabindex="-1" aria-labelledby="addStudentModalLabel" aria-hidden="true">
    <div class="modal-content modal-dialog modal-dialog-centered" style="max-width: 500px; border-radius: 15px;">
        <div class="modal-header bg-white border-0 pt-4 px-4">
            <h5 class="modal-title fw-bold text-dark" id="addStudentModalLabel">Inscrire un étudiant manuellement</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="<?php echo e(route('notes.save_all')); ?>" method="POST" class="px-4 pb-4">
            <?php echo csrf_field(); ?>
            <div class="modal-body p-0">
                <div class="mb-3">
                    <label for="modal_prenom" class="form-label fw-bold small text-secondary">Prénom</label>
                    <input type="text" name="prenom" id="modal_prenom" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="modal_name" class="form-label fw-bold small text-secondary">Nom</label>
                    <input type="text" name="name" id="modal_name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="modal_email" class="form-label fw-bold small text-secondary">Adresse Email</label>
                    <input type="email" name="email" id="modal_email" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="modal_telephone" class="form-label fw-bold small text-secondary">Téléphone</label>
                    <input type="text" name="telephone" id="modal_telephone" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="modal_filiere_id" class="form-label fw-bold small text-secondary">Filière d'affectation</label>
                    <select name="filiere_id" id="modal_filiere_id" class="form-select" required>
                        <option value="">-- Choisir la filière --</option>
                        <?php $__currentLoopData = $filieres; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $filiere): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($filiere->id); ?>"><?php echo e($filiere->nom); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                
                <p class="text-muted small italic mb-0">💡 Un mot de passe provisoire par défaut <strong>(Passer123)</strong> sera affecté à ce compte.</p>
            </div>
            <div class="modal-footer border-0 p-0 pt-4 d-flex gap-2">
                <button type="button" class="btn btn-light border flex-grow-1 fw-bold" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-success flex-grow-1 fw-bold">Enregistrer l'étudiant</button>
            </div>
        </form>
    </div>
</div>

<!-- SCRIPT DE FILTRAGE DYNAMIQUE (AJAX) -->
<script>
document.getElementById('filiere_filter').addEventListener('change', function() {
    const filiereId = this.value;
    const tableBody = document.getElementById('students_table_body');
    
    fetch(`<?php echo e(route('api.students.filter')); ?>?filiere_id=${filiereId}`)
        .then(response => response.json())
        .then(data => {
            tableBody.innerHTML = '';

            if (data.length === 0) {
                tableBody.innerHTML = `<tr><td colspan="6" class="text-center py-4 text-muted">Aucun étudiant trouvé pour cette filière.</td></tr>`;
                return;
            }

            data.forEach((student, index) => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${index + 1}</td>
                    <td class="text-uppercase fw-bold">${student.name}</td>
                    <td>${student.prenom ? student.prenom : 'Non renseigné'}</td>
                    <td>${student.email}</td>
                    <td>${student.telephone ? student.telephone : 'Non renseigné'}</td>
                    <td>
                        <span class="badge bg-info text-dark">
                            ${student.filiere ? student.filiere.nom : 'Sans filière'}
                        </span>
                    </td>
                `;
                tableBody.appendChild(row);
            });
        })
        .catch(error => console.error('Erreur lors du filtrage:', error));
});
</script>

<style>
@media print {
    .navbar, .btn, .d-print-none, .modal { display: none !important; }
    body { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
}
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\HP\Documents\gestion_examens\resources\views/Exams/students_index.blade.php ENDPATH**/ ?>