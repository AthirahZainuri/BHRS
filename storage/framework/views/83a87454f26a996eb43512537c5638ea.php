<div id="edit-reservation-form-modal-content">
    <form action="<?php echo e(url('/reservation/' . $reservation->id . '/edit')); ?>" method="POST" class="space-y-4" id="editReservationForm">
        <input type="hidden" name="debug_form" value="1">
        <?php echo csrf_field(); ?>
        <div>
            <label class="block text-gray-700 mb-2">Customer <span class="text-red-600">*</span></label>
            <div class="relative">
                <input 
                    type="text" 
                    id="customerSearch" 
                    class="w-full border rounded px-3 py-2" 
                    placeholder="<?php echo e(__('Search customer by ID, name, or phone...')); ?>"
                    autocomplete="off"
                    required
                    data-initial-value="<?php echo e($reservation->customer->customer_name ?? ''); ?>"
                >
                <input type="hidden" name="customer_id" id="customer_id" value="<?php echo e($reservation->customer_id); ?>" required>
                <div id="customerDropdown" class="absolute z-50 w-full bg-white border border-gray-300 rounded-b-lg shadow-lg max-h-60 overflow-y-auto hidden">
                    <?php $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div 
                            class="customer-option px-3 py-2 hover:bg-gray-100 cursor-pointer border-b border-gray-100 last:border-b-0"
                            data-id="<?php echo e($customer->id); ?>"
                            data-name="<?php echo e($customer->customer_name); ?>"
                            data-phone="<?php echo e($customer->phone_number); ?>"
                            data-email="<?php echo e($customer->email); ?>"
                        >
                            <div class="font-medium"><?php echo e($customer->customer_name); ?></div>
                            <div class="text-sm text-gray-600">ID: <?php echo e($customer->id); ?> | Phone: <?php echo e($customer->phone_number); ?></div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
        
        <div>
            <label class="block text-gray-700 mb-2">Package <span class="text-red-600">*</span></label>
            <div class="relative">
                <input 
                    type="text" 
                    id="packageSearch" 
                    class="w-full border rounded px-3 py-2" 
                    placeholder="<?php echo e(__('Search package by ID, name, or type...')); ?>"
                    autocomplete="off"
                    required
                    data-initial-value="<?php echo e($reservation->package->package_name ?? ''); ?>"
                >
                <input type="hidden" name="package_id" id="package_id" value="<?php echo e($reservation->package_id); ?>" required>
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
        
        <div>
            <label class="block text-gray-700 mb-2">Event Date <span class="text-red-600">*</span></label>
            <input type="text" name="event_date" class="w-full border rounded px-3 py-2" required value="<?php echo e(\Carbon\Carbon::parse($reservation->event_date)->format('d/m/Y')); ?>" placeholder="dd/mm/yyyy" />
        </div>
        
        <div>
            <label class="block text-gray-700 mb-2">Slot <span class="text-red-600">*</span></label>
            <select name="slot" class="w-full border rounded px-3 py-2" required>
                <option value="">Select Slot</option>
                <option value="Day" <?php echo e($reservation->slot == 'Day' ? 'selected' : ''); ?>>Day</option>
                <option value="Night" <?php echo e($reservation->slot == 'Night' ? 'selected' : ''); ?>>Night</option>
            </select>
        </div>
        
        <div>
            <label class="block text-gray-700 mb-2">Start Time <span class="text-red-600">*</span></label>
            <input type="text" name="event_start_time" class="w-full border rounded px-3 py-2" required value="<?php echo e($reservation->event_start_time); ?>" />
        </div>
        
        <div>
            <label class="block text-gray-700 mb-2">End Time <span class="text-red-600">*</span></label>
            <input type="text" name="event_end_time" class="w-full border rounded px-3 py-2" required value="<?php echo e($reservation->event_end_time); ?>" />
        </div>
        
        <div>
            <label class="block text-gray-700 mb-2">Number of Guests <span class="text-red-600">*</span></label>
            <input type="number" name="number_of_guests" class="w-full border rounded px-3 py-2" required min="1" value="<?php echo e($reservation->number_of_guests); ?>" />
        </div>
        
        <div>
            <label class="block text-gray-700 mb-2">Notes</label>
            <textarea name="notes" class="w-full border rounded px-3 py-2" rows="3"><?php echo e($reservation->notes); ?></textarea>
        </div>
        
        <div class="flex justify-end gap-2">
            <a href="/reservation" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 font-semibold">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 font-semibold" style="background-color:#2563eb;">Update</button>
        </div>
    </form>
</div>

    <!-- Flatpickr CSS/JS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    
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
        
        .customer-option .highlight,
        .package-option .highlight {
            background-color: #fef3c7;
            font-weight: bold;
        }
    </style>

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

        // Set initial values
        if (customerSearch.dataset.initialValue) {
            const customer = <?php echo json_encode($reservation->customer, 15, 512) ?>;
            if (customer) {
                customerSearch.value = `${customer.customer_name} (${customer.phone_number})`;
            }
        }
        
        if (packageSearch.dataset.initialValue) {
            const package = <?php echo json_encode($reservation->package, 15, 512) ?>;
            if (package) {
                packageSearch.value = `${package.package_name} (${package.package_type}, Pax: ${package.pax})`;
            }
            }
        });
    </script><?php /**PATH C:\laragon\www\FYP\resources\views/partials/edit-reservation-form.blade.php ENDPATH**/ ?>