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
        <h2 class="page-title">
            Create Invoice
        </h2>
     <?php $__env->endSlot(); ?>
    <div class="py-12" style="background-color:rgb(174, 174, 174);">
        <div class="max-w-xl mx-auto bg-white p-6 rounded shadow">
        <!-- Invoice Form -->
        <form action="<?php echo e(route('invoice.store')); ?>" method="POST" id="invoice-create-form">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="form_type" value="invoice">
            <div class="mb-4" id="reservation-section">
                <label class="form-label">Reservation <span class="text-red-600">*</span></label>
                <div class="relative">
                    <input 
                        type="text" 
                        id="reservation-search" 
                        placeholder="Search by ID, customer name, or package type..." 
                        class="w-full border rounded px-3 py-2 pr-10 form-input focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        autocomplete="off"
                    >
                    <button 
                        type="button" 
                        id="clear-reservation" 
                        class="absolute right-2 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600 hidden"
                        title="Clear selection"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                    <input type="hidden" name="reservation_id" id="reservation_id" required>
                    <div id="reservation-dropdown" class="absolute z-50 w-full bg-white border border-gray-300 rounded-md shadow-lg max-h-60 overflow-y-auto custom-scrollbar hidden">
                        <!-- Options will be populated by JavaScript -->
                    </div>
                </div>
                <?php $__errorArgs = ['reservation_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-red-500 text-sm"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            
            <div class="mb-4" id="pax-section">
                <label class="form-label">Pax</label>
                <input type="number" name="pax" id="pax" class="w-full border rounded px-3 py-2 bg-gray-100 text-gray-500 form-input" value="<?php echo e(old('pax')); ?>" readonly>
            </div>
            <div class="mb-4" id="total-price-section">
                <label class="form-label">Total Price</label>
                <input type="number" step="0.01" name="total_price" id="total_price" class="w-full border rounded px-3 py-2 bg-gray-100 text-gray-500 form-input" value="<?php echo e(old('total_price')); ?>" readonly>
            </div>
            <div class="mb-4" id="deposit-section">
                <label class="form-label">Deposit <span class="text-red-600">*</span></label>
                <input type="number" step="0.01" name="deposit" class="w-full border rounded px-3 py-2 form-input" value="<?php echo e(old('deposit')); ?>" required />
                <?php $__errorArgs = ['deposit'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-red-500 text-sm"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            
            <div class="mb-4" id="date-section">
                <label class="form-label">Date <span class="text-red-600">*</span></label>
                <input type="text" name="date" id="date" class="w-full border rounded px-3 py-2 form-input" value="<?php echo e(old('date')); ?>" placeholder="dd/mm/yyyy" required />
                <?php $__errorArgs = ['date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-red-500 text-sm"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            
            <div class="flex justify-end gap-2">
                <a href="<?php echo e(route('invoice.index')); ?>" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 font-semibold button-text">Cancel</a>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 font-semibold button-text" style="background-color:#2563eb;">Create Invoice</button>
            </div>
        </form>
        </div>
    </div>
    
    <!-- Flatpickr CSS and JS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    
    <style>
        .searchable-dropdown {
            position: relative;
        }
        
        .searchable-dropdown input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        
        .dropdown-option:hover {
            background-color: #eff6ff;
        }
        
        .dropdown-option:last-child {
            border-bottom: none;
        }
        
        /* Custom scrollbar for dropdown */
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }
        
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 3px;
        }
        
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 3px;
        }
        
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<script>
    const reservations = <?php echo json_encode($reservations, 15, 512) ?>;
    
    document.addEventListener('DOMContentLoaded', function() {
        console.log('Page loaded');
        
        // Initialize Flatpickr for date picker
        flatpickr("#date", {
            dateFormat: "d/m/Y",
            allowInput: true,
            placeholder: "dd/mm/yyyy"
        });
        
        // Searchable dropdown elements
        const searchInput = document.getElementById('reservation-search');
        const dropdown = document.getElementById('reservation-dropdown');
        const hiddenInput = document.getElementById('reservation_id');
        const clearButton = document.getElementById('clear-reservation');
        const paxInput = document.getElementById('pax');
        const totalPriceInput = document.getElementById('total_price');
        
        // Form submit listener
        const form = document.getElementById('invoice-create-form');
        if (form) {
            form.addEventListener('submit', function(e) {
                if (!this.checkValidity()) {
                    e.preventDefault();
                    return;
                }
                
                const formData = new FormData(this);
                console.log('Form data to be submitted:');
                for (let [key, value] of formData.entries()) {
                    console.log(key + ': ' + value);
                }
            });
        }
        
                 // Show all reservations when input is focused
         searchInput.addEventListener('focus', function() {
             displayResults(reservations);
         });
         
         // Search functionality
         searchInput.addEventListener('input', function() {
             const searchTerm = this.value.toLowerCase();
             
             if (searchTerm.length === 0) {
                 // Show all reservations when search is empty
                 displayResults(reservations);
                 return;
             }
             
             const filteredReservations = reservations.filter(reservation => {
                 const id = reservation.id.toString();
                 const customerName = (reservation.customer ? reservation.customer.customer_name : '').toLowerCase();
                 const packageName = (reservation.package ? reservation.package.package_name : '').toLowerCase();
                 const packageType = (reservation.package ? reservation.package.package_type : '').toLowerCase();
                 const eventDate = new Date(reservation.event_date).toLocaleDateString('en-GB');
                 
                 return id.includes(searchTerm) || 
                        customerName.includes(searchTerm) || 
                        packageName.includes(searchTerm) || 
                        packageType.includes(searchTerm) ||
                        eventDate.includes(searchTerm);
             });
             
             displayResults(filteredReservations);
         });
        
        // Display search results
        function displayResults(results) {
            dropdown.innerHTML = '';
            
            if (results.length === 0) {
                dropdown.innerHTML = '<div class="px-3 py-2 text-gray-500 text-sm">No reservations found</div>';
                dropdown.classList.remove('hidden');
                return;
            }
            
            results.forEach(reservation => {
                const option = document.createElement('div');
                option.className = 'px-3 py-2 hover:bg-blue-50 cursor-pointer border-b border-gray-100 last:border-b-0';
                option.innerHTML = `
                    <div class="font-medium text-gray-900">
                        ID: ${reservation.id} - ${reservation.customer ? reservation.customer.customer_name : 'N/A'}
                    </div>
                    <div class="text-sm text-gray-600">
                        ${reservation.package ? reservation.package.package_name : 'N/A'} - ${new Date(reservation.event_date).toLocaleDateString('en-GB')}
                    </div>
                `;
                
                option.addEventListener('click', function() {
                    selectReservation(reservation);
                });
                
                dropdown.appendChild(option);
            });
            
            dropdown.classList.remove('hidden');
        }
        
        // Select reservation
        function selectReservation(reservation) {
            hiddenInput.value = reservation.id;
            searchInput.value = `${reservation.id} - ${reservation.customer ? reservation.customer.customer_name : 'N/A'} - ${reservation.package ? reservation.package.package_name : 'N/A'} - ${new Date(reservation.event_date).toLocaleDateString('en-GB')}`;
            clearButton.classList.remove('hidden');
            dropdown.classList.add('hidden');
            
            // Update pax and total price
            if (reservation.package) {
                paxInput.value = reservation.package.pax || '';
                
                let price = '';
                if (reservation.package.package_type === 'Reservation Hall') {
                    const date = new Date(reservation.event_date);
                    const day = date.getDay();
                    if (day === 0 || day === 6) {
                        price = reservation.package.price_weekend;
                    } else {
                        price = reservation.package.price_weekdays;
                    }
                } else if (reservation.package.discount && reservation.package.discount_price) {
                    price = reservation.package.discount_price;
                } else {
                    price = reservation.package.price;
                }
                totalPriceInput.value = price || '';
            } else {
                paxInput.value = '';
                totalPriceInput.value = '';
            }
        }
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!searchInput.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.classList.add('hidden');
            }
        });
        
        // Handle keyboard navigation
        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                dropdown.classList.add('hidden');
            }
        });
        
        // Clear selection when search input is cleared
        searchInput.addEventListener('input', function() {
            if (this.value === '') {
                hiddenInput.value = '';
                clearButton.classList.add('hidden');
            }
        });
        
        // Clear button functionality
        clearButton.addEventListener('click', function() {
            searchInput.value = '';
            hiddenInput.value = '';
            paxInput.value = '';
            totalPriceInput.value = '';
            clearButton.classList.add('hidden');
            dropdown.classList.add('hidden');
        });
        
        console.log('Searchable dropdown setup complete');
    });
</script> <?php /**PATH C:\laragon\www\FYP\resources\views/invoice-create.blade.php ENDPATH**/ ?>