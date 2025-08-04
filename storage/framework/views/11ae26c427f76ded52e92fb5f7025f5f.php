<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Banquet Hall Calendar System</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&family=Pacifico&family=Poppins:wght@700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', Arial, sans-serif;
            background: #f8fafc url('<?php echo e(asset('images/DSH background.jpg')); ?>') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .container {
            background: #fff;
            padding: 2.5rem 2rem;
            border-radius: 1rem;
            box-shadow: 0 4px 24px rgba(0,0,0,0.08);
            text-align: center;
        }
        .logo {
            max-width: 260px;
            margin-bottom: 2.5rem;
            display: block;
            margin-left: auto;
            margin-right: auto;
        }
        h1 {
            font-size: 2.7rem;
            margin-bottom: 2rem;
            color: #1a202c;
            font-family: 'Poppins', 'Segoe UI', Arial, sans-serif;
            letter-spacing: 1px;
        }
        .btn {
            background: #2563eb;
            color: #fff;
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 0.5rem;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s;
            text-decoration: none;
            display: inline-block;
        }
        .btn:hover {
            background: #1d4ed8;
        }
    </style>
</head>
<body>
    <div class="container">
        <img src="<?php echo e(asset('images/DSH logo.jpg')); ?>" alt="DSH Logo" class="logo">
        <h1>Banquet Hall Reservation System</h1>
        <a href="<?php echo e(route('login')); ?>" class="btn">Login</a>
    </div>
</body>
</html>
<?php /**PATH C:\laragon\www\FYP\resources\views/welcome.blade.php ENDPATH**/ ?>