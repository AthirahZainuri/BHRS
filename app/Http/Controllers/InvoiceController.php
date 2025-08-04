<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = \App\Models\Invoice::with(['reservation.customer', 'creator']);
        
        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('id', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('invoice', 'LIKE', "%{$searchTerm}%")
                  ->orWhereHas('reservation', function($reservationQuery) use ($searchTerm) {
                      $reservationQuery->where('id', 'LIKE', "%{$searchTerm}%");
                  })
                  ->orWhereHas('reservation.customer', function($customerQuery) use ($searchTerm) {
                      $customerQuery->where('customer_name', 'LIKE', "%{$searchTerm}%");
                  })
                  ->orWhereHas('creator', function($creatorQuery) use ($searchTerm) {
                      $creatorQuery->where('name', 'LIKE', "%{$searchTerm}%");
                  });
            });
        }
        
        // Sorting functionality
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        
        if ($sortBy === 'invoice_number') {
            $query->orderBy('id', $sortOrder);
        } else {
            $query->orderBy($sortBy, $sortOrder);
        }
        
        $invoices = $query->get();
        
        // Get progression payments for each invoice
        $progressionPayments = [];
        foreach ($invoices as $invoice) {
            if ($invoice->reservation_id) {
                $progressionPayments[$invoice->reservation_id] = \App\Models\Invoice::where('reservation_id', $invoice->reservation_id)
                    ->where('invoice_type', 'Progression Payment')
                    ->sum('progression_payment');
            }
        }
        
        return view('invoice', compact('invoices', 'sortBy', 'sortOrder', 'progressionPayments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $reservations = \App\Models\Reservation::with(['package', 'customer'])->get();
        $customers = \App\Models\Customer::all();
        $nextInvoiceId = \App\Models\Invoice::max('id') + 1;
        return view('invoice-create', compact('reservations', 'customers', 'nextInvoiceId'));
    }

    /**
     * Show the form for creating a progression payment.
     */
    public function createProgression()
    {
        $reservations = \App\Models\Reservation::with(['package', 'customer'])->get();
        $customers = \App\Models\Customer::all();
        $nextInvoiceId = \App\Models\Invoice::max('id') + 1;
        return view('invoice-progression', compact('reservations', 'customers', 'nextInvoiceId'));
    }

    /**
     * Check if an existing invoice exists for a reservation.
     */
    public function checkExistingInvoice($reservationId)
    {
        $invoice = \App\Models\Invoice::where('reservation_id', $reservationId)
            ->where('invoice_type', 'Reservation')
            ->first();
            
        $progressionPayments = \App\Models\Invoice::where('reservation_id', $reservationId)
            ->where('invoice_type', 'Progression Payment')
            ->orderBy('created_at', 'asc')
            ->get();
            
        return response()->json([
            'exists' => $invoice !== null,
            'invoice' => $invoice,
            'progressionPayments' => $progressionPayments
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        \Log::info('=== INVOICE/PROGRESSION CREATION START ===');
        \Log::info('Request data: ' . json_encode($request->all()));
        
        try {
            $formType = $request->input('form_type', 'invoice');
            
            if ($formType === 'invoice') {
                // Validation for invoice creation
                $validated = $request->validate([
                    'reservation_id' => 'required|exists:reservations,id',
                    'deposit' => 'required|numeric|min:0',
                    'total_price' => 'nullable|numeric|min:0',
                    'pax' => 'nullable|numeric|min:1',
                    'date' => 'required|date_format:d/m/Y',
                ]);

                \Log::info('Invoice validation passed');
                \Log::info('Validated data: ' . json_encode($validated));

                // Get reservation details
                $reservation = \App\Models\Reservation::find($validated['reservation_id']);
                
                // Convert date from d/m/Y to Y-m-d format
                $dateParts = explode('/', $validated['date']);
                $formattedDate = $dateParts[2] . '-' . $dateParts[1] . '-' . $dateParts[0];
                
                // Prepare data for saving
                $saveData = [
                    'invoice' => 'INV-' . str_pad(\App\Models\Invoice::max('id') + 1, 4, '0', STR_PAD_LEFT),
                    'reservation_id' => $validated['reservation_id'],
                    'deposit' => $validated['deposit'],
                    'pax' => $validated['pax'] ?? ($reservation->package->pax ?? null),
                    'total_price' => $validated['total_price'] ?? ($reservation->package->price ?? 0),
                    'date' => $formattedDate,
                    'invoice_type' => 'Reservation',
                    'created_by' => auth()->id(),
                ];
                
                \Log::info('Final invoice data to save: ' . json_encode($saveData));
                
                // Create the invoice
                $invoice = \App\Models\Invoice::create($saveData);
                
                \Log::info('Invoice created successfully with ID: ' . $invoice->id);
                
                return redirect()->route('invoice.index')->with('success', 'Invoice created successfully!');
                
            } else {
                // Validation for progression payment
                $validated = $request->validate([
                    'reservation_id' => 'required|exists:reservations,id',
                    'progression_payment' => 'required|numeric|min:0',
                    'date' => 'required|date_format:d/m/Y',
                ]);

                \Log::info('Progression payment validation passed');
                \Log::info('Validated data: ' . json_encode($validated));

                // Check if there's an existing invoice for this reservation
                $existingInvoice = \App\Models\Invoice::where('reservation_id', $validated['reservation_id'])
                    ->where('invoice_type', 'Reservation')
                    ->first();

                if (!$existingInvoice) {
                    return redirect()->back()->with('error', 'No main invoice found for this reservation. Please create a main invoice first.')->withInput();
                }

                // Calculate current balance
                $totalPrice = $existingInvoice->total_price ?? 0;
                $deposit = $existingInvoice->deposit ?? 0;
                $existingProgressionPayments = \App\Models\Invoice::where('reservation_id', $validated['reservation_id'])
                    ->where('invoice_type', 'Progression Payment')
                    ->sum('progression_payment');
                
                $currentBalance = $totalPrice - $deposit - $existingProgressionPayments;
                $newProgressionAmount = $validated['progression_payment'];

                // Validate that progression payment doesn't exceed balance
                if ($newProgressionAmount > $currentBalance) {
                    return redirect()->back()->with('error', "Progression payment amount (RM " . number_format($newProgressionAmount, 2) . ") exceeds the remaining balance (RM " . number_format($currentBalance, 2) . "). Please enter an amount that does not exceed the balance.")->withInput();
                }

                // Convert date from d/m/Y to Y-m-d format
                $dateParts = explode('/', $validated['date']);
                $formattedDate = $dateParts[2] . '-' . $dateParts[1] . '-' . $dateParts[0];
                
                // Prepare data for saving
                $saveData = [
                    'invoice' => 'PROG-' . str_pad(\App\Models\Invoice::max('id') + 1, 4, '0', STR_PAD_LEFT),
                    'reservation_id' => $validated['reservation_id'],
                    'deposit' => 0, // Set deposit to 0 for progression payments
                    'total_price' => 0, // Set total_price to 0 for progression payments
                    'pax' => 0, // Set pax to 0 for progression payments
                    'progression_payment' => $validated['progression_payment'],
                    'date' => $formattedDate,
                    'invoice_type' => 'Progression Payment',
                    'created_by' => auth()->id(),
                ];
                
                \Log::info('Final progression payment data to save: ' . json_encode($saveData));
                
                // Create the progression payment
                try {
                    $invoice = \App\Models\Invoice::create($saveData);
                    \Log::info('Progression payment created successfully with ID: ' . $invoice->id);
                } catch (\Exception $createException) {
                    \Log::error('Error creating progression payment: ' . $createException->getMessage());
                    throw $createException;
                }
                
                return redirect()->route('invoice.index')->with('success', 'Progression payment created successfully!');
            }
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation error: ' . json_encode($e->errors()));
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            \Log::error('Exception: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            return redirect()->back()->with('error', 'Error creating ' . ($formType === 'invoice' ? 'invoice' : 'progression payment') . ': ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $invoice = \App\Models\Invoice::findOrFail($id);
        $reservations = \App\Models\Reservation::all();
        return view('invoice-edit', compact('invoice', 'reservations'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        \Log::info('=== INVOICE UPDATE START ===');
        \Log::info('Request data: ' . json_encode($request->all()));
        
        try {
            $invoice = \App\Models\Invoice::findOrFail($id);
            
            if ($invoice->invoice_type === 'Progression Payment') {
                // Validation for progression payment
                $validated = $request->validate([
                    'reservation_id' => 'required|exists:reservations,id',
                    'progression_payment' => 'required|numeric|min:0',
                    'date' => 'required|date_format:d/m/Y',
                ]);

                \Log::info('Progression payment validation passed');

                // Check if there's an existing invoice for this reservation
                $existingInvoice = \App\Models\Invoice::where('reservation_id', $validated['reservation_id'])
                    ->where('invoice_type', 'Reservation')
                    ->first();

                if (!$existingInvoice) {
                    return redirect()->back()->with('error', 'No main invoice found for this reservation. Please create a main invoice first.')->withInput();
                }

                // Calculate current balance (excluding the current progression payment being edited)
                $totalPrice = $existingInvoice->total_price ?? 0;
                $deposit = $existingInvoice->deposit ?? 0;
                $existingProgressionPayments = \App\Models\Invoice::where('reservation_id', $validated['reservation_id'])
                    ->where('invoice_type', 'Progression Payment')
                    ->where('id', '!=', $invoice->id) // Exclude current progression payment
                    ->sum('progression_payment');
                
                $currentBalance = $totalPrice - $deposit - $existingProgressionPayments;
                $newProgressionAmount = $validated['progression_payment'];
                $originalProgressionAmount = $invoice->progression_payment ?? 0;

                // Validate that progression payment doesn't exceed balance (including the original amount)
                $adjustedBalance = $currentBalance + $originalProgressionAmount;
                if ($newProgressionAmount > $adjustedBalance) {
                    return redirect()->back()->with('error', "Progression payment amount (RM " . number_format($newProgressionAmount, 2) . ") exceeds the remaining balance (RM " . number_format($adjustedBalance, 2) . "). Please enter an amount that does not exceed the balance.")->withInput();
                }

                // Convert date from d/m/Y to Y-m-d format
                $dateParts = explode('/', $validated['date']);
                $formattedDate = $dateParts[2] . '-' . $dateParts[1] . '-' . $dateParts[0];
                
                // Prepare data for updating
                $updateData = [
                    'reservation_id' => $validated['reservation_id'],
                    'progression_payment' => $validated['progression_payment'],
                    'date' => $formattedDate,
                ];
                
                \Log::info('Progression payment data to update: ' . json_encode($updateData));
                
                // Update the progression payment
                $invoice->update($updateData);
                
                \Log::info('Progression payment updated successfully with ID: ' . $invoice->id);
                
                return redirect()->route('invoice.index')->with('success', 'Progression payment updated successfully!');
                
            } else {
                // Validation for regular invoice
                $validated = $request->validate([
                    'reservation_id' => 'required|exists:reservations,id',
                    'deposit' => 'required|numeric|min:0',
                    'total_price' => 'nullable|numeric|min:0',
                    'pax' => 'nullable|numeric|min:1',
                    'date' => 'required|date_format:d/m/Y',
                ]);

                \Log::info('Regular invoice validation passed');

                // Get reservation details
                $reservation = \App\Models\Reservation::find($validated['reservation_id']);
                
                // Convert date from d/m/Y to Y-m-d format
                $dateParts = explode('/', $validated['date']);
                $formattedDate = $dateParts[2] . '-' . $dateParts[1] . '-' . $dateParts[0];
                
                // Prepare data for updating
                $updateData = [
                    'reservation_id' => $validated['reservation_id'],
                    'deposit' => $validated['deposit'],
                    'pax' => $validated['pax'] ?? ($reservation->package->pax ?? null),
                    'total_price' => $validated['total_price'] ?? ($reservation->package->price ?? 0),
                    'date' => $formattedDate,
                ];
                
                \Log::info('Regular invoice data to update: ' . json_encode($updateData));
                
                // Update the invoice
                $invoice->update($updateData);
                
                \Log::info('Invoice updated successfully with ID: ' . $invoice->id);
                
                return redirect()->route('invoice.index')->with('success', 'Invoice updated successfully!');
            }
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation error: ' . json_encode($e->errors()));
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            \Log::error('Exception: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            return redirect()->back()->with('error', 'Error updating ' . ($invoice->invoice_type === 'Progression Payment' ? 'progression payment' : 'invoice') . ': ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $invoice = \App\Models\Invoice::findOrFail($id);
        $invoice->delete();
        return redirect()->route('invoice.index')->with('success', 'Invoice deleted successfully.');
    }

    public function downloadPdf($id)
    {
        $invoice = \App\Models\Invoice::with(['reservation.package', 'reservation.customer', 'creator'])->findOrFail($id);
        $package = $invoice->reservation->package ?? null;
        $customer = $invoice->reservation->customer ?? null;
        
        // Get all progression payments for this reservation
        $progressionPayments = \App\Models\Invoice::where('reservation_id', $invoice->reservation_id)
            ->where('invoice_type', 'Progression Payment')
            ->orderBy('created_at', 'asc')
            ->get();
        
        $pdf = Pdf::loadView('invoice-pdf', compact('invoice', 'package', 'customer', 'progressionPayments'));
        return $pdf->download('invoice_'.$invoice->id.'.pdf');
    }
}
