<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Tailor;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Show the application dashboard.
     */
    public function dashboard()
    {
        return view('dashboard', [
            'totalCustomers'    => Customer::count(),
            'totalOrders'       => Order::count(),
            'pendingOrders'     => Order::where('status', 'Pending')->count(),
            'completedOrders'   => Order::where('status', 'Delivered')->count(),
            'todayRevenue'      => (float) Order::whereDate('created_at', today())->sum(DB::raw('price * quantity')),
            'monthlyRevenue'    => (float) Order::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->sum(DB::raw('price * quantity')),
            'activeTailors'     => Tailor::count(),
            'appointmentsToday' => Appointment::whereDate('appointment_date', today())->count(),
            'orders'            => Order::with(['customer'])->latest('id')->take(10)->get(),
        ]);
    }
}
