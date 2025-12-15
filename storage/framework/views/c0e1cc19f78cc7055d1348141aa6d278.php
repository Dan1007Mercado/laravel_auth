<?php $__env->startSection('title', 'Home'); ?>
<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="logo">
        <h1>🔐 Auth System</h1>
        <p>Simple Authentication Demo</p>
    </div>
    
    <div style="text-align: center; padding: 20px 0;">
        <h3 style="margin-bottom: 15px; color: #333;">Welcome!</h3>
        <p style="color: #666; margin-bottom: 25px;">
            This is a simple authentication system built with Laravel.
            Register a new account or login if you already have one.
        </p>
        
        <div style="display: flex; gap: 15px; justify-content: center;">
            <a href="<?php echo e(route('login')); ?>" style="text-decoration: none;">
                <button class="btn" style="width: auto; padding: 10px 25px;">
                    Login
                </button>
            </a>
            <a href="<?php echo e(route('register')); ?>" style="text-decoration: none;">
                <button class="btn" style="width: auto; padding: 10px 25px; background: #6c757d;">
                    Register
                </button>
            </a>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp2\htdocs\Laravel-Activity-4\resources\views/welcome.blade.php ENDPATH**/ ?>