<!doctype html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'StudentHub'); ?> · StudentHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        const savedTheme = document.cookie.split('; ').find(row => row.startsWith('studenthub_theme='))?.split('=')[1];
        if (savedTheme === 'dark' || (!savedTheme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        }
        function toggleTheme() {
            const dark = document.documentElement.classList.toggle('dark');
            document.cookie = `studenthub_theme=${dark ? 'dark' : 'light'}; Path=/; Max-Age=31536000; SameSite=Lax`;
        }
    </script>
    <style>
        body { font-family: ui-sans-serif, system-ui, sans-serif; }
        .dark body { background:#0b1220; color:#e5e7eb; }
        .dark .surface { background:#111c2e; border-color:#263449; }
        .dark input,.dark select,.dark textarea { background:#0b1220; color:#e5e7eb; border-color:#334155; }
    </style>
</head>
<body class="min-h-full bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-slate-100">
<nav class="border-b border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4">
        <a href="<?php echo e(route('home')); ?>" class="text-xl font-black tracking-tight text-indigo-600">StudentHub</a>
        <div class="flex items-center gap-4 text-sm font-medium">
            <a href="<?php echo e(route('home')); ?>" class="hover:text-indigo-600">Home</a>
            <a href="<?php echo e(route('about')); ?>" class="hover:text-indigo-600">About</a>
            <?php if(auth()->guard()->check()): ?>
                <a href="<?php echo e(route('students.index')); ?>" class="hover:text-indigo-600">Students</a>
                <a href="<?php echo e(route('dashboard')); ?>" class="hover:text-indigo-600">Dashboard</a>
                <?php if(auth()->user()->isAdmin()): ?>
                    <a href="<?php echo e(route('courses.index')); ?>" class="hover:text-indigo-600">Courses</a>
                <?php endif; ?>
                <span class="hidden text-slate-500 sm:inline"><?php echo e(auth()->user()->name); ?></span>
                <form method="POST" action="<?php echo e(route('logout')); ?>"><?php echo csrf_field(); ?>
                    <button class="rounded-lg bg-slate-900 px-3 py-2 text-white dark:bg-indigo-600">Logout</button>
                </form>
            <?php else: ?>
                <a href="<?php echo e(route('login')); ?>">Login</a>
                <a href="<?php echo e(route('register')); ?>" class="rounded-lg bg-indigo-600 px-3 py-2 text-white">Register</a>
            <?php endif; ?>
            <button onclick="toggleTheme()" class="rounded-lg border px-3 py-2" aria-label="Toggle theme">☼ / ☾</button>
        </div>
    </div>
</nav>
<main class="mx-auto max-w-7xl px-4 py-8">
    <?php if(session('success')): ?>
        <div class="mb-5 rounded-lg border border-emerald-200 bg-emerald-50 p-3 text-emerald-800"><?php echo e(session('success')); ?></div>
    <?php endif; ?>
    <?php if($errors->any()): ?>
        <div class="mb-5 rounded-lg border border-red-200 bg-red-50 p-3 text-red-800">
            <ul class="list-inside list-disc"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
        </div>
    <?php endif; ?>
    <?php echo $__env->yieldContent('content'); ?>
</main>
<footer class="mt-12 border-t border-slate-200 py-6 text-center text-sm text-slate-500 dark:border-slate-800">
    © <?php echo e(date('Y')); ?> StudentHub · University Student Records
</footer>
</body>
</html>
<?php /**PATH C:\studenthub\resources\views/layouts/app.blade.php ENDPATH**/ ?>