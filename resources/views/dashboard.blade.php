<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <!-- Dashboard Widgets Grid -->
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
        <!-- Card 1: Total Customers -->
        <div
            class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-200/80 p-6 hover:shadow-md transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Total Customers</p>
                    <h3 class="mt-2 text-3xl font-bold text-gray-900">{{ $totalCustomers }}</h3>
                </div>
                <div class="p-3 bg-blue-50 text-blue-600 rounded-xl">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Card 2: Total Orders -->
        <div
            class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-200/80 p-6 hover:shadow-md transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Total Orders</p>
                    <h3 class="mt-2 text-3xl font-bold text-gray-900">{{ $totalOrders }}</h3>
                </div>
                <div class="p-3 bg-emerald-50 text-emerald-600 rounded-xl">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Card 3: Pending Orders -->
        <div
            class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-200/80 p-6 hover:shadow-md transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Pending Orders</p>
                    <h3 class="mt-2 text-3xl font-bold text-gray-900">{{ $pendingOrders }}</h3>
                </div>
                <div class="p-3 bg-amber-50 text-amber-600 rounded-xl">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Card 4: Completed Orders -->
        <div
            class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-200/80 p-6 hover:shadow-md transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Completed Orders</p>
                    <h3 class="mt-2 text-3xl font-bold text-gray-900">{{ $completedOrders }}</h3>
                </div>
                <div class="p-3 bg-teal-50 text-teal-600 rounded-xl">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Card 5: Today's Revenue -->
        <div
            class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-200/80 p-6 hover:shadow-md transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Today's Revenue</p>
                    <h3 class="mt-2 text-3xl font-bold text-gray-900">₹{{ number_format($todayRevenue, 2) }}</h3>
                </div>
                <div class="p-3 bg-purple-50 text-purple-600 rounded-xl flex items-center justify-center">
                    <span class="text-xl font-bold">₹</span>
                </div>
            </div>
        </div>

        <!-- Card 6: Monthly Revenue -->
        <div
            class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-200/80 p-6 hover:shadow-md transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Monthly Revenue</p>
                    <h3 class="mt-2 text-3xl font-bold text-gray-900">₹{{ number_format($monthlyRevenue, 2) }}</h3>
                </div>
                <div class="p-3 bg-pink-50 text-pink-600 rounded-xl flex items-center justify-center">
                    <span class="text-xl font-bold">₹</span>
                </div>
            </div>
        </div>

        <!-- Card 7: Active Tailors -->
        <div
            class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-200/80 p-6 hover:shadow-md transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Active Tailors</p>
                    <h3 class="mt-2 text-3xl font-bold text-gray-900">{{ $activeTailors }}</h3>
                </div>
                <div class="p-3 bg-slate-50 text-slate-600 rounded-xl">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M14.121 14.121L19 19m-4.879-4.879l-1.414-1.414M12 12L3 3m9 9v11m0-11H1m13.121-1.121L19 5m-4.879 4.879l-1.414 1.414M12 12L3 21" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Card 8: Appointments Today -->
        <div
            class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-200/80 p-6 hover:shadow-md transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Appointments Today</p>
                    <h3 class="mt-2 text-3xl font-bold text-gray-900">{{ $appointmentsToday }}</h3>
                </div>
                <div class="p-3 bg-sky-50 text-sky-600 rounded-xl">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Orders Table -->
    <div class="bg-white shadow-sm rounded-xl border border-gray-200/80 mt-8 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-200 bg-gray-50/50 flex items-center justify-between">
            <h3 class="text-base font-semibold leading-6 text-gray-900">Recent Orders</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col"
                            class="py-3.5 pl-6 pr-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Order No</th>
                        <th scope="col"
                            class="px-3 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Customer</th>
                        <th scope="col"
                            class="px-3 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Dress Type</th>
                        <th scope="col"
                            class="px-3 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Quantity</th>
                        <th scope="col"
                            class="px-3 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Amount</th>
                        <th scope="col"
                            class="px-3 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @forelse($orders ?? [] as $order)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="whitespace-nowrap py-4 pl-6 pr-3 text-sm font-medium text-gray-900">
                                {{ $order->order_number }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $order->customer->name }}
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $order->dress_type }}
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $order->quantity }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm font-semibold text-gray-900">
                                ₹{{ number_format($order->price * $order->quantity, 2) }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm">
                                @php
                                    $statusClasses = match ($order->status) {
                                        'Pending' => 'bg-amber-50 text-amber-700 border-amber-200/60',
                                        'Cutting' => 'bg-blue-50 text-blue-700 border-blue-200/60',
                                        'Stitching' => 'bg-indigo-50 text-indigo-700 border-indigo-200/60',
                                        'Finishing' => 'bg-purple-50 text-purple-700 border-purple-200/60',
                                        'Ready' => 'bg-sky-50 text-sky-700 border-sky-200/60',
                                        'Delivered' => 'bg-emerald-50 text-emerald-700 border-emerald-200/60',
                                        'Cancelled' => 'bg-rose-50 text-rose-700 border-rose-200/60',
                                        default => 'bg-gray-50 text-gray-700 border-gray-200/60',
                                    };
                                @endphp
                                <span
                                    class="inline-flex items-center rounded-md px-2.5 py-0.5 text-xs font-medium border {{ $statusClasses }}">
                                    {{ $order->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-sm text-gray-500">
                                <div class="flex flex-col items-center justify-center">
                                    <svg class="mx-auto h-8 w-8 text-gray-400" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                    </svg>
                                    <p class="mt-2 text-sm text-gray-500 font-medium">No Orders Found</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
