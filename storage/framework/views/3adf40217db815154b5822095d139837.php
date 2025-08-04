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
            <?php echo e(__('Reservation')); ?>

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
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-xl font-semibold"><?php echo e(__('Reservation List')); ?></h3>
                <div class="flex gap-4 items-center">
                                         <!-- Filter/Tag Area Start -->
                     <form class="flex items-center space-x-2" method="GET" action="/reservation" id="filterForm">
                                                   <!-- Search Input -->
                          <div>
                              <label for="search" class="block text-sm font-medium text-gray-700 mb-1"><?php echo e(__('Search')); ?></label>
                              <div class="flex items-center">
                                  <input 
                                      type="text" 
                                      id="search" 
                                      name="search" 
                                      placeholder="<?php echo e(__('Search ID, name, phone...')); ?>" 
                                      value="<?php echo e(request('search') ?? ''); ?>"
                                      class="border rounded px-2 py-1 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm"
                                      style="width: 200px;"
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
                         <div>
                             <label for="package_type" class="block text-sm font-medium text-gray-700 mb-1"><?php echo e(__('Package Type')); ?></label>
                             <select id="package_type" name="package_type" class="border rounded px-2 py-1 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm" onchange="document.getElementById('filterForm').submit()">
                                 <option value="" <?php echo e(request('package_type') == '' ? 'selected' : ''); ?>><?php echo e(__('All')); ?></option>
                                 <?php $__currentLoopData = $packageTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                     <option value="<?php echo e($type); ?>" <?php echo e(request('package_type') == $type ? 'selected' : ''); ?>><?php echo e($type); ?></option>
                                 <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                             </select>
                         </div>
                         <div>
                             <label for="pax" class="block text-sm font-medium text-gray-700 mb-1"><?php echo e(__('Pax')); ?></label>
                             <select id="pax" name="pax" class="border rounded px-2 py-1 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm" onchange="document.getElementById('filterForm').submit()">
                                 <option value="" <?php echo e(request('pax') == '' ? 'selected' : ''); ?>><?php echo e(__('All')); ?></option>
                                 <option value="100" <?php echo e(request('pax') == '100' ? 'selected' : ''); ?>>100</option>
                                 <option value="200" <?php echo e(request('pax') == '200' ? 'selected' : ''); ?>>200</option>
                                 <option value="300" <?php echo e(request('pax') == '300' ? 'selected' : ''); ?>>300</option>
                                 <option value="400" <?php echo e(request('pax') == '400' ? 'selected' : ''); ?>>400</option>
                                 <option value="500" <?php echo e(request('pax') == '500' ? 'selected' : ''); ?>>500</option>
                                 <option value="600" <?php echo e(request('pax') == '600' ? 'selected' : ''); ?>>600</option>
                                 <option value="700" <?php echo e(request('pax') == '700' ? 'selected' : ''); ?>>700</option>
                                 <option value="800" <?php echo e(request('pax') == '800' ? 'selected' : ''); ?>>800</option>
                                 <option value="900" <?php echo e(request('pax') == '900' ? 'selected' : ''); ?>>900</option>
                                 <option value="1000" <?php echo e(request('pax') == '1000' ? 'selected' : ''); ?>>1000</option>
                             </select>
                         </div>
                         <div>
                             <label for="status" class="block text-sm font-medium text-gray-700 mb-1"><?php echo e(__('Status')); ?></label>
                             <select id="status" name="status" class="border rounded px-2 py-1 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm" onchange="document.getElementById('filterForm').submit()">
                                 <option value="" <?php echo e(request('status') == '' ? 'selected' : ''); ?>><?php echo e(__('All')); ?></option>
                                 <option value="Pending" <?php echo e(request('status') == 'Pending' ? 'selected' : ''); ?>><?php echo e(__('Pending')); ?></option>
                                 <option value="Partially Paid" <?php echo e(request('status') == 'Partially Paid' ? 'selected' : ''); ?>><?php echo e(__('Partially Paid')); ?></option>
                                 <option value="Completed" <?php echo e(request('status') == 'Completed' ? 'selected' : ''); ?>><?php echo e(__('Completed')); ?></option>
                                 <option value="Cancelled" <?php echo e(request('status') == 'Cancelled' ? 'selected' : ''); ?>><?php echo e(__('Cancelled')); ?></option>
                             </select>
                                                   </div>
                         <!-- Clear filters -->
                         <?php if(request('search') || request('package_type') || request('pax') || request('status')): ?>
                             <div class="flex items-end">
                                 <a href="/reservation" class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 font-semibold text-sm">
                                     <?php echo e(__('Clear')); ?>

                                 </a>
                             </div>
                         <?php endif; ?>
                     </form>
                    <!-- Filter/Tag Area End -->
                    <a href="/reservation/create" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 font-semibold flex items-center gap-2" style="background-color:#2563eb;">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                        <span><?php echo e(__('Create New Reservation')); ?></span>
                    </a>
                </div>
            </div>
            <form id="reservationTableForm">
                <div class="w-full">
                    <table class="bg-white border border-gray-200 w-full text-sm">
                        <thead>
                            <tr>
                                <th class="py-2 px-1 border-b text-sm font-medium w-16"><?php echo e(__('ID')); ?></th>
                                <th class="py-2 px-1 border-b text-sm font-medium w-24"><?php echo e(__('Customer')); ?></th>
                                <th class="py-2 px-1 border-b text-sm font-medium w-20"><?php echo e(__('Phone')); ?></th>
                                <th class="py-2 px-1 border-b text-sm font-medium w-24"><?php echo e(__('Package')); ?></th>
                                <th class="py-2 px-1 border-b text-sm font-medium w-20"><?php echo e(__('Type')); ?></th>
                                <th class="py-2 px-1 border-b text-sm font-medium w-20"><?php echo e(__('Date')); ?></th>
                                <th class="py-2 px-1 border-b text-sm font-medium w-12"><?php echo e(__('Slot')); ?></th>
                                <th class="py-2 px-1 border-b text-sm font-medium w-16"><?php echo e(__('Start')); ?></th>
                                <th class="py-2 px-1 border-b text-sm font-medium w-16"><?php echo e(__('End')); ?></th>
                                <th class="py-2 px-1 border-b text-sm font-medium w-12"><?php echo e(__('Pax')); ?></th>
                                <th class="py-2 px-1 border-b text-sm font-medium w-20"><?php echo e(__('Guests')); ?></th>
                                <th class="py-2 px-1 border-b text-sm font-medium w-16"><?php echo e(__('Status')); ?></th>
                                <th class="py-2 px-1 border-b text-sm font-medium w-20"><?php echo e(__('Notes')); ?></th>
                                <th class="py-2 px-1 border-b text-sm font-medium w-16"><?php echo e(__('Edit')); ?></th>
                                <th class="py-2 px-1 border-b text-sm font-medium w-16"><?php echo e(__('Delete')); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $reservations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reservation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td class="py-2 px-1 border-b text-sm" style="padding-left:10px;"><?php echo e($reservation->id); ?></td>
                                    <td class="py-2 px-1 border-b text-sm truncate" style="text-align:center;" title="<?php echo e($reservation->customer->customer_name ?? '-'); ?>"><?php echo e($reservation->customer->customer_name ?? '-'); ?></td>
                                    <td class="py-2 px-1 border-b text-sm"><?php echo e($reservation->customer->phone_number ?? '-'); ?></td>
                                    <td class="py-2 px-1 border-b text-sm truncate" title="<?php echo e($reservation->package->package_name ?? '-'); ?>"><?php echo e($reservation->package->package_name ?? '-'); ?></td>
                                    <td class="py-2 px-1 border-b text-sm"><?php echo e($reservation->package->package_type ? __($reservation->package->package_type) : '-'); ?></td>
                                    <td class="py-2 px-1 border-b text-sm"><?php echo e(\Carbon\Carbon::parse($reservation->event_date)->format('d/m/Y')); ?></td>
                                    <td class="py-2 px-1 border-b text-sm"><?php echo e($reservation->slot ? __($reservation->slot) : '-'); ?></td>
                                    <td class="py-2 px-1 border-b text-sm"><?php echo e($reservation->event_start_time); ?></td>
                                    <td class="py-2 px-1 border-b text-sm"><?php echo e($reservation->event_end_time); ?></td>
                                    <td class="py-2 px-1 border-b text-sm"><?php echo e($reservation->package->pax ?? '-'); ?></td>
                                    <td class="py-2 px-1 border-b text-sm text-center"><?php echo e($reservation->number_of_guests); ?></td>
                                                                         <td class="py-2 px-1 border-b text-sm">
                                         <?php if($reservation->status): ?>
                                             <?php if($reservation->status === 'Pending'): ?>
                                                 <span class="px-2 py-1 text-sm rounded font-semibold bg-yellow-100 text-yellow-800"><?php echo e(__('Pending')); ?></span>
                                             <?php elseif($reservation->status === 'Partially Paid'): ?>
                                                 <span class="px-2 py-1 text-sm rounded font-semibold bg-blue-100 text-blue-800"><?php echo e(__('Partially Paid')); ?></span>
                                             <?php elseif($reservation->status === 'Completed'): ?>
                                                 <span class="px-2 py-1 text-sm rounded font-semibold bg-green-100 text-green-800"><?php echo e(__('Completed')); ?></span>
                                             <?php elseif($reservation->status === 'Cancelled'): ?>
                                                 <span class="px-2 py-1 text-sm rounded font-semibold bg-red-100 text-red-800"><?php echo e(__('Cancelled')); ?></span>
                                             <?php else: ?>
                                                 <span class="px-2 py-1 text-sm rounded font-semibold bg-gray-100 text-gray-800"><?php echo e(__($reservation->status)); ?></span>
                                             <?php endif; ?>
                                         <?php else: ?>
                                             <span class="text-gray-500">-</span>
                                         <?php endif; ?>
                                     </td>
                                    <td class="py-2 px-1 border-b text-sm truncate" title="<?php echo e($reservation->notes); ?>"><?php echo e($reservation->notes); ?></td>
                                                                                                          <td class="py-2 px-1 border-b text-center text-sm">
                                        <a href="/reservation/<?php echo e($reservation->id); ?>/edit" class="inline-flex items-center px-3 py-1 bg-yellow-400 text-black rounded hover:bg-yellow-500 font-semibold mr-2 text-sm" style="background-color:#facc15;">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M9 13l6-6m2 2l-6 6m-2 2h2v2h-2z" /></svg>
                                            <span><?php echo e(__('Edit')); ?></span>
                                        </a>
                                    </td>
                                                                         <td class="py-2 px-1 border-b text-center text-sm">
                                        <form action="/reservation/<?php echo e($reservation->id); ?>/delete" method="POST" class="inline" onsubmit="return confirm('<?php echo e(__('Are you sure you want to delete this reservation?')); ?>');">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="inline-flex items-center px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 gap-1 font-semibold text-sm">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                                <span><?php echo e(__('Delete')); ?></span>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="16" class="py-4 text-center text-gray-500 text-sm"><?php echo e(__('No reservations found.')); ?></td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </form>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Auto-hide error messages -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const errorMessage = document.getElementById('errorMessage');
            if (errorMessage) {
                setTimeout(function() {
                    errorMessage.style.display = 'none';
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
<?php endif; ?> <?php /**PATH C:\laragon\www\FYP\resources\views/reservation.blade.php ENDPATH**/ ?>