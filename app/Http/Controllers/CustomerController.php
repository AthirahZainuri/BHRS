<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $query = Customer::withCount('reservations');
        
        // Search functionality
        $search = request('search');
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('id', 'LIKE', "%{$search}%")
                  ->orWhere('customer_name', 'LIKE', "%{$search}%")
                  ->orWhere('phone_number', 'LIKE', "%{$search}%")
                  ->orWhere('address', 'LIKE', "%{$search}%")
                  ->orWhere('occupation', 'LIKE', "%{$search}%");
            });
        }
        
        $customers = $query->get();
        return view('customer', compact('customers'));
    }

    public function create()
    {
        return view('customer-create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required',
            'phone_number' => 'required',
            'address' => 'nullable',
            'occupation' => 'nullable',
            'reservation_made' => 'nullable',
        ]);
        Customer::create($request->all());
        return redirect()->route('customer.index')->with('success', 'Customer created successfully.');
    }

    public function edit($id)
    {
        $customer = Customer::findOrFail($id);
        return view('customer-edit', compact('customer'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'customer_name' => 'required',
            'phone_number' => 'required',
            'address' => 'nullable',
            'occupation' => 'nullable',
            'reservation_made' => 'nullable',
        ]);
        $customer = Customer::findOrFail($id);
        $customer->update($request->all());
        return redirect()->route('customer.index')->with('success', 'Customer updated successfully.');
    }

    public function destroy($id)
    {
        $customer = Customer::findOrFail($id);
        $customer->delete();
        return redirect()->route('customer.index')->with('success', 'Customer deleted successfully.');
    }

    public function details($id)
    {
        $customer = Customer::with(['reservations' => function($query) {
            $query->orderBy('event_date', 'desc');
        }, 'reservations.package'])->findOrFail($id);
        
        return response()->json([
            'customer' => $customer,
            'reservations' => $customer->reservations->map(function($reservation) {
                return [
                    'id' => $reservation->id,
                    'event_date' => $reservation->event_date,
                    'event_start_time' => $reservation->event_start_time,
                    'event_end_time' => $reservation->event_end_time,
                    'number_of_guests' => $reservation->number_of_guests,
                    'status' => $reservation->status,
                    'notes' => $reservation->notes,
                    'package_name' => $reservation->package ? $reservation->package->package_name : 'N/A',
                    'slot' => $reservation->slot,
                ];
            }),
            'reservation_count' => $customer->reservations->count(),
        ]);
    }
}
