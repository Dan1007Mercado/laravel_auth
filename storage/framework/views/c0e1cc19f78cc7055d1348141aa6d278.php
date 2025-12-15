<?php $__env->startSection('title', 'Home'); ?>
<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-body text-center py-5">
        <h3 class="card-title mb-3">Welcome to Laravel Form Demo</h3>
        <p class="card-text text-muted mb-4">
            This is a simple demonstration of Laravel routes, controllers, and form validation.
        </p>
        <div class="d-flex justify-content-center gap-3">
            <a href="<?php echo e(route('register.form')); ?>" class="btn btn-primary btn-lg">
                Go to Registration Form
            </a>
            <a href="https://laravel.com/docs" target="_blank" class="btn btn-outline-primary btn-lg">
                Laravel Docs
            </a>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp2\htdocs\Laravel-Activity-4\resources\views/welcome.blade.php ENDPATH**/ ?>