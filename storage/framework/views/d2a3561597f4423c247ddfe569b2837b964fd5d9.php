


<?php $__env->startSection('page-title', 'Dashboard Admin | Walkot Farm'); ?>

<?php $__env->startSection('header-title'); ?>
    Selamat datang, <?php echo e(auth()->user()->name ?? 'Admin Panen'); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

    

    <div class="dashboard-content">

        

    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\Walkot-farm\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>