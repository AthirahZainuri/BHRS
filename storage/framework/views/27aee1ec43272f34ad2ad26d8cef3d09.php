<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            <?php echo e(__('Edit Customer')); ?>

        </h2>
     <?php $__env->endSlot(); ?>
    <div class="py-8 flex justify-center bg-gray-50 min-h-screen" style="background-color:rgb(174, 174, 174);">
        <div class="w-full max-w-lg bg-white rounded-lg shadow-md p-6" style="height: 450px;">
            <form action="<?php echo e(route('customer.update', $customer->id)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <div class="mb-4">
                    <label class="block text-gray-700">Customer Name <span class="text-red-600">*</span></label>
                    <input type="text" name="customer_name" class="w-full border rounded px-3 py-2 mt-1" value="<?php echo e($customer->customer_name); ?>" required />
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700">Phone Number <span class="text-red-600">*</span></label>
                    <input type="text" name="phone_number" class="w-full border rounded px-3 py-2 mt-1" value="<?php echo e($customer->phone_number); ?>" required />
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700">Address</label>
                    <input type="text" name="address" class="w-full border rounded px-3 py-2 mt-1" value="<?php echo e($customer->address); ?>" />
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700">Occupation</label>
                    <input type="text" name="occupation" class="w-full border rounded px-3 py-2 mt-1" value="<?php echo e($customer->occupation); ?>" />
                </div>
                <div class="flex justify-end gap-2">
                    <a href="<?php echo e(route('customer.index')); ?>" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 font-semibold">Cancel</a>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 font-semibold" style="background-color:#2563eb;">Update</button>
                </div>
            </form>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?> <?php /**PATH C:\laragon\www\FYP\resources\views/customer-edit.blade.php ENDPATH**/ ?>