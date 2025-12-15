<?php $__env->startSection('title', 'Registration Successful'); ?>
<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-body text-center py-5">
        <div class="mb-4">
            <div class="text-success mb-3" style="font-size: 4rem;">
                ✓
            </div>
            <h2 class="card-title">Registration Successful!</h2>
            <p class="text-muted">Thank you for registering. Here are your details:</p>
        </div>

        <div class="card mx-auto" style="max-width: 400px;">
            <div class="card-body">
                <table class="table table-borderless">
                    <tbody>
                        <tr>
                            <th class="text-end">Name:</th>
                            <td class="text-start"><?php echo e($name); ?></td>
                        </tr>
                        <tr>
                            <th class="text-end">Email:</th>
                            <td class="text-start"><?php echo e($email); ?></td>
                        </tr>
                        <tr>
                            <th class="text-end">Age:</th>
                            <td class="text-start"><?php echo e($age); ?></td>
                        </tr>
                        <tr>
                            <th class="text-end">Bio:</th>
                            <td class="text-start"><?php echo e($bio); ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4">
            <div class="d-flex justify-content-center gap-3">
                <a href="<?php echo e(route('register.form')); ?>" class="btn btn-outline-primary">
                    Register Another User
                </a>
                <a href="<?php echo e(url('/')); ?>" class="btn btn-primary">
                    Back to Home
                </a>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp2\htdocs\Laravel-Activity-4\resources\views/success.blade.php ENDPATH**/ ?>