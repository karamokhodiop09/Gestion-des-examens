<?php $__env->startSection('content'); ?>
<section id="welcome" style="height: 58vh;">
<div class="text-center py-5" >
    <h1 style="font-weight: bold;font-size: 55px;">Bienvenue sur EduExam</h1>
    <p class="lead" style="font-size: 30px;">La plateforme simple pour gérer et passer vos examens en ligne.</p>
    <div class="mt-4">
        <a href="<?php echo e(route('login')); ?>" class="btn btn-primary btn-lg" >Commencer</a>
    </div>
</div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\HP\Documents\gestion_examens\resources\views/welcome.blade.php ENDPATH**/ ?>