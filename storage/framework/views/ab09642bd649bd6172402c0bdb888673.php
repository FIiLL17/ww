<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Cars</title>
</head>
<body>



<?php $__env->startSection('title', 'Cars list'); ?>

<?php $__env->startSection('content'); ?>

<div class="d-flex justify-content-between mb-3">
    <h2>Cars</h2>
    <a href="<?php echo e(route('cars.create')); ?>" class="btn btn-success">
        ➕ Add Car
    </a>
</div>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>Brand</th>
            <th>Model</th>
            <th>Year</th>
            <th>Price</th>
            <th width="180">Actions</th>
        </tr>
    </thead>

    <tbody>
    <?php $__currentLoopData = $cars; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $car): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td><?php echo e($car->brand); ?></td>
            <td><?php echo e($car->model); ?></td>
            <td><?php echo e($car->year); ?></td>
            <td><?php echo e($car->price); ?> ₽</td>
            <td>
                <a href="<?php echo e(route('cars.edit', $car)); ?>" class="btn btn-primary btn-sm">
                    ✏ Edit
                </a>

                <form action="<?php echo e(route('cars.destroy', $car)); ?>"
                      method="POST"
                      class="d-inline">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>

                    <button class="btn btn-danger btn-sm"
                            onclick="return confirm('Delete car?')">
                        🗑 Delete
                    </button>
                </form>
            </td>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
</table>

<?php $__env->stopSection(); ?>


</body>
</html>

<?php echo $__env->make('layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\0\OSPanel\domains\cars_crud\resources\views/cars/index.blade.php ENDPATH**/ ?>