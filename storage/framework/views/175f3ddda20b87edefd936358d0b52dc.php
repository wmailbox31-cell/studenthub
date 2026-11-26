<?php $__env->startSection('title','Edit student'); ?>
<?php $__env->startSection('content'); ?>
<div class="mx-auto max-w-3xl surface rounded-2xl border border-slate-200 bg-white p-7"><h1 class="text-2xl font-black">Edit student</h1>
<form method="POST" action="<?php echo e(route('students.update',$student)); ?>" enctype="multipart/form-data" class="mt-6 space-y-5"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?> <?php echo $__env->make('students._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><button class="rounded-lg bg-indigo-600 px-5 py-3 font-bold text-white">Update student</button></form></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\studenthub\resources\views/students/edit.blade.php ENDPATH**/ ?>