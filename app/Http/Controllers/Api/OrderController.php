<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Order;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Order::all());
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
            'image'         => 'nullable|image|max:2048',
            'status'        => 'nullable|string|in:Pending,Cutting,Stitching,Finishing,Ready,Delivered,Cancelled,pending,accepted,processing,completed,cancelled',
            'dress_type'    => 'required|string',
            'price'         => 'required|numeric',
            'quantity'      => 'nullable|integer',
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $path = $image->store('designs', 'public');
            $validated['design_image'] = $path;
        }

        if (!isset($validated['status'])) {
            $validated['status'] = 'Pending';
        } else {
            $statusMap = [
                'pending' => 'Pending',
                'accepted' => 'Pending',
                'processing' => 'Stitching',
                'completed' => 'Delivered',
                'cancelled' => 'Cancelled',
            ];
            $lowerStatus = strtolower($validated['status']);
            if (array_key_exists($lowerStatus, $statusMap)) {
                $validated['status'] = $statusMap[$lowerStatus];
            }
        }

        unset($validated['image']);

        $order = Order::create($validated);

        return response()->json([
            'message' => 'Order created successfully',
            'order'   => $order
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        return response()->json($order);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'customer_id'   => 'sometimes|required|exists:customers,id',
            'tailor_id'     => 'nullable|exists:tailors,id',
            'service_id'    => 'nullable|exists:services,id',
            'delivery_date' => 'sometimes|required|date',
            'measurement'   => 'nullable|string',
            'image'         => 'nullable|image|max:2048',
            'status'        => 'sometimes|required|string|in:Pending,Cutting,Stitching,Finishing,Ready,Delivered,Cancelled,pending,accepted,processing,completed,cancelled',
            'dress_type'    => 'sometimes|required|string',
            'price'         => 'sometimes|required|numeric',
            'quantity'      => 'nullable|integer',
        ]);

        if ($request->hasFile('image')) {
            if ($order->design_image) {
                Storage::disk('public')->delete($order->design_image);
            }

            $image = $request->file('image');
            $path = $image->store('designs', 'public');
            $validated['design_image'] = $path;
        }

        if (isset($validated['status'])) {
            $statusMap = [
                'pending' => 'Pending',
                'accepted' => 'Pending',
                'processing' => 'Stitching',
                'completed' => 'Delivered',
                'cancelled' => 'Cancelled',
            ];
            $lowerStatus = strtolower($validated['status']);
            if (array_key_exists($lowerStatus, $statusMap)) {
                $validated['status'] = $statusMap[$lowerStatus];
            }
        }

        unset($validated['image']);

        $order->update($validated);

        return response()->json([
            'message' => 'Order updated successfully',
            'order'   => $order
        ]);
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

        return response()->json([
            'message' => 'Order deleted successfully'
        ]);
    }
}
