<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artee Fabrics & Home - Admin Panel</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .container {
            background: white;
            border-radius: 10px;
            padding: 40px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            max-width: 600px;
        }
        h1 {
            color: #333;
            margin-bottom: 20px;
        }
        p {
            color: #666;
            line-height: 1.6;
            margin-bottom: 20px;
        }
        .links {
            margin: 30px 0;
        }
        .links a {
            display: inline-block;
            margin: 10px;
            padding: 12px 24px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s;
        }
        .links a:hover {
            background: #764ba2;
        }
        .status {
            background: #e8f5e8;
            border: 1px solid #4caf50;
            color: #2e7d32;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .note {
            background: #fff3cd;
            border: 1px solid #ffc107;
            color: #856404;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🎉 Laravel Backend is Running!</h1>
        
        <div class="status">
            ✅ <strong>Server Status:</strong> Active on <?php echo e(request()->getHost()); ?>:<?php echo e($_SERVER['SERVER_PORT'] ?? '8000'); ?>

        </div>

        <p>Welcome to the <strong>Artee Fabrics & Home</strong> administration panel.</p>
        
        <div class="note">
            <strong>Note:</strong> Database tables are not yet set up. This is a temporary welcome page.
        </div>

        <div class="links">
            <a href="/login">Admin Login</a>
            <a href="/api">API Endpoints</a>
            <a href="<?php echo e(config('app.frontend_url', 'http://localhost:3002')); ?>" target="_blank">View Frontend</a>
        </div>

        <p>
            <strong>Environment:</strong> <?php echo e(config('app.env')); ?><br>
            <strong>Laravel Version:</strong> <?php echo e(app()->version()); ?><br>
            <strong>PHP Version:</strong> <?php echo e(phpversion()); ?><br>
            <strong>Current Time:</strong> <?php echo e(now()->format('Y-m-d H:i:s')); ?>

        </p>

        <p style="font-size: 12px; color: #888; margin-top: 40px;">
            To set up the full application, please import the database and configure the environment properly.
        </p>
    </div>
</body>
</html><?php /**PATH D:\Deepanjan-client\wetransfer_artee-website_2026-02-04_1412\admin-arteefabrics (1)\admin-arteefabrics\resources\views/welcome.blade.php ENDPATH**/ ?>