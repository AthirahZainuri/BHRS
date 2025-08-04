<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

        <title><?php echo e(config('app.name', 'Laravel')); ?></title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@400;500;600;700;800;900&family=Figtree:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <!-- Scripts -->
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    </head>
    <body class="font-body antialiased bg-elegant-gradient">
        <div class="min-h-screen bg-elegant-50">
            <?php echo $__env->make('layouts.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <!-- Page Heading -->
            <?php if(isset($header)): ?>
                <header class="bg-white border-b border-elegant-200 shadow-soft">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        <h1 class="page-title text-elegant-800">
                            <?php echo e($header); ?>

                        </h1>
                    </div>
                </header>
            <?php endif; ?>

            <!-- Page Content -->
            <main class="animate-fade-in">
                <?php if(session('success') || session('error')): ?>
                    <div class="flex justify-center w-full mt-6">
                        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 4000)" x-show="show" 
                             x-transition:enter="transition ease-out duration-300" 
                             x-transition:enter-start="opacity-0 -translate-y-4" 
                             x-transition:enter-end="opacity-100 translate-y-0" 
                             x-transition:leave="transition ease-in duration-200" 
                             x-transition:leave-start="opacity-100" 
                             x-transition:leave-end="opacity-0" 
                             class="bg-white border border-elegant-200 rounded-xl shadow-elegant px-6 py-4 max-w-md">
                            <div class="flex items-center space-x-3">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-check-circle text-gold-600 text-lg"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-elegant-800">
                                        <?php echo e(session('success') ?? session('error')); ?>

                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                <?php echo e($slot); ?>

            </main>
        </div>
    </body>
</html>
<?php /**PATH C:\laragon\www\FYP\resources\views/layouts/app.blade.php ENDPATH**/ ?>