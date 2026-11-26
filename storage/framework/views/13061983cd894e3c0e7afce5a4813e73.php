<?php $__env->startSection('title','Dashboard'); ?>
<?php $__env->startSection('content'); ?>
<div class="flex flex-wrap items-center justify-between gap-3"><div><h1 class="text-3xl font-black">Dashboard</h1><p class="mt-1 text-slate-500">Overview of your department records.</p></div><a href="<?php echo e(route('students.index')); ?>" class="rounded-lg bg-indigo-600 px-4 py-2 font-semibold text-white">View students</a></div>
<div class="mt-7 grid gap-4 sm:grid-cols-3">
<?php $__currentLoopData = [['Students',$studentCount],['Courses',$courseCount],['Users',$userCount]]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label,$value]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<div class="surface rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"><p class="text-sm text-slate-500"><?php echo e($label); ?></p><p class="mt-2 text-4xl font-black"><?php echo e(number_format($value)); ?></p></div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<div class="surface mt-8 rounded-2xl border border-slate-200 bg-white p-6"><h2 class="text-xl font-bold">Recently added students</h2><div class="mt-4 space-y-3"><?php $__empty_1 = true; $__currentLoopData = $recentStudents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><a href="<?php echo e(route('students.show',$student)); ?>" class="flex justify-between border-b pb-3 text-sm"><span><?php echo e($student->full_name); ?></span><span class="text-slate-500"><?php echo e($student->registration_number); ?></span></a><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><p class="text-slate-500">No students yet.</p><?php endif; ?></div></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\studenthub\resources\views/dashboard.blade.php ENDPATH**/ ?>