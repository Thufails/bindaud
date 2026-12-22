
<?php $__env->startSection('title', 'Input Target/Realisasi'); ?>

<?php $__env->startSection('content'); ?>
<h4>✍️ Input Target / Realisasi</h4>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-3">
        <label class="form-label">Entitas</label>
        <select name="kd_entitas" class="form-select" onchange="this.form.submit()">
            <?php $__currentLoopData = $daftarEntitas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($e->kd_entitas); ?>" <?php if($kdEntitas == $e->kd_entitas): echo 'selected'; endif; ?>>
                    {{ $e->kd_
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/bindaud/resources/views/target/index.blade.php ENDPATH**/ ?>