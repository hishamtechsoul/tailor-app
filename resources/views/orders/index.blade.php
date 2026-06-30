<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Orders') }}
            </h2>
            <a href="{{ route('orders.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-200">
                Add Order
            </a>
        </div>
    </x-slot>

    @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-lg flex items-center gap-3">
            <svg class="h-5 w-5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span class="text-sm font-medium">{{ session('success') }}</span>
        </div>
    @endif

    <!-- Search & Filter Controls -->
    <div class="mb-6 bg-white p-4 rounded-xl border border-gray-200/80 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4" style="overflow:auto">
        <form action="{{ route('orders.index') }}" method="GET" class="flex flex-1 items-center gap-2 max-w-md w-full">
            <div class="relative w-full">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input type="text" name="search" value="{{ $search }}" placeholder="Search by ORD #, dress type, customer name/phone..."
                       class="pl-10 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
            </div>
            @if($status)
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <button type="submit" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500">
                Search
            </button>
            @if($search)
                <a href="{{ route('orders.index', ['status' => $status]) }}" class="text-sm text-gray-500 hover:text-gray-700 underline">Clear</a>
            @endif
        </form>

        <!-- Status Filter Badge Group -->
        <div class="flex flex-wrap gap-1.5 items-center">
            <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider mr-2">Filter:</span>
            <a href="{{ route('orders.index', ['search' => $search]) }}"
               class="px-3 py-1 rounded-full text-xs font-semibold border transition {{ !$status ? 'bg-blue-600 text-white border-blue-600' : 'bg-gray-50 text-gray-600 border-gray-200 hover:bg-gray-100' }}">
                All
            </a>
            @foreach(['Pending', 'Measurement Taken', 'Cutting', 'Stitching', 'Quality Check', 'Ironing', 'Rack Storage', 'Ready', 'Delivered', 'Cancelled'] as $st)
                <a href="{{ route('orders.index', ['search' => $search, 'status' => $st]) }}"
                   class="px-3 py-1 rounded-full text-xs font-semibold border transition {{ $status === $st ? 'bg-blue-600 text-white border-blue-600' : 'bg-gray-50 text-gray-600 border-gray-200 hover:bg-gray-100' }}">
                    {{ $st }}
                </a>
            @endforeach
        </div>
    </div>

    <!-- Orders Table Container -->
    <div class="bg-white shadow-sm rounded-xl border border-gray-200/80 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="py-3.5 pl-6 pr-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">ORD #</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Customer</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Dress Type</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Qty</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Price</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Delivery Date</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        <th scope="col" class="relative py-3.5 pl-3 pr-6 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @forelse($orders as $order)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="whitespace-nowrap py-4 pl-6 pr-3 text-sm font-bold text-blue-600">
                                <a href="{{ route('orders.show', $order) }}">{{ $order->order_number }}</a>
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm">
                                <div class="font-semibold text-gray-900">{{ $order->customer->name }}</div>
                                <div class="text-xs text-gray-500">{{ $order->customer->phone }}</div>
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-700">{{ $order->dress_type }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $order->quantity }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm font-semibold text-gray-900">${{ number_format($order->price, 2) }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                {{ \Carbon\Carbon::parse($order->delivery_date)->format('M d, Y') }}
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm">
                                @php
                                    $statusColors = [
                                        'Pending' => 'bg-amber-50 text-amber-800 border-amber-200',
                                        'Measurement Taken' => 'bg-teal-50 text-teal-800 border-teal-200',
                                        'Cutting' => 'bg-sky-50 text-sky-800 border-sky-200',
                                        'Stitching' => 'bg-blue-50 text-blue-800 border-blue-200',
                                        'Quality Check' => 'bg-orange-50 text-orange-800 border-orange-200',
                                        'Ironing' => 'bg-purple-50 text-purple-800 border-purple-200',
                                        'Rack Storage' => 'bg-pink-50 text-pink-800 border-pink-200',
                                        'Ready' => 'bg-indigo-50 text-indigo-800 border-indigo-200',
                                        'Delivered' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                        'Cancelled' => 'bg-rose-50 text-rose-800 border-rose-200',
                                    ];
                                    $colorClass = $statusColors[$order->status] ?? 'bg-gray-50 text-gray-800 border-gray-200';
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $colorClass }}">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap py-4 pl-3 pr-6 text-right text-sm font-medium space-x-2">
                                <a href="{{ route('orders.show', $order) }}" class="text-blue-600 hover:text-blue-900 transition">View</a>
                                <a href="{{ route('orders.edit', $order) }}" class="text-indigo-600 hover:text-indigo-900 transition">Edit</a>
                                <button type="button"
                                        x-data=""
                                        x-on:click.prevent="$dispatch('open-modal', 'confirm-order-deletion-{{ $order->id }}')"
                                        class="text-rose-600 hover:text-rose-900 transition font-medium">
                                    Delete
                                </button>

                                <x-modal name="confirm-order-deletion-{{ $order->id }}" focusable>
                                    <form method="post" action="{{ route('orders.destroy', $order) }}" class="p-6 text-left">
                                        @csrf
                                        @method('delete')

                                        <h2 class="text-lg font-bold text-gray-900">
                                            {{ __('Are you sure you want to delete order ') }} {{ $order->order_number }}?
                                        </h2>

                                        <p class="mt-2 text-sm text-gray-600">
                                            {{ __('Once this order is deleted, all of its data, specifications, and history will be permanently deleted.') }}
                                        </p>

                                        <div class="mt-6 flex justify-end gap-3">
                                            <button type="button"
                                                    x-on:click="$dispatch('close')"
                                                    class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-200 shadow-sm">
                                                {{ __('Cancel') }}
                                            </button>

                                            <button type="submit"
                                                    style="background-color: #dc2626; color: #ffffff;"
                                                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white hover:bg-red-750 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition duration-200">
                                                {{ __('Delete Order') }}
                                            </button>
                                        </div>
                                    </form>
                                </x-modal>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-sm text-gray-500">
                                <div class="flex flex-col items-center justify-center">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                    </svg>
                                    <p class="mt-4 text-sm text-gray-500 font-semibold">No Orders Found</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($orders->hasPages())
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50/50">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
