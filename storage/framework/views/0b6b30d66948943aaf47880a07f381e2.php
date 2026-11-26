<?php $__env->startSection('title', 'Home'); ?>
<?php $__env->startSection('content'); ?>
<section class="rounded-3xl bg-gradient-to-br from-indigo-700 to-violet-600 px-8 py-16 text-white shadow-xl md:px-16">
    <p class="mb-3 font-semibold uppercase tracking-[.2em] text-indigo-200">University department platform</p>
    <h1 class="max-w-3xl text-4xl font-black leading-tight md:text-6xl">Student records, organised and secure.</h1>
    <p class="mt-5 max-w-2xl text-lg text-indigo-100">Manage student profiles, courses and academic records from one simple workspace.</p>
    <div class="mt-8 flex flex-wrap gap-3">
        <?php if(auth()->guard()->check()): ?> <a href="<?php echo e(route('students.index')); ?>" class="rounded-xl bg-white px-5 py-3 font-bold text-indigo-700">Browse students</a>
        <?php else: ?> <a href="<?php echo e(route('register')); ?>" class="rounded-xl bg-white px-5 py-3 font-bold text-indigo-700">Create account</a><a href="<?php echo e(route('login')); ?>" class="rounded-xl border border-white/50 px-5 py-3 font-bold">Sign in</a> <?php endif; ?>
    </div>
</section>
<div class="mt-10 grid gap-5 md:grid-cols-3">
    <?php $__currentLoopData = [['Student records','Search and view student profiles.'],['Course management','Keep courses and enrolments organised.'],['Secure access','Role-based access and protected API writes.']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$heading,$body]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <article class="surface rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"><h2 class="text-lg font-bold"><?php echo e($heading); ?></h2><p class="mt-2 text-slate-500"><?php echo e($body); ?></p></article>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\studenthub\resources\views/home.blade.php ENDPATH**/ ?>