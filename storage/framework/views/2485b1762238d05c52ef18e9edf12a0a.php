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
            <?php echo e(__('Invoice List')); ?>

        </h2>
     <?php $__env->endSlot(); ?>
    <div class="py-12" style="background-color:rgb(174, 174, 174);">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 text-base" style="background-color:rgb(255, 236, 199);">
                    
                    <!-- Error Message Display -->
                    <?php if(session('error')): ?>
                        <div id="errorMessage" class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg flex items-center justify-between">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="font-medium"><?php echo e(session('error')); ?></span>
                            </div>
                            <button onclick="document.getElementById('errorMessage').style.display='none'" class="text-red-700 hover:text-red-900">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                </svg>
                            </button>
                        </div>
                    <?php endif; ?>

                    <!-- Success Message Display -->
            <?php if(session('success')): ?>
                        <div id="successMessage" class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg flex items-center justify-between">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="font-medium"><?php echo e(session('success')); ?></span>
                            </div>
                            <button onclick="document.getElementById('successMessage').style.display='none'" class="text-green-700 hover:text-green-900">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                </svg>
                            </button>
                </div>
            <?php endif; ?>
                    
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-xl font-semibold"><?php echo e(__('Invoice List')); ?></h3>
                        <div class="flex gap-4 items-center">
                            <!-- Search Form -->
                            <form class="flex items-center space-x-2" method="GET" action="/invoice" id="searchForm">
                                <div>
                                    <label for="search" class="block text-sm font-medium text-gray-700 mb-1"><?php echo e(__('Search')); ?></label>
                                    <div class="flex items-center">
                                        <input 
                                            type="text" 
                                            id="search" 
                                            name="search" 
                                            placeholder="<?php echo e(__('Invoice number, reservation ID, created by...')); ?>" 
                                            value="<?php echo e(request('search') ?? ''); ?>"
                                            class="border rounded px-2 py-1 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm"
                                            style="width: 350px;"
                                        >
                                        <button 
                                            type="submit" 
                                            class="ml-2 px-3 py-1 border border-gray-300 rounded bg-white hover:bg-gray-50 transition-colors shadow-sm"
                                            title="<?php echo e(__('Search')); ?>"
                                        >
                                            <svg class="h-4 w-4 text-gray-400 hover:text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                                <!-- Clear filters -->
                                <?php if(request('search')): ?>
                                    <div class="flex items-end">
                                        <a href="/invoice" class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 font-semibold text-sm">
                                            <?php echo e(__('Clear')); ?>

                                        </a>
                </div>
            <?php endif; ?>
                            </form>
                            <a href="<?php echo e(route('invoice.create')); ?>" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 font-semibold flex items-center gap-2" style="background-color:#2563eb;">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                    <span><?php echo e(__('Create New Invoice')); ?></span>
                </a>
                            <a href="<?php echo e(route('invoice.progression')); ?>" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 font-semibold flex items-center gap-2" style="background-color:#16a34a;">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" /></svg>
                                <span><?php echo e(__('Create Progression Payment')); ?></span>
                            </a>
                        </div>
            </div>
                    
                    <div class="w-full">
                        <table class="bg-white border border-gray-200 w-full text-sm">
                    <thead>
                        <tr>
                                    <th class="py-2 px-1 border-b text-sm font-medium w-20 text-center">
                                        <a href="<?php echo e(request()->fullUrlWithQuery(['sort_by' => 'invoice_number', 'sort_order' => $sortBy === 'invoice_number' && $sortOrder === 'asc' ? 'desc' : 'asc'])); ?>" 
                                           class="flex items-center justify-center gap-1 hover:text-blue-600 transition-colors">
                                            <span><?php echo e(__('Invoice Number')); ?></span>
                                            <div class="flex flex-col">
                                                <?php if($sortBy === 'invoice_number'): ?>
                                                    <?php if($sortOrder === 'asc'): ?>
                                                        <svg class="w-3 h-3 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 010 1.414z" clip-rule="evenodd"></path>
                                                        </svg>
                                                        <svg class="w-3 h-3 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                                        </svg>
                                                    <?php else: ?>
                                                        <svg class="w-3 h-3 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 010 1.414z" clip-rule="evenodd"></path>
                                                        </svg>
                                                        <svg class="w-3 h-3 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                                        </svg>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <svg class="w-3 h-3 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 010 1.414z" clip-rule="evenodd"></path>
                                                    </svg>
                                                    <svg class="w-3 h-3 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                                    </svg>
                                                <?php endif; ?>
                                            </div>
                                        </a>
                                    </th>
                                    <th class="py-2 px-1 border-b text-sm font-medium w-20 text-center"><?php echo e(__('Reservation ID')); ?></th>
                                    <th class="py-2 px-1 border-b text-sm font-medium w-24 text-center"><?php echo e(__('Customer Name')); ?></th>
                                    <th class="py-2 px-1 border-b text-sm font-medium w-16 text-center"><?php echo e(__('Pax')); ?></th>
                                    <th class="py-2 px-1 border-b text-sm font-medium w-20 text-center"><?php echo e(__('Total Price')); ?></th>
                                    <th class="py-2 px-1 border-b text-sm font-medium w-20 text-center"><?php echo e(__('Deposit')); ?></th>
                                                                         <th class="py-2 px-1 border-b text-sm font-medium w-20 text-center"><?php echo e(__('Balance')); ?></th>
                                     <th class="py-2 px-1 border-b text-sm font-medium w-24 text-center"><?php echo e(__('Progression Payment')); ?></th>
                                     <th class="py-2 px-1 border-b text-sm font-medium w-20 text-center"><?php echo e(__('Date')); ?></th>
                                     <th class="py-2 px-1 border-b text-sm font-medium w-20 text-center"><?php echo e(__('Created By')); ?></th>
                                    <th class="py-2 px-1 border-b text-sm font-medium w-32 text-center"><?php echo e(__('Actions')); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invoice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                                                                 <td class="py-2 px-1 border-b text-sm text-center">
                                             <div class="flex justify-center items-center">
                                                 <?php if($invoice->invoice): ?>
                                                     <?php if($invoice->invoice_type === 'Progression Payment'): ?>
                                                         <div class="flex items-center gap-1">
                                                             <span class="text-green-600 font-semibold"><?php echo e($invoice->invoice); ?></span>
                                                             <span class="px-1 py-0.5 text-xs bg-green-100 text-green-800 rounded-full">PROG</span>
                                                         </div>
                                                     <?php else: ?>
                                                         <span class="text-blue-600 font-semibold"><?php echo e($invoice->invoice); ?></span>
                                                     <?php endif; ?>
                                                 <?php else: ?>
                                                     <span class="text-blue-600 font-semibold">INV-<?php echo e(str_pad($invoice->id, 4, '0', STR_PAD_LEFT)); ?></span>
                                                 <?php endif; ?>
                                             </div>
                                         </td>
                                        <td class="py-2 px-1 border-b text-sm text-center">
                                            <div class="flex justify-center items-center">
                                                <?php if($invoice->reservation_id): ?>
                                    <a href="<?php echo e(route('reservation')); ?>#reservation-<?php echo e($invoice->reservation_id); ?>" class="text-blue-600 hover:underline"><?php echo e($invoice->reservation_id); ?></a>
                                                <?php else: ?>
                                                    <span class="text-gray-400">N/A</span>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td class="py-2 px-1 border-b text-sm text-center">
                                            <div class="flex justify-center items-center truncate" title="<?php echo e(optional(optional($invoice->reservation)->customer)->customer_name ?? 'N/A'); ?>">
                                                <?php echo e(optional(optional($invoice->reservation)->customer)->customer_name ?? 'N/A'); ?>

                                            </div>
                                        </td>
                                                                                 <td class="py-2 px-1 border-b text-sm text-center">
                                             <div class="flex justify-center items-center">
                                                 <?php if($invoice->invoice_type === 'Progression Payment'): ?>
                                                     <span class="text-gray-400">-</span>
                                                 <?php else: ?>
                                                     <?php echo e($invoice->pax ?? 'N/A'); ?>

                                                 <?php endif; ?>
                                             </div>
                                         </td>
                                         <td class="py-2 px-1 border-b text-sm text-center">
                                             <div class="flex justify-center items-center">
                                                 <?php if($invoice->invoice_type === 'Progression Payment'): ?>
                                                     <span class="text-gray-400">-</span>
                                                 <?php else: ?>
                                                     <?php echo e($invoice->total_price ? 'RM ' . number_format($invoice->total_price, 2) : 'N/A'); ?>

                                                 <?php endif; ?>
                                             </div>
                                         </td>
                                         <td class="py-2 px-1 border-b text-sm text-center">
                                             <div class="flex justify-center items-center">
                                                 <?php if($invoice->invoice_type === 'Progression Payment'): ?>
                                                     <span class="text-gray-400">-</span>
                                                 <?php else: ?>
                                                     <?php echo e($invoice->deposit ? 'RM ' . number_format($invoice->deposit, 2) : 'N/A'); ?>

                                                 <?php endif; ?>
                                             </div>
                                </td>
                                                                                                                              <td class="py-2 px-1 border-b text-sm text-center">
                                               <div class="flex justify-center items-center">
                                                   <?php if($invoice->invoice_type === 'Progression Payment'): ?>
                                                       <span class="text-gray-400">-</span>
                                                   <?php else: ?>
                                                       <?php
                                                           $progression = $progressionPayments[$invoice->reservation_id] ?? 0;
                                                           $balance = $invoice->total_price ? ($invoice->total_price - ($invoice->deposit + $progression)) : 0;
                                    ?>
                                                       <?php if($invoice->total_price): ?>
                                                           <?php if($balance == 0): ?>
                                                               <span class="text-green-600 font-semibold">RM <?php echo e(number_format($balance, 2)); ?></span>
                                                           <?php else: ?>
                                                               <span class="text-red-600 font-semibold">RM <?php echo e(number_format($balance, 2)); ?></span>
                                                           <?php endif; ?>
                                                       <?php else: ?>
                                                           <span class="text-gray-400">N/A</span>
                                                       <?php endif; ?>
                                                   <?php endif; ?>
                                               </div>
                                           </td>
                                                                                 <td class="py-2 px-1 border-b text-sm text-center">
                                             <div class="flex justify-center items-center">
                                                 <?php if($invoice->invoice_type === 'Progression Payment'): ?>
                                                     <span class="text-green-600 font-semibold">RM <?php echo e(number_format($invoice->progression_payment, 2)); ?></span>
                                                 <?php else: ?>
                                                     <span class="text-gray-400">-</span>
                                                 <?php endif; ?>
                                             </div>
                                         </td>
                                         <td class="py-2 px-1 border-b text-sm text-center">
                                             <div class="flex justify-center items-center">
                                                 <?php if($invoice->date): ?>
                                                     <?php echo e(\Carbon\Carbon::parse($invoice->date)->format('d/m/Y')); ?>

                                                 <?php else: ?>
                                                     <?php echo e(\Carbon\Carbon::parse($invoice->created_at)->format('d/m/Y')); ?>

                                                 <?php endif; ?>
                                             </div>
                                </td>
                                         <td class="py-2 px-1 border-b text-sm text-center">
                                             <div class="flex justify-center items-center truncate" title="<?php echo e(optional($invoice->creator)->name ?? 'N/A'); ?>">
                                                 <?php echo e(optional($invoice->creator)->name ?? 'N/A'); ?>

                                             </div>
                                </td>
                                                                                 <td class="py-2 px-1 border-b text-sm text-center">
                                             <div class="flex items-center justify-center space-x-2">
                                                 <?php if($invoice->invoice_type !== 'Progression Payment'): ?>
                                                     <a href="<?php echo e(route('invoice.pdf', $invoice->id)); ?>" title="Download PDF" class="inline-flex items-center justify-center p-1 text-red-600 hover:text-red-800 hover:bg-red-50 rounded transition-colors">
                                                         <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6v2H9V7z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 11h6v2H9v-2z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 15h6v2H9v-2z" />
                                        </svg>
                                    </a>
                                                 <?php endif; ?>
                                                <a href="<?php echo e(route('invoice.edit', $invoice->id)); ?>" class="inline-flex items-center px-2 py-1 bg-yellow-400 text-black rounded hover:bg-yellow-500 font-semibold text-xs" style="background-color:#facc15;">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M9 13l6-6m2 2l-6 6m-2 2h2v2h-2z" /></svg>
                                        <span><?php echo e(__('Edit')); ?></span>
                                    </a>
                                                <form action="<?php echo e(route('invoice.destroy', $invoice->id)); ?>" method="POST" class="inline" onsubmit="return confirm('<?php echo e(__('Are you sure you want to delete this invoice?')); ?>');">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                                    <button type="submit" class="inline-flex items-center px-2 py-1 bg-red-600 text-white rounded hover:bg-red-700 gap-1 font-semibold text-xs">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                            <span><?php echo e(__('Delete')); ?></span>
                                        </button>
                                    </form>
                                            </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                         <td colspan="11" class="py-4 text-center text-gray-500 text-sm"><?php echo e(__('No invoices found.')); ?></td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
        </div>
    </div>

<!-- Auto-hide messages -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-hide error message after 5 seconds
        const errorMessage = document.getElementById('errorMessage');
        if (errorMessage) {
            setTimeout(function() {
                errorMessage.style.display = 'none';
            }, 5000);
        }
        
        // Auto-hide success message after 5 seconds
        const successMessage = document.getElementById('successMessage');
        if (successMessage) {
            setTimeout(function() {
                successMessage.style.display = 'none';
            }, 5000);
        }
    });
</script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?> <?php /**PATH C:\laragon\www\FYP\resources\views/invoice.blade.php ENDPATH**/ ?>