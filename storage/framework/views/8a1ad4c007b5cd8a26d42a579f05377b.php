<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', system-ui, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .container {
            width: 100%;
            max-width: 500px;
        }
        
        .card {
            background: white;
            border-radius: 10px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            text-align: center;
        }
        
        .success-icon {
            font-size: 48px;
            color: #28a745;
            margin-bottom: 20px;
        }
        
        h1 {
            color: #333;
            margin-bottom: 10px;
            font-size: 28px;
        }
        
        .welcome-text {
            color: #666;
            margin-bottom: 30px;
            font-size: 16px;
        }
        
        .user-info {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin: 25px 0;
            text-align: left;
        }
        
        .user-info p {
            margin: 10px 0;
            color: #555;
        }
        
        .user-info strong {
            color: #333;
            min-width: 80px;
            display: inline-block;
        }
        
        .btn-logout {
            background: #dc3545;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 20px;
        }
        
        .btn-logout:hover {
            background: #c82333;
        }
        
        .nav-links {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        
        .nav-links a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
            margin: 0 10px;
        }
        
        .nav-links a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="success-icon">
                ✓
            </div>
            
            <h1>Welcome, <?php echo e(auth()->user()->name); ?>!</h1>
            <p class="welcome-text">You have successfully logged in to your account.</p>
            
            <div class="user-info">
                <p><strong>Name:</strong> <?php echo e(auth()->user()->name); ?></p>
                <p><strong>Email:</strong> <?php echo e(auth()->user()->email); ?></p>
                <p><strong>Account Created:</strong> <?php echo e(auth()->user()->created_at->format('M d, Y')); ?></p>
                <p><strong>Status:</strong> ✅ Authenticated</p>
            </div>
            
            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn-logout">Logout</button>
            </form>
            
            <div class="nav-links">
                <a href="<?php echo e(url('/')); ?>">Home</a>
                <span>•</span>
                <a href="<?php echo e(route('login')); ?>">Login Page</a>
                <span>•</span>
                <a href="<?php echo e(route('register')); ?>">Register Page</a>
            </div>
        </div>
    </div>
</body>
</html><?php /**PATH C:\xampp2\htdocs\Laravel-Activity-4\resources\views/dashboard.blade.php ENDPATH**/ ?>