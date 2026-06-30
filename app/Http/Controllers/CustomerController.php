<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Measurement;
use App\Models\Order;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Display a listing of the customers.
     */
    public function index()
    {
        $customers = Customer::withCount('orders')->withExists('measurements')->latest()->paginate(10);
        return view('customers.index', compact('customers'));
    }

    /**
     * Show the form for creating a new customer.
     */
    public function create()
    {
        $defaultPrices = [
            'Shirt'  => 500,
            'Pant'   => 600,
            'Coat'   => 2500,
            'Kurta'  => 800,
            'Salwar' => 700,
            'Blouse' => 400,
        ];

        $prices = [];
        foreach ($defaultPrices as $item => $defaultPrice) {
            $service = \App\Models\Service::where('service_name', 'like', '%' . $item . '%')->first();
            $prices[$item] = $service ? $service->price : $defaultPrice;
        }

        return view('customers.create', compact('prices'));
    }

    /**
     * Store a newly created customer in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id'   => 'nullable|exists:customers,id',
            'name'          => 'required|string|max:255',
            'phone'         => 'required|string|max:20',
            'email'         => 'nullable|email|max:255',
            'dob'           => 'nullable|date',
            'address'       => 'nullable|string',
            'notes'         => 'nullable|string',
            'gender'        => 'required|in:Male,Female,Other',
            'selected_item' => 'nullable|string|max:100',
            'measurements'  => 'nullable|array',
        ]);

        // Validate gender and selected_item match if selected_item is provided
        if (!empty($validated['selected_item'])) {
            if ($validated['gender'] === 'Male' && !in_array($validated['selected_item'], ['Shirt', 'Pant', 'Coat'])) {
                return back()->withErrors(['selected_item' => 'Invalid dress type for selected gender']);
            }
            if ($validated['gender'] === 'Female' && !in_array($validated['selected_item'], ['Kurta', 'Salwar', 'Blouse'])) {
                return back()->withErrors(['selected_item' => 'Invalid dress type for selected gender']);
            }
        }

        // Create or update customer
        $customer = !empty($validated['customer_id']) 
            ? Customer::find($validated['customer_id']) 
            : new Customer();

        $customer->fill([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'] ?? $customer->email,
            'dob' => $validated['dob'] ?? $customer->dob,
            'address' => $validated['address'] ?? $customer->address,
            'notes' => $validated['notes'] ?? $customer->notes,
            'gender' => $validated['gender'] ?? $customer->gender,
            'selected_item' => $validated['selected_item'] ?? null,
        ]);
        $customer->save();

        // Save measurements if provided
        if (!empty($validated['measurements'])) {
            $measurementData = [];
            
            // Map input field names to measurement columns
            $fieldMap = [
                'length' => 'length',
                'chest' => 'chest',
                'waist' => 'waist',
                'shoulder_width' => 'shoulder',
                'hip' => 'hip',
                'hip_circumference' => 'hip',
                'sleeve_length' => 'sleeve',
                'neck' => 'neck',
                'shoulder' => 'shoulder',
                'neck_line' => 'neck',
                'arm_hole' => 'arm_hole',
                'bicep' => 'bicep',
                'elbow_round' => 'elbow_round',
                'thigh_circumference' => 'thigh_circumference',
                'knee_round' => 'knee_round',
                'leg_opening' => 'leg_opening',
                'inseam' => 'inseam',
                'bottom_opening' => 'bottom_opening',
                'bust' => 'bust',
                'underbust' => 'underbust',
                'front_neck' => 'front_neck',
                'back_neck' => 'back_neck',
            ];

            foreach ($validated['measurements'] as $key => $value) {
                if (!empty($value) && isset($fieldMap[$key])) {
                    $measurementData[$fieldMap[$key]] = $value;
                }
            }

            if (!empty($measurementData)) {
                $measurementData['customer_id'] = $customer->id;
                Measurement::create($measurementData);
            }
        }

        if (!empty($validated['selected_item'])) {
            // Determine price, service reference and tailor assignment
            $defaultPrices = [
                'Shirt'  => 500,
                'Pant'   => 600,
                'Coat'   => 2500,
                'Kurta'  => 800,
                'Salwar' => 700,
                'Blouse' => 400,
            ];

            $selectedItem = $validated['selected_item'];
            $service = \App\Models\Service::where('service_name', 'like', '%' . $selectedItem . '%')->first();
            $price = $service ? $service->price : ($defaultPrices[$selectedItem] ?? 0);
            $serviceId = $service ? $service->id : null;
            $tailorId = $service ? $service->tailor_id : null;

            // Create an Order for the cutting step
            $order = Order::create([
                'customer_id' => $customer->id,
                'dress_type' => $selectedItem,
                'status' => 'Measurement Taken',
                'delivery_date' => now()->addDays(7)->toDateString(),
                'price' => $price,
                'service_id' => $serviceId,
                'tailor_id' => $tailorId,
                'quantity' => 1,
            ]);

            // Redirect to orders page
            return redirect()
                ->route('orders.index')
                ->with('success', 'Measurements updated! Order created and added to orders list.');
        }

        // Redirect to customers page
        return redirect()
            ->route('customers.index')
            ->with('success', 'Customer profile saved successfully.');
    }
}
