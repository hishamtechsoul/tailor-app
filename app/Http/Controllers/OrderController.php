<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Tailor;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->query('search');
        $status = $request->query('status');

        $query = Order::with(['customer', 'tailor', 'service']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', '%' . $search . '%')
                  ->orWhere('dress_type', 'like', '%' . $search . '%')
                  ->orWhereHas('customer', function ($custQ) use ($search) {
                      $custQ->where('name', 'like', '%' . $search . '%')
                            ->orWhere('phone', 'like', '%' . $search . '%');
                  });
            });
        }

        if ($status) {
            $query->where('status', $status);
        }

        $orders = $query->latest()->paginate(10);

        return view('orders.index', compact('orders', 'search', 'status'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $customers = Customer::orderBy('name')->get();
        $tailors = Tailor::orderBy('shop_name')->get();
        $services = Service::orderBy('service_name')->get();
        $selectedCustomerId = $request->query('customer_id');
        $defaultStatus = $selectedCustomerId ? 'Measurement Taken' : 'Pending';
        $defaultDressType = $request->query('dress_type');

        $defaultPrice = null;
        if ($defaultDressType) {
            $service = Service::where('service_name', 'like', '%' . $defaultDressType . '%')->first();
            if ($service) {
                $defaultPrice = $service->price;
            } else {
                $defaultPrices = [
                    'Shirt'  => 500,
                    'Pant'   => 600,
                    'Coat'   => 2500,
                    'Kurta'  => 800,
                    'Salwar' => 700,
                    'Blouse' => 400,
                ];
                $defaultPrice = $defaultPrices[$defaultDressType] ?? null;
            }
        }

        return view('orders.create', compact('customers', 'tailors', 'services', 'selectedCustomerId', 'defaultStatus', 'defaultDressType', 'defaultPrice'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id'   => 'required|exists:customers,id',
            'tailor_id'     => 'nullable|exists:tailors,id',
            'service_id'    => 'nullable|exists:services,id',
            'delivery_date' => 'required|date',
            'measurement'   => 'nullable|string',
            'design_image'  => 'nullable|image|max:2048',
            'status'        => 'required|string|in:Pending,Measurement Taken,Cutting,Stitching,Quality Check,Ironing,Rack Storage,Ready,Delivered,Cancelled',
            'dress_type'    => 'required|string|max:255',
            'price'         => 'required|numeric|min:0',
            'quantity'      => 'required|integer|min:1',
        ]);

        if ($request->hasFile('design_image')) {
            $image = $request->file('design_image');
            $path = $image->store('designs', 'public');
            $validated['design_image'] = $path;
        }

        Order::create($validated);

        return redirect()
            ->route('orders.index')
            ->with('success', 'Order created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        $order->load(['customer', 'tailor', 'service', 'rackLocation', 'invoice']);
        $rackLocations = [];
        if ($order->status === 'Rack Storage' || $order->status === 'Ready') {
            $rackLocations = \App\Models\RackLocation::with(['orders' => function ($q) {
                $q->where('status', 'Ready');
            }])->get()->groupBy('rack_name');
        }
        return view('orders.show', compact('order', 'rackLocations'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function cutting(Order $order)
    {
        $order->load(['customer']);
        $tailors = Tailor::orderBy('shop_name')->get();
        $services = Service::orderBy('service_name')->get();

        return view('orders.cutting', compact('order', 'tailors', 'services'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order)
    {
        $customers = Customer::orderBy('name')->get();
        $tailors = Tailor::orderBy('shop_name')->get();
        $services = Service::orderBy('service_name')->get();

        return view('orders.edit', compact('order', 'customers', 'tailors', 'services'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'customer_id'   => 'required|exists:customers,id',
            'tailor_id'     => 'nullable|exists:tailors,id',
            'service_id'    => 'nullable|exists:services,id',
            'delivery_date' => 'required|date',
            'measurement'   => 'nullable|string',
            'design_image'  => 'nullable|image|max:2048',
            'status'        => 'required|string|in:Pending,Measurement Taken,Cutting,Stitching,Quality Check,Ironing,Rack Storage,Ready,Delivered,Cancelled',
            'dress_type'    => 'required|string|max:255',
            'price'         => 'required|numeric|min:0',
            'quantity'      => 'required|integer|min:1',
        ]);

        if ($request->hasFile('design_image')) {
            if ($order->design_image) {
                Storage::disk('public')->delete($order->design_image);
            }

            $image = $request->file('design_image');
            $path = $image->store('designs', 'public');
            $validated['design_image'] = $path;
        }

        $order->update($validated);

        return redirect()
            ->route('orders.index')
            ->with('success', 'Order updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        if ($order->design_image) {
            Storage::disk('public')->delete($order->design_image);
        }

        $order->delete();

        return redirect()
            ->route('orders.index')
            ->with('success', 'Order deleted successfully.');
    }

    /**
     * Update the status of the specified order.
     */
    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|string|in:Pending,Measurement Taken,Cutting,Stitching,Quality Check,Ironing,Rack Storage,Ready,Delivered,Cancelled',
        ]);

        $order->update([
            'status' => $validated['status']
        ]);

        return redirect()->back()->with('success', 'Order status updated to ' . $validated['status'] . '.');
    }

    /**
     * Assign a rack location and set status to Ready.
     */
    public function assignRack(Request $request, Order $order)
    {
        $validated = $request->validate([
            'rack_location_id' => 'required|exists:rack_locations,id',
            'total_amount'     => 'required|numeric|min:0',
            'advance_amount'   => 'required|numeric|min:0',
        ]);

        $order->update([
            'rack_location_id' => $validated['rack_location_id'],
            'status' => 'Ready'
        ]);

        $order->invoice()->updateOrCreate(
            ['order_id' => $order->id],
            [
                'total_amount'   => $validated['total_amount'],
                'advance_amount' => $validated['advance_amount'],
                'balance_amount' => $validated['total_amount'] - $validated['advance_amount'],
            ]
        );

        return redirect()->back()->with('success', 'Order assigned to rack and marked as Ready.');
    }

    /**
     * Mark the order as Delivered.
     */
    public function delivered(Order $order)
    {
        $order->update([
            'status' => 'Delivered'
        ]);

        return redirect()->back()
            ->with('success', 'Order Delivered');
    }
}
