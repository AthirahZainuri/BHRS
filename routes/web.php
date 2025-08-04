<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Models\Reservation;
use Illuminate\Http\Request;
use App\Http\Controllers\EventController;
use App\Http\Controllers\CustomerController;
use App\Models\Customer;
use App\Models\Package;
use Illuminate\Support\Facades\Response;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\InvoiceController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $month = request('month');
    if ($month) {
        $date = \Carbon\Carbon::createFromFormat('Y-m', $month)->startOfMonth();
    } else {
        $date = now()->startOfMonth();
    }
    $start = $date->copy()->startOfMonth();
    $end = $date->copy()->endOfMonth();
    // Get all package types
    $packageTypes = \App\Models\Package::query()->select('package_type')->distinct()->pluck('package_type')->filter()->values();
    // Count reservations per package type for the selected month
    $trendingData = [];
    foreach ($packageTypes as $type) {
        $count = \App\Models\Reservation::whereHas('package', function($q) use ($type) {
            $q->where('package_type', $type);
        })->whereBetween('event_date', [$start, $end])->count();
        $trendingData[] = [
            'package_type' => $type,
            'package_type_translated' => __($type),
            'count' => $count,
        ];
    }
    // Financial report: total revenue, total deposit, revenue per package type (selected month)
    $invoices = \App\Models\Invoice::whereBetween('created_at', [$start, $end])->get();
    $totalRevenue = $invoices->sum('total_price');
    $totalDeposit = $invoices->sum('deposit');
    $revenuePerType = [];
    foreach ($packageTypes as $type) {
        $revenue = \App\Models\Invoice::whereBetween('created_at', [$start, $end])
            ->whereHas('reservation.package', function($q) use ($type) {
                $q->where('package_type', $type);
            })->sum('total_price');
        $revenuePerType[] = [
            'package_type' => $type,
            'package_type_translated' => __($type),
            'revenue' => $revenue,
        ];
    }
    $currentMonth = $date->format('Y-m');
    return view('dashboard', compact('trendingData', 'packageTypes', 'totalRevenue', 'totalDeposit', 'revenuePerType', 'currentMonth'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/reservation', function () {
    $query = Reservation::with(['customer', 'package']);
    
    // Search functionality
    $search = request('search');
    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('id', 'LIKE', "%{$search}%")
              ->orWhereHas('customer', function($customerQuery) use ($search) {
                  $customerQuery->where('customer_name', 'LIKE', "%{$search}%")
                                ->orWhere('phone_number', 'LIKE', "%{$search}%")
                                ->orWhere('address', 'LIKE', "%{$search}%");
              });
        });
    }
    
    // Filter by package type
    $packageType = request('package_type');
    if ($packageType) {
        $query->whereHas('package', function ($q) use ($packageType) {
            $q->whereRaw('LOWER(TRIM(package_type)) = ?', [strtolower(trim($packageType))]);
        });
    }
    
    // Filter by pax
    $pax = request('pax');
    if ($pax) {
        $query->whereHas('package', function ($q) use ($pax) {
            $q->where('pax', (int)$pax);
        });
    }
    
    // Filter by status
    $status = request('status');
    if ($status) {
        $query->where('status', $status);
    }
    
    $reservations = $query->get();
    $packageTypes = \App\Models\Package::query()->select('package_type')->distinct()->pluck('package_type')->filter()->values();
    $customers = \App\Models\Customer::all();
    $events = \App\Models\Package::all();
    return view('reservation', compact('reservations', 'packageTypes', 'search', 'status', 'customers', 'events'));
})->middleware(['auth', 'verified'])->name('reservation');

Route::get('/user-accounts', function () {
    if (!auth()->user()->canManageUsers()) {
        abort(403, 'Unauthorized');
    }
    
    $query = \App\Models\User::query();
    
    // Search functionality
    $search = request('search');
    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('id', 'LIKE', "%{$search}%")
              ->orWhere('name', 'LIKE', "%{$search}%")
              ->orWhere('email', 'LIKE', "%{$search}%")
              ->orWhere('created_at', 'LIKE', "%{$search}%");
        });
    }
    
    // Filter by role
    $roleFilter = request('role_filter');
    if ($roleFilter && $roleFilter !== 'all') {
        // Map filter values to actual database role values
        $roleMapping = [
            'super_admin' => 'super admin',
            'admin' => 'admin',
            'sales_manager' => 'sales manager',
            'operations_manager' => 'operations manager'
        ];
        
        $actualRole = $roleMapping[$roleFilter] ?? $roleFilter;
        $query->where('role', $actualRole);
    }
    
    $users = $query->get();
    return view('user-accounts', compact('users', 'search', 'roleFilter'));
})->middleware(['auth', 'verified'])->name('user.accounts');

Route::post('/user-accounts/create', function () {
    if (!auth()->user()->canManageUsers()) {
        abort(403, 'Unauthorized');
    }
    
    $availableRoles = auth()->user()->getAvailableRoles();
    $data = request()->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:users,email',
        'password' => 'required|string|min:8|confirmed',
        'role' => 'required|in:' . implode(',', $availableRoles),
    ]);
    $data['password'] = bcrypt($data['password']);
    \App\Models\User::create($data);
    return redirect()->route('user.accounts')->with('success', 'User created successfully.');
})->middleware(['auth', 'verified']);

Route::put('/user-accounts/{id}/update', function ($id) {
    if (!auth()->user()->canManageUsers()) {
        abort(403, 'Unauthorized');
    }
    
    $user = \App\Models\User::findOrFail($id);
    
    // Check if current user can manage this specific user
    if (!auth()->user()->canManageUser($user)) {
        abort(403, 'You cannot manage this user.');
    }
    
    $availableRoles = auth()->user()->getAvailableRoles();
    $data = request()->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'role' => 'required|in:' . implode(',', $availableRoles),
    ]);
    $user->update($data);
    return redirect()->route('user.accounts')->with('success', 'User updated successfully.');
})->middleware(['auth', 'verified']);

Route::delete('/user-accounts/{id}/delete', function ($id) {
    if (!auth()->user()->canManageUsers()) {
        abort(403, 'Unauthorized');
    }
    
    $user = \App\Models\User::findOrFail($id);
    
    // Check if current user can manage this specific user
    if (!auth()->user()->canManageUser($user)) {
        abort(403, 'You cannot manage this user.');
    }
    
    // Prevent super admin from deleting themselves
    if ($user->id === auth()->id()) {
        abort(403, 'You cannot delete your own account.');
    }
    
    $user->delete();
    return redirect()->route('user.accounts')->with('success', 'User deleted successfully.');
})->middleware(['auth', 'verified']);

Route::get('/calendar', function () {
    return view('calendar');
})->middleware(['auth', 'verified'])->name('calendar');

Route::get('/calendar/events', function () {
    $reservations = \App\Models\Reservation::with(['customer', 'package'])->get();
    $events = $reservations->map(function($reservation) {
        return [
            'id' => $reservation->id,
            'title' => ($reservation->package ? $reservation->package->package_name : 'Reservation') . ' - ' . ($reservation->customer ? $reservation->customer->customer_name : ''),
            'start' => $reservation->event_date . 'T' . $reservation->event_start_time,
            'end' => $reservation->event_date . 'T' . $reservation->event_end_time,
            'url' => url('/reservation/' . $reservation->id . '/edit'),
        ];
    });
    return Response::json($events);
})->middleware(['auth', 'verified']);



Route::post('/calendar/update-date', function (Request $request) {
    $request->validate([
        'id' => 'required|integer|exists:reservations,id',
        'event_date' => 'required|date',
    ]);
    $reservation = \App\Models\Reservation::find($request->id);
    $reservation->event_date = $request->event_date;
    $reservation->save();
    return response()->json(['success' => true]);
});



Route::get('/calendar/all-reservations', function () {
    $reservations = \App\Models\Reservation::with(['customer', 'package'])->get();
    $formattedReservations = $reservations->map(function($reservation) {
        return [
            'id' => $reservation->id,
            'customer_name' => $reservation->customer ? $reservation->customer->customer_name : 'N/A',
            'phone_number' => $reservation->customer ? $reservation->customer->phone_number : 'N/A',
            'address' => $reservation->customer ? $reservation->customer->address : 'N/A',
            'package_name' => $reservation->package ? $reservation->package->package_name : 'N/A',
            'package_type' => $reservation->package ? $reservation->package->package_type : 'N/A',
            'event_date' => $reservation->event_date ? \Carbon\Carbon::parse($reservation->event_date)->format('d/m/Y') : 'N/A',
            'slot' => $reservation->slot,
            'event_start_time' => $reservation->event_start_time,
            'event_end_time' => $reservation->event_end_time,
            'pax' => $reservation->package ? $reservation->package->pax : 'N/A',
            'number_of_guests' => $reservation->number_of_guests,
            'status' => $reservation->status,
            'notes' => $reservation->notes,
        ];
    });
    return response()->json(['reservations' => $formattedReservations]);
})->middleware(['auth', 'verified']);

Route::get('/calendar/upcoming-reminders', function () {
    $reservations = \App\Models\Reservation::with(['customer', 'package'])
        ->where('event_date', '>=', now()->format('Y-m-d'))
        ->where('status', '!=', 'Cancelled')
        ->orderBy('event_date', 'asc')
        ->get();
    
    $formattedReservations = $reservations->map(function($reservation) {
        $reminderDate = \Carbon\Carbon::parse($reservation->event_date)->subDays(7);
        $isUpcomingReminder = $reminderDate >= now() && $reminderDate <= now()->addDays(7);
        
        return [
            'id' => $reservation->id,
            'customer_name' => $reservation->customer ? $reservation->customer->customer_name : 'N/A',
            'package_name' => $reservation->package ? $reservation->package->package_name : 'N/A',
            'event_date' => $reservation->event_date,
            'reminder_date' => $reminderDate->format('Y-m-d'),
            'is_upcoming_reminder' => $isUpcomingReminder,
            'days_until_event' => max(0, \Carbon\Carbon::parse($reservation->event_date)->diffInDays(now())),
        ];
    });
    
    // Filter for upcoming reminders (next 7 days)
    $upcomingReminders = $formattedReservations->filter(function($reservation) {
        return $reservation['is_upcoming_reminder'];
    });
    
    return response()->json([
        'reservations' => $formattedReservations,
        'upcoming_reminders' => $upcomingReminders->values()
    ]);
})->middleware(['auth', 'verified']);

// Google Calendar Integration Routes
Route::get('/google-calendar/connect', [App\Http\Controllers\GoogleCalendarController::class, 'connect'])
    ->middleware(['auth', 'verified'])
    ->name('google-calendar.connect');

Route::get('/google-calendar/callback', [App\Http\Controllers\GoogleCalendarController::class, 'callback'])
    ->middleware(['auth', 'verified'])
    ->name('google-calendar.callback');

Route::post('/google-calendar/disconnect', [App\Http\Controllers\GoogleCalendarController::class, 'disconnect'])
    ->middleware(['auth', 'verified'])
    ->name('google-calendar.disconnect');

Route::post('/google-calendar/sync', [App\Http\Controllers\GoogleCalendarController::class, 'sync'])
    ->middleware(['auth', 'verified'])
    ->name('google-calendar.sync');

Route::get('/reservation/create', function () {
    $customers = Customer::all();
    $events = App\Models\Package::all();
    return view('new-reservation', compact('customers', 'events'));
})->middleware(['auth', 'verified']);

Route::post('/reservation/create', function (Request $request) {
    try {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'package_id' => 'required|exists:packages,id',
            'event_date' => 'required|date_format:d/m/Y',
            'slot' => 'required|in:Day,Night',
            'event_start_time' => 'required',
            'event_end_time' => 'required',
            'number_of_guests' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);
        
        // Convert event_date from d/m/Y to Y-m-d for DB
        $validated['event_date'] = \Carbon\Carbon::createFromFormat('d/m/Y', $validated['event_date'])->format('Y-m-d');
        // Convert times from 12-hour to 24-hour format with seconds
        $validated['event_start_time'] = \Carbon\Carbon::createFromFormat('h:i A', $validated['event_start_time'])->format('H:i:s');
        $validated['event_end_time'] = \Carbon\Carbon::createFromFormat('h:i A', $validated['event_end_time'])->format('H:i:s');
        $validated['status'] = 'Pending';
        
        $reservation = App\Models\Reservation::create($validated);
        
        // Sync to Google Calendar if user has it connected
        $user = auth()->user();
        if ($user->hasGoogleCalendarConnected()) {
            $googleCalendarService = new \App\Services\GoogleCalendarService();
            $googleCalendarService->createEvent($user, $reservation);
        }
        
        // Send reservation details email notification
        try {
            $emailService = new \App\Services\EmailService();
            $success = $emailService->sendReservationConfirmation($reservation);
            
            if ($success) {
                \Illuminate\Support\Facades\Log::info('Reservation confirmation email sent successfully');
            } else {
                \Illuminate\Support\Facades\Log::warning('Email sending failed but notification logged to database');
            }
        } catch (\Exception $e) {
            // Log the error but don't stop the reservation creation
            \Illuminate\Support\Facades\Log::error('Failed to process reservation details notification: ' . $e->getMessage());
        }
        
        // Check if it's an AJAX request
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Reservation created successfully!'
            ]);
        }
        
        return redirect('/reservation')->with('success', 'You have successfully created a new reservation.');
        
    } catch (\Illuminate\Validation\ValidationException $e) {
        if ($request->ajax()) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors()
            ], 422);
        }
        throw $e;
    } catch (\Exception $e) {
        if ($request->ajax()) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while creating the reservation: ' . $e->getMessage()
            ], 500);
        }
        throw $e;
    }
})->middleware(['auth', 'verified']);

Route::post('/reservation/edit-select', function (Request $request) {
    $ids = $request->input('selected_reservations', []);
    if (count($ids) !== 1) {
        return redirect('/reservation')->with('error', 'Please select exactly one reservation to edit.');
    }
    return redirect('/reservation/' . $ids[0] . '/edit');
})->middleware(['auth', 'verified']);

Route::get('/reservation/{id}/edit', function ($id) {
    $reservation = App\Models\Reservation::findOrFail($id);
    $customers = Customer::all();
    $events = Package::all(); // Changed from Event::all() to Package::all()
    if (request()->ajax()) {
        return view('partials.edit-reservation-form', compact('reservation', 'customers', 'events'));
    }
    return view('edit-reservation', compact('reservation', 'customers', 'events'));
})->middleware(['auth', 'verified']);



Route::post('/reservation/{id}/edit', function (Request $request, $id) {
    try {
        // Log the incoming data for debugging
        \Log::info('Reservation update request received for ID: ' . $id);
        \Log::info('Reservation update request data:', $request->all());
        \Log::info('Request method: ' . $request->method());
        \Log::info('Request URL: ' . $request->url());
        \Log::info('Is AJAX: ' . ($request->ajax() ? 'Yes' : 'No'));
        \Log::info('X-Requested-With: ' . $request->header('X-Requested-With'));
        
        // Convert date format from d/m/Y to Y-m-d
        $eventDate = $request->input('event_date');
        if ($eventDate && strpos($eventDate, '/') !== false) {
            $dateParts = explode('/', $eventDate);
            if (count($dateParts) === 3) {
                $eventDate = $dateParts[2] . '-' . str_pad($dateParts[1], 2, '0', STR_PAD_LEFT) . '-' . str_pad($dateParts[0], 2, '0', STR_PAD_LEFT);
            }
        }
        
        // Convert time format from 12-hour to 24-hour
        $startTime = $request->input('event_start_time');
        $endTime = $request->input('event_end_time');
        
        if ($startTime && strpos($startTime, ' ') !== false) {
            try {
                $startTime = \Carbon\Carbon::createFromFormat('h:i A', $startTime)->format('H:i:s');
            } catch (\Exception $e) {
                \Log::error('Error converting start time: ' . $e->getMessage());
                $startTime = $request->input('event_start_time'); // Keep original if conversion fails
            }
        }
        
        if ($endTime && strpos($endTime, ' ') !== false) {
            try {
                $endTime = \Carbon\Carbon::createFromFormat('h:i A', $endTime)->format('H:i:s');
            } catch (\Exception $e) {
                \Log::error('Error converting end time: ' . $e->getMessage());
                $endTime = $request->input('event_end_time'); // Keep original if conversion fails
            }
        }
        
        \Log::info('Converted date: ' . $eventDate);
        \Log::info('Converted start time: ' . $startTime);
        \Log::info('Converted end time: ' . $endTime);
        
        // Validate the data
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'package_id' => 'required|exists:packages,id',
            'slot' => 'required|in:Day,Night',
            'status' => 'required|in:Pending,Partially Paid,Completed,Cancelled',
            'number_of_guests' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);
        
        // Add the converted date and time values
        $validated['event_date'] = $eventDate;
        $validated['event_start_time'] = $startTime;
        $validated['event_end_time'] = $endTime;
        
        \Log::info('Validation passed, updating reservation');
        \Log::info('Final validated data:', $validated);
        
        $reservation = App\Models\Reservation::findOrFail($id);
        $reservation->update($validated);
        
        \Log::info('Reservation updated successfully');
        
        // Sync to Google Calendar if user has it connected
        $user = auth()->user();
        if ($user->hasGoogleCalendarConnected()) {
            \Log::info('User has Google Calendar connected, syncing...');
            $googleCalendarService = new \App\Services\GoogleCalendarService();
            if ($reservation->google_event_id) {
                $googleCalendarService->updateEvent($user, $reservation);
            } else {
                $googleCalendarService->createEvent($user, $reservation);
            }
        } else {
            \Log::info('User does not have Google Calendar connected');
        }
        
        // Check if it's an AJAX request
        if ($request->ajax() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            \Log::info('Returning JSON response for AJAX request');
            return response()->json([
                'success' => true,
                'message' => 'Reservation updated successfully.'
            ]);
        }
        
        \Log::info('Returning redirect response for regular request');
        return redirect('/reservation')->with('success', 'Reservation updated successfully.');
    } catch (\Illuminate\Validation\ValidationException $e) {
        \Log::error('Validation error:', $e->errors());
        if ($request->ajax() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            return response()->json([
                'success' => false,
                'errors' => $e->errors()
            ], 422);
        }
        throw $e;
    } catch (\Exception $e) {
        \Log::error('Exception in reservation update:', [
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine()
        ]);
        if ($request->ajax() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            return response()->json([
                'success' => false,
                'message' => 'Error updating reservation: ' . $e->getMessage()
            ], 500);
        }
        throw $e;
    }
})->middleware(['auth', 'verified']);

Route::post('/reservation/delete', function (Request $request) {
    $ids = $request->input('selected_reservations', []);
    if (empty($ids)) {
        return redirect('/reservation')->with('error', 'No reservations selected for deletion.');
    }
    
    // Delete from Google Calendar if user has it connected
    $user = auth()->user();
    if ($user->hasGoogleCalendarConnected()) {
        $googleCalendarService = new \App\Services\GoogleCalendarService();
        $reservations = App\Models\Reservation::whereIn('id', $ids)->get();
        foreach ($reservations as $reservation) {
            if ($reservation->google_event_id) {
                $googleCalendarService->deleteEvent($user, $reservation);
            }
        }
    }
    
    App\Models\Reservation::whereIn('id', $ids)->delete();
    return redirect('/reservation')->with('success', 'Selected reservation(s) deleted successfully.');
})->middleware(['auth', 'verified']);

Route::delete('/reservation/{id}/delete', function ($id) {
    $reservation = App\Models\Reservation::findOrFail($id);
    
    // Delete from Google Calendar if user has it connected
    $user = auth()->user();
    if ($user->hasGoogleCalendarConnected() && $reservation->google_event_id) {
        $googleCalendarService = new \App\Services\GoogleCalendarService();
        $googleCalendarService->deleteEvent($user, $reservation);
    }
    
    $reservation->delete();
    return redirect('/reservation')->with('success', 'Reservation deleted successfully.');
})->middleware(['auth', 'verified']);

Route::resource('package', PackageController::class);

Route::resource('customer', CustomerController::class);

Route::get('/customer/{id}/details', [CustomerController::class, 'details'])->middleware(['auth', 'verified']);

// Invoice resource routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('invoice', InvoiceController::class)->except(['index', 'show']);
    Route::get('/invoice/{id}/pdf', [App\Http\Controllers\InvoiceController::class, 'downloadPdf'])->name('invoice.pdf');
    Route::get('/invoice/progression', [App\Http\Controllers\InvoiceController::class, 'createProgression'])->name('invoice.progression');
    Route::get('/invoice/check-existing/{reservationId}', [App\Http\Controllers\InvoiceController::class, 'checkExistingInvoice']);
    Route::get('/invoice', function (Request $request) {
        if (auth()->user()->role === 'operations manager') {
            abort(403, 'Unauthorized');
        }
        return app(InvoiceController::class)->index($request);
    })->name('invoice.index');
    Route::get('/invoice/{invoice}', function ($invoice) {
        if (auth()->user()->role === 'operations manager') {
            abort(403, 'Unauthorized');
        }
        return app(InvoiceController::class)->show($invoice);
    })->name('invoice.show');
    
    // Test route for form submission
    Route::post('/test-form', function (Request $request) {
        \Log::info('=== TEST FORM SUBMISSION ===');
        \Log::info('Request data: ' . json_encode($request->all()));
        return response()->json(['success' => true, 'message' => 'Form received']);
    })->name('test.form');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

