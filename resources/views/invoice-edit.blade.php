<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit {{ $invoice->invoice_type === 'Progression Payment' ? 'Progression Payment' : 'Invoice' }}
        </h2>
    </x-slot>
    <div class="py-12" style="background-color:rgb(174, 174, 174);">
        <div class="max-w-xl mx-auto bg-white p-6 rounded shadow">
        <form action="{{ route('invoice.update', $invoice->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <!-- Invoice Type Indicator -->
            <div class="mb-4 p-3 bg-gray-100 rounded">
                <div class="flex items-center gap-2">
                    @if($invoice->invoice_type === 'Progression Payment')
                        <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold">PROG</span>
                        <span class="text-sm font-medium">Progression Payment</span>
                    @else
                        <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-semibold">INV</span>
                        <span class="text-sm font-medium">Regular Invoice</span>
                    @endif
                </div>
            </div>
            
            <div class="mb-4" id="reservation-section">
                <label class="block mb-1 font-semibold">Reservation <span class="text-red-600">*</span></label>
                <select name="reservation_id" class="w-full border rounded px-3 py-2" required>
                    <option value="">Select Reservation</option>
                    @foreach($reservations as $reservation)
                        <option value="{{ $reservation->id }}" {{ old('reservation_id', $invoice->reservation_id) == $reservation->id ? 'selected' : '' }}>
                            {{ $reservation->id }} - {{ $reservation->customer ? $reservation->customer->customer_name : '' }}
                        </option>
                    @endforeach
                </select>
                @error('reservation_id')<div class="text-red-500 text-sm">{{ $message }}</div>@enderror
            </div>
            
            @if($invoice->invoice_type === 'Progression Payment')
                <!-- Progression Payment Fields -->
                <div class="mb-4" id="progression-payment-section">
                    <label class="block mb-1 font-semibold">Progression Payment Amount <span class="text-red-600">*</span></label>
                    <input type="number" step="0.01" name="progression_payment" id="progression_payment" class="w-full border rounded px-3 py-2" value="{{ old('progression_payment', $invoice->progression_payment) }}" required>
                    <div id="balance-warning" class="mt-2 p-3 bg-red-100 border border-red-400 text-red-700 rounded-lg hidden">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="font-medium">Balance Exceeded!</span>
                        </div>
                        <p class="mt-1 text-sm">The remaining balance for this reservation is only <strong>RM <span id="remaining-balance">0.00</span></strong>. Please enter an amount that does not exceed the balance.</p>
                    </div>
                    @error('progression_payment')<div class="text-red-500 text-sm">{{ $message }}</div>@enderror
                </div>
                
                <div class="mb-4" id="date-section">
                    <label class="block mb-1 font-semibold">Payment Date <span class="text-red-600">*</span></label>
                    <input type="text" name="date" id="date" class="w-full border rounded px-3 py-2" value="{{ old('date', $invoice->date ? \Carbon\Carbon::parse($invoice->date)->format('d/m/Y') : '') }}" placeholder="dd/mm/yyyy" required>
                    @error('date')<div class="text-red-500 text-sm">{{ $message }}</div>@enderror
                </div>
            @else
                <!-- Regular Invoice Fields -->
                <div class="mb-4" id="deposit-section">
                    <label class="block mb-1 font-semibold">Deposit <span class="text-red-600">*</span></label>
                    <input type="number" step="0.01" name="deposit" class="w-full border rounded px-3 py-2" value="{{ old('deposit', $invoice->deposit) }}" required>
                    @error('deposit')<div class="text-red-500 text-sm">{{ $message }}</div>@enderror
                </div>
                
                <div class="mb-4" id="date-section">
                    <label class="block mb-1 font-semibold">Deposit Date <span class="text-red-600">*</span></label>
                    <input type="text" name="date" id="date" class="w-full border rounded px-3 py-2" value="{{ old('date', $invoice->date ? \Carbon\Carbon::parse($invoice->date)->format('d/m/Y') : '') }}" placeholder="dd/mm/yyyy" required>
                    @error('date')<div class="text-red-500 text-sm">{{ $message }}</div>@enderror
                </div>
                
                <div class="mb-4" id="pax-section">
                    <label class="block mb-1 font-semibold">Pax</label>
                    <input type="number" name="pax" id="pax" class="w-full border rounded px-3 py-2 bg-gray-100 text-gray-500" value="{{ old('pax', $invoice->pax) }}" readonly>
                </div>
                
                <div class="mb-4" id="total-price-section">
                    <label class="block mb-1 font-semibold">Total Price</label>
                    <input type="number" step="0.01" name="total_price" id="total_price" class="w-full border rounded px-3 py-2 bg-gray-100 text-gray-500" value="{{ old('total_price', $invoice->total_price) }}" readonly>
                </div>
            @endif
            
            <div class="flex justify-end gap-2">
                <a href="{{ route('invoice.index') }}" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 font-semibold">Cancel</a>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 font-semibold" style="background-color:#2563eb;">Update</button>
            </div>
        </form>
        </div>
    </div>
    
    <!-- Flatpickr CSS and JS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
</x-app-layout>
<script>
    const reservations = @json($reservations);
    const invoiceType = @json($invoice->invoice_type);
    const currentInvoice = @json($invoice);
    
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize Flatpickr for date picker
        flatpickr("#date", {
            dateFormat: "d/m/Y",
            allowInput: true,
            placeholder: "dd/mm/yyyy"
        });
        
        // Balance validation variables
        let currentBalance = 0;
        let originalProgressionAmount = 0;
        
        // Get elements for balance validation
        const progressionPaymentInput = document.getElementById('progression_payment');
        const balanceWarning = document.getElementById('balance-warning');
        const remainingBalanceSpan = document.getElementById('remaining-balance');
        
        // If this is a progression payment, load the current balance
        if (invoiceType === 'Progression Payment') {
            originalProgressionAmount = parseFloat(currentInvoice.progression_payment) || 0;
            loadCurrentBalance();
        }
        
        // Balance validation for progression payment input
        if (progressionPaymentInput) {
            progressionPaymentInput.addEventListener('input', function() {
                validateProgressionPayment();
            });
            
            // Form submission validation
            document.querySelector('form').addEventListener('submit', function(e) {
                if (!validateProgressionPayment()) {
                    e.preventDefault();
                    return false;
                }
            });
        }
        
        function loadCurrentBalance() {
            if (currentInvoice.reservation_id) {
                fetch(`/invoice/check-existing/${currentInvoice.reservation_id}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.exists) {
                            const totalPrice = data.invoice.total_price || 0;
                            const deposit = data.invoice.deposit || 0;
                            const progressionPayments = data.progressionPayments.reduce((sum, payment) => {
                                // Exclude the current progression payment being edited
                                if (payment.id !== currentInvoice.id) {
                                    return sum + (payment.progression_payment || 0);
                                }
                                return sum;
                            }, 0);
                            
                            currentBalance = totalPrice - deposit - progressionPayments;
                            remainingBalanceSpan.textContent = currentBalance.toFixed(2);
                        }
                    })
                    .catch(error => {
                        console.error('Error loading current balance:', error);
                    });
            }
        }
        
        function validateProgressionPayment() {
            if (!progressionPaymentInput) return true;
            
            const amount = parseFloat(progressionPaymentInput.value) || 0;
            const adjustedBalance = currentBalance + originalProgressionAmount; // Add back the original amount
            
            if (adjustedBalance > 0 && amount > adjustedBalance) {
                balanceWarning.classList.remove('hidden');
                progressionPaymentInput.classList.add('border-red-500');
                return false;
            } else {
                balanceWarning.classList.add('hidden');
                progressionPaymentInput.classList.remove('border-red-500');
                return true;
            }
        }
        
        // Reservation selection logic (only for regular invoices)
        const reservationSelect = document.querySelector('select[name=reservation_id]');
        const paxInput = document.getElementById('pax');
        const totalPriceInput = document.getElementById('total_price');
        
        if (reservationSelect && invoiceType !== 'Progression Payment') {
            reservationSelect.addEventListener('change', function() {
                const selected = reservations.find(r => r.id == this.value);
                if (selected && selected.package) {
                    paxInput.value = selected.package.pax;
                    let price = '';
                    if (selected.package.package_type === 'Reservation Hall') {
                        const date = new Date(selected.event_date);
                        const day = date.getDay();
                        if (day === 0 || day === 6) {
                            price = selected.package.price_weekend;
                        } else {
                            price = selected.package.price_weekdays;
                        }
                    } else if (selected.package.discount && selected.package.discount_price) {
                        price = selected.package.discount_price;
                    } else {
                        price = selected.package.price;
                    }
                    totalPriceInput.value = price;
                } else {
                    paxInput.value = '';
                    totalPriceInput.value = '';
                }
            });
        }
    });
</script> 