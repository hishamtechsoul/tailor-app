<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Measurement;
use Illuminate\Http\Request;

class MeasurementController extends Controller
{
    /**
     * Display a listing of the measurements.
     */
    public function index(Request $request)
    {
        $search = $request->query('search');

        $query = Measurement::with('customer');

        if ($search) {
            $query->whereHas('customer', function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('phone', 'like', '%' . $search . '%');
            });
        }

        $measurements = $query->latest()->paginate(10);

        return view('measurements.index', compact('measurements', 'search'));
    }

    /**
     * Show the form for creating a new measurement.
     */
    public function create(Request $request)
    {
        $customers = Customer::orderBy('name')->get();
        $selectedCustomerId = $request->query('customer_id');

        return view('measurements.create', compact('customers', 'selectedCustomerId'));
    }

    /**
     * Store a newly created measurement in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id'         => 'required|exists:customers,id',
            'neck'                => 'nullable|numeric|min:0|max:999.99',
            'chest'               => 'nullable|numeric|min:0|max:999.99',
            'waist'               => 'nullable|numeric|min:0|max:999.99',
            'shoulder'            => 'nullable|numeric|min:0|max:999.99',
            'sleeve'              => 'nullable|numeric|min:0|max:999.99',
            'hip'                 => 'nullable|numeric|min:0|max:999.99',
            'length'              => 'nullable|numeric|min:0|max:999.99',
            'arm_hole'            => 'nullable|numeric|min:0|max:999.99',
            'bicep'               => 'nullable|numeric|min:0|max:999.99',
            'elbow_round'         => 'nullable|numeric|min:0|max:999.99',
            'thigh_circumference' => 'nullable|numeric|min:0|max:999.99',
            'knee_round'          => 'nullable|numeric|min:0|max:999.99',
            'leg_opening'         => 'nullable|numeric|min:0|max:999.99',
            'inseam'              => 'nullable|numeric|min:0|max:999.99',
            'bottom_opening'      => 'nullable|numeric|min:0|max:999.99',
            'bust'                => 'nullable|numeric|min:0|max:999.99',
            'underbust'           => 'nullable|numeric|min:0|max:999.99',
            'front_neck'          => 'nullable|numeric|min:0|max:999.99',
            'back_neck'           => 'nullable|numeric|min:0|max:999.99',
        ]);

        $measurement = Measurement::create($validated);

        return redirect()
            ->route('orders.create', [
                'customer_id' => $measurement->customer_id,
                'dress_type' => $request->input('dress_type')
            ])
            ->with('success', 'Measurement record added successfully. Please create the order.');
    }

    /**
     * Show the form for editing the specified measurement.
     */
    public function edit(Measurement $measurement)
    {
        $customers = Customer::orderBy('name')->get();
        return view('measurements.edit', compact('measurement', 'customers'));
    }

    /**
     * Update the specified measurement in storage.
     */
    public function update(Request $request, Measurement $measurement)
    {
        $validated = $request->validate([
            'customer_id'         => 'required|exists:customers,id',
            'neck'                => 'nullable|numeric|min:0|max:999.99',
            'chest'               => 'nullable|numeric|min:0|max:999.99',
            'waist'               => 'nullable|numeric|min:0|max:999.99',
            'shoulder'            => 'nullable|numeric|min:0|max:999.99',
            'sleeve'              => 'nullable|numeric|min:0|max:999.99',
            'hip'                 => 'nullable|numeric|min:0|max:999.99',
            'length'              => 'nullable|numeric|min:0|max:999.99',
            'arm_hole'            => 'nullable|numeric|min:0|max:999.99',
            'bicep'               => 'nullable|numeric|min:0|max:999.99',
            'elbow_round'         => 'nullable|numeric|min:0|max:999.99',
            'thigh_circumference' => 'nullable|numeric|min:0|max:999.99',
            'knee_round'          => 'nullable|numeric|min:0|max:999.99',
            'leg_opening'         => 'nullable|numeric|min:0|max:999.99',
            'inseam'              => 'nullable|numeric|min:0|max:999.99',
            'bottom_opening'      => 'nullable|numeric|min:0|max:999.99',
            'bust'                => 'nullable|numeric|min:0|max:999.99',
            'underbust'           => 'nullable|numeric|min:0|max:999.99',
            'front_neck'          => 'nullable|numeric|min:0|max:999.99',
            'back_neck'           => 'nullable|numeric|min:0|max:999.99',
        ]);

        $measurement->update($validated);

        return redirect()
            ->route('measurements.index')
            ->with('success', 'Measurement record updated successfully.');
    }

    /**
     * Remove the specified measurement from storage.
     */
    public function destroy(Measurement $measurement)
    {
        $measurement->delete();

        return redirect()
            ->route('measurements.index')
            ->with('success', 'Measurement record deleted successfully.');
    }
}
