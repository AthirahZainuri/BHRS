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
            <?php echo e(__('New Reservation')); ?>

        </h2>
     <?php $__env->endSlot(); ?>
    <div class="py-8 flex justify-center bg-gray-50 min-h-screen" style="background-color:rgb(174, 174, 174);">
        <div class="w-full max-w-md bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold mb-4"><?php echo e(__('Create New Reservation')); ?></h3>
            <form action="/reservation/create" method="POST" class="space-y-4">
                <?php echo csrf_field(); ?>
                <?php if($errors->any()): ?>
                    <div class="mb-4 text-red-600">
                        <ul>
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>
                <div>
                    <label class="block text-gray-700"><?php echo e(__('Customer')); ?> <span class="text-red-600">*</span></label>
                    <div class="relative">
                        <input 
                            type="text" 
                            id="customerSearch" 
                            class="w-full border rounded px-3 py-2 mt-1" 
                            placeholder="<?php echo e(__('Search customer by ID, name, or phone...')); ?>"
                            autocomplete="off"
                            required
                        >
                        <input type="hidden" name="customer_id" id="customer_id" value="<?php echo e(old('customer_id')); ?>" required>
                        <div id="customerDropdown" class="absolute z-50 w-full bg-white border border-gray-300 rounded-b-lg shadow-lg max-h-60 overflow-y-auto hidden">
                            <?php $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div 
                                    class="customer-option px-3 py-2 hover:bg-gray-100 cursor-pointer border-b border-gray-100 last:border-b-0"
                                    data-id="<?php echo e($customer->id); ?>"
                                    data-name="<?php echo e($customer->customer_name); ?>"
                                    data-phone="<?php echo e($customer->phone_number); ?>"
                                >
                                    <div class="font-medium"><?php echo e($customer->customer_name); ?></div>
                                    <div class="text-sm text-gray-600">ID: <?php echo e($customer->id); ?> | Phone: <?php echo e($customer->phone_number); ?></div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>
                <div>
                    <label class="block text-gray-700"><?php echo e(__('Package')); ?> <span class="text-red-600">*</span></label>
                    <div class="relative">
                        <input 
                            type="text" 
                            id="packageSearch" 
                            class="w-full border rounded px-3 py-2 mt-1" 
                            placeholder="<?php echo e(__('Search package by ID, name, or type...')); ?>"
                            autocomplete="off"
                            required
                        >
                        <input type="hidden" name="package_id" id="package_id" value="<?php echo e(old('package_id')); ?>" required>
                        <div id="packageDropdown" class="absolute z-50 w-full bg-white border border-gray-300 rounded-b-lg shadow-lg max-h-60 overflow-y-auto hidden">
                            <?php $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $package): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div 
                                    class="package-option px-3 py-2 hover:bg-gray-100 cursor-pointer border-b border-gray-100 last:border-b-0"
                                    data-id="<?php echo e($package->id); ?>"
                                    data-name="<?php echo e($package->package_name); ?>"
                                    data-type="<?php echo e($package->package_type); ?>"
                                    data-pax="<?php echo e($package->pax); ?>"
                                >
                                    <div class="font-medium"><?php echo e($package->package_name); ?></div>
                                    <div class="text-sm text-gray-600">ID: <?php echo e($package->id); ?> | Type: <?php echo e($package->package_type); ?> | Pax: <?php echo e($package->pax); ?></div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>
                <?php
                    $date = old('event_date', request('date'));
                    if ($date && preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
                        // Convert from yyyy-mm-dd to dd/mm/yyyy
                        $dateParts = explode('-', $date);
                        $date = $dateParts[2] . '/' . $dateParts[1] . '/' . $dateParts[0];
                    }
                ?>
                <div>
                    <label class="block text-gray-700"><?php echo e(__('Event Date')); ?> <span class="text-red-600">*</span></label>
                    <input type="text" name="event_date" class="w-full border rounded px-3 py-2 mt-1" required value="<?php echo e($date); ?>" placeholder="dd/mm/yyyy" />
                </div>
                <div>
                    <label class="block text-gray-700"><?php echo e(__('Slot')); ?> <span class="text-red-600">*</span></label>
                    <select name="slot" class="w-full border rounded px-3 py-2 mt-1" required>
                        <option value=""><?php echo e(__('Select Slot')); ?></option>
                        <option value="Day" <?php echo e(old('slot') == 'Day' ? 'selected' : ''); ?>><?php echo e(__('Day')); ?></option>
                        <option value="Night" <?php echo e(old('slot') == 'Night' ? 'selected' : ''); ?>><?php echo e(__('Night')); ?></option>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-700"><?php echo e(__('Start Time')); ?> <span class="text-red-600">*</span></label>
                    <input type="text" name="event_start_time" class="w-full border rounded px-3 py-2 mt-1" required value="<?php echo e(old('event_start_time', request('start'))); ?>" />
                </div>
                <div>
                    <label class="block text-gray-700"><?php echo e(__('End Time')); ?> <span class="text-red-600">*</span></label>
                    <input type="text" name="event_end_time" class="w-full border rounded px-3 py-2 mt-1" required value="<?php echo e(old('event_end_time')); ?>" />
                </div>
                <div>
                    <label class="block text-gray-700"><?php echo e(__('Number of Guests')); ?> <span class="text-red-600">*</span></label>
                    <input type="number" name="number_of_guests" class="w-full border rounded px-3 py-2 mt-1" required min="1" value="<?php echo e(old('number_of_guests')); ?>" />
                </div>
                <div>
                    <label class="block text-gray-700"><?php echo e(__('Notes')); ?></label>
                    <textarea name="notes" class="w-full border rounded px-3 py-2 mt-1"><?php echo e(old('notes')); ?></textarea>
                </div>
                <div class="flex justify-end gap-2">
                    <a href="/reservation" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 font-semibold"><?php echo e(__('Cancel')); ?></a>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 font-semibold" style="background-color:#2563eb;"><?php echo e(__('Create')); ?></button>
                </div>
            </form>
        </div>
    </div>
    <!-- Flatpickr CSS/JS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    
    <style>
        .customer-option:hover,
        .package-option:hover,
        .customer-option.selected,
        .package-option.selected {
            background-color: #f3f4f6 !important;
        }
        
        #customerDropdown,
        #packageDropdown {
            border-top: none;
            border-radius: 0 0 0.5rem 0.5rem;
        }
        
        .customer-option,
        .package-option {
            transition: background-color 0.15s ease-in-out;
        }
        
        /* Highlight matching text */
        .customer-option .highlight,
        .package-option .highlight {
            background-color: #fef3c7;
            font-weight: bold;
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize Flatpickr
            flatpickr('input[name=event_date]', {
                dateFormat: 'd/m/Y',
                allowInput: true
            });
            flatpickr('input[name=event_start_time]', {
                enableTime: true,
                noCalendar: true,
                dateFormat: 'h:i K',
                time_24hr: false
            });
            flatpickr('input[name=event_end_time]', {
                enableTime: true,
                noCalendar: true,
                dateFormat: 'h:i K',
                time_24hr: false
            });

            // Searchable Customer Dropdown
            const customerSearch = document.getElementById('customerSearch');
            const customerDropdown = document.getElementById('customerDropdown');
            const customerIdInput = document.getElementById('customer_id');
            const customerOptions = document.querySelectorAll('.customer-option');

            // Show dropdown when input is focused
            customerSearch.addEventListener('focus', function() {
                customerDropdown.classList.remove('hidden');
            });

            // Filter options based on search input
            customerSearch.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                let hasVisibleOptions = false;

                customerOptions.forEach(option => {
                    const id = option.dataset.id;
                    const name = option.dataset.name;
                    const phone = option.dataset.phone;
                    
                    if (id.includes(searchTerm) || name.toLowerCase().includes(searchTerm) || phone.includes(searchTerm)) {
                        option.style.display = 'block';
                        hasVisibleOptions = true;
                        
                        // Highlight matching text
                        const nameDiv = option.querySelector('div:first-child');
                        const detailsDiv = option.querySelector('div:last-child');
                        
                        if (searchTerm) {
                            // Highlight name
                            const highlightedName = name.replace(new RegExp(`(${searchTerm})`, 'gi'), '<span class="highlight">$1</span>');
                            nameDiv.innerHTML = highlightedName;
                            
                            // Highlight details
                            const highlightedDetails = detailsDiv.textContent.replace(new RegExp(`(${searchTerm})`, 'gi'), '<span class="highlight">$1</span>');
                            detailsDiv.innerHTML = highlightedDetails;
                        } else {
                            nameDiv.textContent = name;
                            detailsDiv.textContent = `ID: ${id} | Phone: ${phone}`;
                        }
                    } else {
                        option.style.display = 'none';
                    }
                });

                if (hasVisibleOptions) {
                    customerDropdown.classList.remove('hidden');
                } else {
                    customerDropdown.classList.add('hidden');
                }
            });

            // Handle option selection
            customerOptions.forEach(option => {
                option.addEventListener('click', function() {
                    const id = this.dataset.id;
                    const name = this.dataset.name;
                    const phone = this.dataset.phone;
                    
                    customerSearch.value = `${name} (${phone})`;
                    customerIdInput.value = id;
                    customerDropdown.classList.add('hidden');
                });
            });

            // Hide dropdown when clicking outside
            document.addEventListener('click', function(e) {
                if (!customerSearch.contains(e.target) && !customerDropdown.contains(e.target)) {
                    customerDropdown.classList.add('hidden');
                }
            });

            // Keyboard navigation for customer dropdown
            customerSearch.addEventListener('keydown', function(e) {
                const visibleOptions = Array.from(customerOptions).filter(option => option.style.display !== 'none');
                const currentIndex = visibleOptions.findIndex(option => option.classList.contains('selected'));
                
                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    const nextIndex = currentIndex < visibleOptions.length - 1 ? currentIndex + 1 : 0;
                    visibleOptions.forEach(option => option.classList.remove('selected'));
                    if (visibleOptions[nextIndex]) {
                        visibleOptions[nextIndex].classList.add('selected');
                        visibleOptions[nextIndex].scrollIntoView({ block: 'nearest' });
                    }
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    const prevIndex = currentIndex > 0 ? currentIndex - 1 : visibleOptions.length - 1;
                    visibleOptions.forEach(option => option.classList.remove('selected'));
                    if (visibleOptions[prevIndex]) {
                        visibleOptions[prevIndex].classList.add('selected');
                        visibleOptions[prevIndex].scrollIntoView({ block: 'nearest' });
                    }
                } else if (e.key === 'Enter') {
                    e.preventDefault();
                    const selectedOption = visibleOptions.find(option => option.classList.contains('selected'));
                    if (selectedOption) {
                        selectedOption.click();
                    }
                } else if (e.key === 'Escape') {
                    customerDropdown.classList.add('hidden');
                }
            });

            // Searchable Package Dropdown
            const packageSearch = document.getElementById('packageSearch');
            const packageDropdown = document.getElementById('packageDropdown');
            const packageIdInput = document.getElementById('package_id');
            const packageOptions = document.querySelectorAll('.package-option');

            // Show dropdown when input is focused
            packageSearch.addEventListener('focus', function() {
                packageDropdown.classList.remove('hidden');
            });

            // Filter options based on search input
            packageSearch.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                let hasVisibleOptions = false;

                packageOptions.forEach(option => {
                    const id = option.dataset.id;
                    const name = option.dataset.name;
                    const type = option.dataset.type;
                    
                    if (id.includes(searchTerm) || name.toLowerCase().includes(searchTerm) || type.toLowerCase().includes(searchTerm)) {
                        option.style.display = 'block';
                        hasVisibleOptions = true;
                        
                        // Highlight matching text
                        const nameDiv = option.querySelector('div:first-child');
                        const detailsDiv = option.querySelector('div:last-child');
                        
                        if (searchTerm) {
                            // Highlight name
                            const highlightedName = name.replace(new RegExp(`(${searchTerm})`, 'gi'), '<span class="highlight">$1</span>');
                            nameDiv.innerHTML = highlightedName;
                            
                            // Highlight details
                            const highlightedDetails = detailsDiv.textContent.replace(new RegExp(`(${searchTerm})`, 'gi'), '<span class="highlight">$1</span>');
                            detailsDiv.innerHTML = highlightedDetails;
                        } else {
                            nameDiv.textContent = name;
                            detailsDiv.textContent = `ID: ${id} | Type: ${type} | Pax: ${option.dataset.pax}`;
                        }
                    } else {
                        option.style.display = 'none';
                    }
                });

                if (hasVisibleOptions) {
                    packageDropdown.classList.remove('hidden');
                } else {
                    packageDropdown.classList.add('hidden');
                }
            });

            // Handle option selection
            packageOptions.forEach(option => {
                option.addEventListener('click', function() {
                    const id = this.dataset.id;
                    const name = this.dataset.name;
                    const type = this.dataset.type;
                    const pax = this.dataset.pax;
                    
                    packageSearch.value = `${name} (${type}, Pax: ${pax})`;
                    packageIdInput.value = id;
                    packageDropdown.classList.add('hidden');
                });
            });

            // Hide dropdown when clicking outside
            document.addEventListener('click', function(e) {
                if (!packageSearch.contains(e.target) && !packageDropdown.contains(e.target)) {
                    packageDropdown.classList.add('hidden');
                }
            });

            // Keyboard navigation for package dropdown
            packageSearch.addEventListener('keydown', function(e) {
                const visibleOptions = Array.from(packageOptions).filter(option => option.style.display !== 'none');
                const currentIndex = visibleOptions.findIndex(option => option.classList.contains('selected'));
                
                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    const nextIndex = currentIndex < visibleOptions.length - 1 ? currentIndex + 1 : 0;
                    visibleOptions.forEach(option => option.classList.remove('selected'));
                    if (visibleOptions[nextIndex]) {
                        visibleOptions[nextIndex].classList.add('selected');
                        visibleOptions[nextIndex].scrollIntoView({ block: 'nearest' });
                    }
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    const prevIndex = currentIndex > 0 ? currentIndex - 1 : visibleOptions.length - 1;
                    visibleOptions.forEach(option => option.classList.remove('selected'));
                    if (visibleOptions[prevIndex]) {
                        visibleOptions[prevIndex].classList.add('selected');
                        visibleOptions[prevIndex].scrollIntoView({ block: 'nearest' });
                    }
                } else if (e.key === 'Enter') {
                    e.preventDefault();
                    const selectedOption = visibleOptions.find(option => option.classList.contains('selected'));
                    if (selectedOption) {
                        selectedOption.click();
                    }
                } else if (e.key === 'Escape') {
                    packageDropdown.classList.add('hidden');
                }
            });

            // Set initial values if old input exists
            <?php if(old('customer_id')): ?>
                <?php $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if(old('customer_id') == $customer->id): ?>
                        customerSearch.value = '<?php echo e($customer->customer_name); ?> (<?php echo e($customer->phone_number); ?>)';
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>

            <?php if(old('package_id')): ?>
                <?php $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $package): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if(old('package_id') == $package->id): ?>
                        packageSearch.value = '<?php echo e($package->package_name); ?> (<?php echo e($package->package_type); ?>, Pax: <?php echo e($package->pax); ?>)';
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>

            // Pre-fill slot and time based on URL parameters
            const urlParams = new URLSearchParams(window.location.search);
            const slotParam = urlParams.get('slot');
            const timeParam = urlParams.get('time');
            
            if (slotParam) {
                const slotSelect = document.querySelector('select[name="slot"]');
                if (slotSelect) {
                    // Convert 'day' to 'Day' and 'night' to 'Night' to match form options
                    const slotValue = slotParam.charAt(0).toUpperCase() + slotParam.slice(1);
                    slotSelect.value = slotValue;
                }
            }
            
            if (timeParam) {
                const startTimeInput = document.querySelector('input[name="event_start_time"]');
                const endTimeInput = document.querySelector('input[name="event_end_time"]');
                
                if (startTimeInput && endTimeInput) {
                    // Parse the time range (e.g., "8:00 AM - 4:00 PM")
                    const timeRange = decodeURIComponent(timeParam);
                    const times = timeRange.split(' - ');
                    
                    if (times.length === 2) {
                        startTimeInput.value = times[0].trim();
                        endTimeInput.value = times[1].trim();
                    }
                }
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
<?php endif; ?> <?php /**PATH C:\laragon\www\FYP\resources\views/new-reservation.blade.php ENDPATH**/ ?>