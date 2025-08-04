<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index()
    {
        $query = Package::query();
        
        // Search functionality
        $search = request('search');
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('id', 'LIKE', "%{$search}%")
                  ->orWhere('package_name', 'LIKE', "%{$search}%")
                  ->orWhere('package_type', 'LIKE', "%{$search}%");
            });
        }
        
        // Filter by package type
        $packageType = request('package_type');
        if ($packageType && $packageType !== '') {
            $query->where('package_type', $packageType);
        }
        
        // Filter by discount
        $discount = request('discount');
        if ($discount !== null && $discount !== '') {
            $query->where('discount', $discount);
        }
        
        // Filter by valid until year
        $validUntil = request('valid_until');
        if ($validUntil && $validUntil !== '') {
            // Filter by valid until year using LIKE for better compatibility
            $query->where('valid_until', 'LIKE', $validUntil . '%');
        }
        
        $packages = $query->get();
        
        // Debug: Log the query and results for troubleshooting
        if (request('valid_until')) {
            \Log::info('Package filter debug', [
                'valid_until_filter' => request('valid_until'),
                'filtered_count' => $packages->count(),
                'total_packages' => Package::count(),
                'packages_with_2025' => Package::where('valid_until', 'LIKE', '2025%')->count(),
                'all_packages_valid_until' => Package::select('id', 'package_name', 'valid_until')->get()->toArray(),
            ]);
        }
        
        // Get unique package types for filter dropdown
        $packageTypes = Package::query()->select('package_type')->distinct()->pluck('package_type')->filter()->values();
        
        // Get unique valid years for filter dropdown
        $validYears = Package::query()
            ->whereNotNull('valid_until')
            ->where('valid_until', '!=', '')
            ->selectRaw('YEAR(valid_until) as year')
            ->distinct()
            ->pluck('year')
            ->filter()
            ->sort()
            ->values();
        
        return view('package', compact('packages', 'packageTypes', 'validYears'));
    }

    public function create()
    {
        return view('package-create');
    }

    public function store(Request $request)
    {
        \Log::info('Package form data', $request->all());
        
        $type = $request->input('package_type');
        if ($type === 'Reservation Hall') {
            $request->validate([
                'package_name' => 'required',
                'package_type' => 'required',
                'price_weekend' => 'required|numeric',
                'price_weekdays' => 'required|numeric',
                'pax' => 'required|integer',
                'notes' => 'nullable',
            ]);
            $data = $request->all();
            $data['price'] = null; // Not used for Reservation Hall
        } else {
            $request->validate([
                'package_name' => 'required',
                'package_type' => 'required',
                'price' => 'required|numeric',
                'pax' => 'required|integer',
                'notes' => 'nullable',
            ]);
            $data = $request->all();
            $data['price_weekend'] = null;
            $data['price_weekdays'] = null;
        }
        
        // Process product_description_json field
        if (!empty($data['product_description_json'])) {
            // Accept comma-separated or JSON
            $decoded = json_decode($data['product_description_json'], true);
            if (is_array($decoded)) {
                $data['product_description_json'] = $decoded;
            } else {
                $data['product_description_json'] = array_map('trim', explode(',', $data['product_description_json']));
            }
        }
        
        if (!empty($data['valid_until'])) {
            $data['valid_until'] = $data['valid_until'] . '-01-01';
        }
        
        \Log::info('Processed package data', $data);
        Package::create($data);
        return redirect()->route('package.index')->with('success', 'Package created successfully.');
    }

    public function edit($id)
    {
        $package = Package::findOrFail($id);
        return view('package-edit', compact('package'));
    }

    public function update(Request $request, $id)
    {
        \Log::info('Package update form data', $request->all());
        
        $type = $request->input('package_type');
        if ($type === 'Reservation Hall') {
            $request->validate([
                'package_name' => 'required',
                'package_type' => 'required',
                'price_weekend' => 'required|numeric',
                'price_weekdays' => 'required|numeric',
                'pax' => 'required|integer',
                'notes' => 'nullable',
            ]);
            $data = $request->all();
            $data['price'] = null;
        } else {
            $request->validate([
                'package_name' => 'required',
                'package_type' => 'required',
                'price' => 'required|numeric',
                'pax' => 'required|integer',
                'notes' => 'nullable',
            ]);
            $data = $request->all();
            $data['price_weekend'] = null;
            $data['price_weekdays'] = null;
        }
        
        // Process product_description_json field
        if (!empty($data['product_description_json'])) {
            $decoded = json_decode($data['product_description_json'], true);
            if (is_array($decoded)) {
                $data['product_description_json'] = $decoded;
            } else {
                $data['product_description_json'] = array_map('trim', explode(',', $data['product_description_json']));
            }
        }
        
        if (!empty($data['valid_until'])) {
            $data['valid_until'] = $data['valid_until'] . '-01-01';
        }
        
        \Log::info('Processed package update data', $data);
        $package = Package::findOrFail($id);
        $package->update($data);
        return redirect()->route('package.index')->with('success', 'Package updated successfully.');
    }

    public function destroy($id)
    {
        $package = Package::findOrFail($id);
        $package->delete();
        return redirect()->route('package.index')->with('success', 'Package deleted successfully.');
    }
} 