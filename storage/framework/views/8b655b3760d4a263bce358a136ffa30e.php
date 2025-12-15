

<?php $__env->startSection('title', 'Login'); ?>
<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="logo">
        <h1>🔐 Login</h1>
        <p>Access your account</p>
    </div>
    
    <?php if($errors->any()): ?>
        <div class="alert alert-error">
            Invalid email or password.
        </div>
    <?php endif; ?>
    
    <form method="POST" action="<?php echo e(route('login')); ?>">
        <?php echo csrf_field(); ?>
        
        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" value="<?php echo e(old('email')); ?>" 
                   placeholder="Enter your email" required>
        </div>
        
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" 
                   placeholder="Enter your password" required>
        </div>
        
        <button type="submit" class="btn">Login</button>
    </form>
    
    <div class="links">
        Don't have an account? <a href="<?php echo e(route('register')); ?>">Register here</a>
        <br><br>
        <a href="<?php echo e(url('/')); ?>">← Back to Home</a>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp2\htdocs\Laravel-Activity-4\resources\views/auth/login.blade.php ENDPATH**/ ?>