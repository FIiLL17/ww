<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Add Car</title>
</head>
<body>



<?php $__env->startSection('title', 'Add Car'); ?>

<?php $__env->startSection('content'); ?>

<h2>Add Car</h2>

<form action="<?php echo e(route('cars.store')); ?>" method="POST" class="mt-3">
    <?php echo csrf_field(); ?>

    <div class="mb-3">
        <label class="form-label">Brand</label>
        <input type="text" name="brand" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Model</label>
        <input type="text" name="model" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Year</label>
        <input type="number" name="year" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Price</label>
        <input type="number" name="price" class="form-control">
    </div>

    <button class="btn btn-success">Save</button>
    <a href="<?php echo e(route('cars.index')); ?>" class="btn btn-secondary">Back</a>
</form>

<?php $__env->stopSection(); ?>


</body>
</html>

<?php echo $__env->make('layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\0\OSPanel\domains\cars_crud\resources\views/cars/create.blade.php ENDPATH**/ ?>