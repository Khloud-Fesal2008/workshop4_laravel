
<?php $__env->startSection('content'); ?>
    <h1>Product Details</h1>
    <div class="card">
        <div class="card-body">
            <h5 class="card-title"><?php echo e($product->name); ?></h5>
            <p class="card-text"><?php echo e($product->description); ?></p>
            <p class="card-text"><strong>Price:</strong> $<?php echo e($product->price); ?></p>
            <p class="card-text"><strong>Quantity:</strong> <?php echo e($product->quantity); ?></p>

            <a href="<?php echo e(route('products.edit', $product->id)); ?>" class="btn btn-warning">Edit</a>

            <form action="<?php echo e(route('products.destroy', $product->id)); ?>" method="POST" style="display:inline;">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Lab2_PC23\Desktop\laravel\resources\views/products/show.blade.php ENDPATH**/ ?>