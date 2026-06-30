<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Search customers by name or phone
     */
    public function search(Request $request)
    {
        $search = $request->query('q');

        if (!$search || strlen($search) < 2) {
            return response()->json(['customers' => []]);
        }

        $customers = Customer::where('name', 'like', '%' . $search . '%')
            ->orWhere('phone', 'like', '%' . $search . '%')
            ->select('id', 'name', 'phone', 'email', 'gender', 'selected_item')
            ->limit(10)
            ->get();

        return response()->json(['customers' => $customers]);
    }

    /**
     * Get customer measurements
     */
    public function measurements($customerId)
    {
        $customer = Customer::findOrFail($customerId);
        $measurements = $customer->measurements()->latest()->first();

        return response()->json([
            'measurements' => $measurements ? [$measurements->toArray()] : []
        ]);
    }
}
