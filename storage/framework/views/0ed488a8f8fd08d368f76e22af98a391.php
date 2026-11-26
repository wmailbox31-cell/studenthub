<?php $__env->startSection('title', 'About'); ?>
<?php $__env->startSection('content'); ?>
<div class="surface rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
    <h1 class="text-3xl font-black">About StudentHub</h1>
    <p class="mt-4 max-w-3xl leading-8 text-slate-600 dark:text-slate-300">StudentHub is a student records management system for a university department. Staff can search student records, organise students by course and securely maintain student profiles.</p>
    <h2 class="mt-8 text-xl font-bold">Access levels</h2>
    <ul class="mt-3 list-inside list-disc space-y-2 text-slate-600 dark:text-slate-300">
        <li>Standard users can view and search student records.</li>
        <li>Administrators can create, update, archive and restore student records and manage courses.</li>
        <li>External systems can read student data through the public API; write operations require a Sanctum token.</li>
    </ul>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\studenthub\resources\views/about.blade.php ENDPATH**/ ?>