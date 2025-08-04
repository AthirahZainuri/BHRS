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
            Create Progression Payment
        </h2>
     <?php $__env->endSlot(); ?>
    <div class="py-12" style="background-color:rgb(174, 174, 174);">
        <div class="max-w-xl mx-auto bg-white p-6 rounded shadow">
        <form action="<?php echo e(route('invoice.store')); ?>" method="POST" id="progression-create-form">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="form_type" value="progression">
            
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
            
            <!-- Existing Invoice Information -->
            <div id="existing-invoice-info" class="mb-4 p-3 bg-blue-50 border border-blue-200 rounded-lg hidden">
                <h4 class="font-medium text-blue-900 mb-2">Existing Invoice Found</h4>
                <div class="text-sm text-blue-800">
                    <p><strong>Invoice Number:</strong> <span id="existing-invoice-number"></span></p>
                    <p><strong>Total Price:</strong> RM <span id="existing-total-price"></span></p>
                    <p><strong>Deposit Paid:</strong> RM <span id="existing-deposit"></span></p>
                    <p><strong>Current Balance:</strong> RM <span id="existing-balance"></span></p>
                    <p><strong>Progression Payments:</strong> <span id="existing-progression-count">0</span> payment(s)</p>
                </div>
            </div>
            
            <!-- Progression Payment fields -->
            <div class="mb-4" id="progression-payment-section">
                <label class="form-label">Progression Payment (RM) <span class="text-red-600">*</span></label>
                <input type="number" step="0.01" name="progression_payment" id="progression_payment" class="w-full border rounded px-3 py-2 form-input" value="<?php echo e(old('progression_payment')); ?>" required />
                <div id="balance-warning" class="mt-2 p-3 bg-red-100 border border-red-400 text-red-700 rounded-lg hidden">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="font-medium">Balance Exceeded!</span>
                    </div>
                    <p class="mt-1 text-sm">The remaining balance for this reservation is only <strong>RM <span id="remaining-balance">0.00</span></strong>. Please enter an amount that does not exceed the balance.</p>
                </div>
                <?php $__errorArgs = ['progression_payment'];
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
                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 font-semibold button-text" style="background-color:#16a34a;">Create Progression Payment</button>
            </div>
        </form>
        </div>
    </div>
    
    <!-- Flatpickr CSS and JS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    
    <style>
        .page-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 1rem;
        }
        
        .form-label {
            display: block;
            font-weight: 500;
            color: #374151;
            margin-bottom: 0.5rem;
        }
        
        .form-input {
            width: 100%;
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
            padding: 0.5rem 0.75rem;
            font-size: 0.875rem;
            transition: all 0.2s;
        }
        
        .form-input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        
        .button-text {
            font-size: 0.875rem;
        }
        
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }
        
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }
        
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 3px;
        }
        
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }
        
        .reservation-option {
            padding: 0.5rem 0.75rem;
            cursor: pointer;
            border-bottom: 1px solid #f3f4f6;
            transition: background-color 0.2s;
        }
        
        .reservation-option:hover {
            background-color: #f9fafb;
        }
        
        .reservation-option.selected {
            background-color: #dbeafe;
        }
        
        .reservation-option:last-child {
            border-bottom: none;
        }
    </style>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const reservations = <?php echo json_encode($reservations, 15, 512) ?>;
            const customers = <?php echo json_encode($customers, 15, 512) ?>;
            
            const reservationSearch = document.getElementById('reservation-search');
            const reservationDropdown = document.getElementById('reservation-dropdown');
            const reservationId = document.getElementById('reservation_id');
            const clearReservation = document.getElementById('clear-reservation');
            const progressionPaymentInput = document.getElementById('progression_payment');
            const balanceWarning = document.getElementById('balance-warning');
            const remainingBalanceSpan = document.getElementById('remaining-balance');
            
            let currentBalance = 0;
            
            // Initialize Flatpickr for date picker
            flatpickr("#date", {
                dateFormat: "d/m/Y",
                allowInput: true,
                placeholder: "dd/mm/yyyy"
            });
            
                         // Show all reservations when input is focused
             reservationSearch.addEventListener('focus', function() {
                 displayReservations(reservations);
             });
             
             // Reservation search functionality
             reservationSearch.addEventListener('input', function() {
                 const searchTerm = this.value.toLowerCase();
                 
                 if (searchTerm.length === 0) {
                     // Show all reservations when search is empty
                     displayReservations(reservations);
                     return;
                 }
                 
                 const filteredReservations = reservations.filter(reservation => {
                     const customerName = reservation.customer?.customer_name?.toLowerCase() || '';
                     const packageName = reservation.package?.package_name?.toLowerCase() || '';
                     const reservationId = reservation.id.toString();
                     
                     return customerName.includes(searchTerm) || 
                            packageName.includes(searchTerm) || 
                            reservationId.includes(searchTerm);
                 });
                 
                 displayReservations(filteredReservations);
             });
            
            function displayReservations(reservations) {
                reservationDropdown.innerHTML = '';
                
                if (reservations.length === 0) {
                    reservationDropdown.innerHTML = '<div class="px-3 py-2 text-gray-500 text-sm">No reservations found</div>';
                    reservationDropdown.classList.remove('hidden');
                    return;
                }
                
                reservations.forEach(reservation => {
                    const option = document.createElement('div');
                    option.className = 'reservation-option';
                    option.innerHTML = `
                        <div class="font-medium">ID: ${reservation.id}</div>
                        <div class="text-sm text-gray-600">Customer: ${reservation.customer?.customer_name || 'N/A'}</div>
                        <div class="text-sm text-gray-600">Package: ${reservation.package?.package_name || 'N/A'}</div>
                    `;
                    
                    option.addEventListener('click', function() {
                        selectReservation(reservation);
                    });
                    
                    reservationDropdown.appendChild(option);
                });
                
                reservationDropdown.classList.remove('hidden');
            }
            
                         function selectReservation(reservation) {
                 reservationId.value = reservation.id;
                 reservationSearch.value = `ID: ${reservation.id} - ${reservation.customer?.customer_name || 'N/A'} - ${reservation.package?.package_name || 'N/A'}`;
                 reservationDropdown.classList.add('hidden');
                 clearReservation.classList.remove('hidden');
                 
                 // Check for existing invoice for this reservation
                 checkExistingInvoice(reservation.id);
             }
             
             function checkExistingInvoice(reservationId) {
                 fetch(`/invoice/check-existing/${reservationId}`)
                     .then(response => response.json())
                     .then(data => {
                         const existingInfo = document.getElementById('existing-invoice-info');
                         
                         if (data.exists) {
                             document.getElementById('existing-invoice-number').textContent = data.invoice.invoice;
                             document.getElementById('existing-total-price').textContent = data.invoice.total_price ? data.invoice.total_price.toFixed(2) : '0.00';
                             document.getElementById('existing-deposit').textContent = data.invoice.deposit ? data.invoice.deposit.toFixed(2) : '0.00';
                             
                             // Calculate balance
                             const totalPrice = data.invoice.total_price || 0;
                             const deposit = data.invoice.deposit || 0;
                             const progressionPayments = data.progressionPayments.reduce((sum, payment) => sum + (payment.progression_payment || 0), 0);
                             const balance = totalPrice - deposit - progressionPayments;
                             
                             document.getElementById('existing-balance').textContent = balance.toFixed(2);
                             document.getElementById('existing-progression-count').textContent = data.progressionPayments.length;
                             
                             // Store current balance for validation
                             currentBalance = balance;
                             remainingBalanceSpan.textContent = balance.toFixed(2);
                             
                             existingInfo.classList.remove('hidden');
                         } else {
                             existingInfo.classList.add('hidden');
                             currentBalance = 0;
                         }
                     })
                     .catch(error => {
                         console.error('Error checking existing invoice:', error);
                     });
             }
            
                         clearReservation.addEventListener('click', function() {
                 reservationId.value = '';
                 reservationSearch.value = '';
                 this.classList.add('hidden');
                 document.getElementById('existing-invoice-info').classList.add('hidden');
                 reservationDropdown.classList.add('hidden');
             });
            
                         // Balance validation for progression payment input
             progressionPaymentInput.addEventListener('input', function() {
                 validateProgressionPayment();
             });
             
             // Form submission validation
             document.getElementById('progression-create-form').addEventListener('submit', function(e) {
                 if (!validateProgressionPayment()) {
                     e.preventDefault();
                     return false;
                 }
             });
             
             function validateProgressionPayment() {
                 const amount = parseFloat(progressionPaymentInput.value) || 0;
                 
                 if (currentBalance > 0 && amount > currentBalance) {
                     balanceWarning.classList.remove('hidden');
                     progressionPaymentInput.classList.add('border-red-500');
                     return false;
                 } else {
                     balanceWarning.classList.add('hidden');
                     progressionPaymentInput.classList.remove('border-red-500');
                     return true;
                 }
             }
             
             // Hide dropdown when clicking outside
             document.addEventListener('click', function(e) {
                 if (!reservationSearch.contains(e.target) && !reservationDropdown.contains(e.target)) {
                     reservationDropdown.classList.add('hidden');
                 }
             });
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
<?php endif; ?> <?php /**PATH C:\laragon\www\FYP\resources\views/invoice-progression.blade.php ENDPATH**/ ?>