<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3 w-full">
            <div class="flex items-center gap-2 md:gap-3 min-w-0">
                <a href="{{ route('orders.index') }}" class="text-gray-500 hover:text-gray-700 transition shrink-0">
                    <svg class="h-5 w-5 md:h-6 md:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <h2 class="font-semibold text-sm sm:text-base md:text-xl text-gray-800 leading-tight truncate">
                    Order details: {{ $order->order_number }}
                </h2>
            </div>
            <div class="flex items-center gap-1.5 md:gap-2 shrink-0">
                <a href="{{ route('orders.edit', $order) }}"
                    class="inline-flex items-center px-2.5 py-1.5 md:px-4 md:py-2 border border-gray-300 text-xs md:text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-200 shadow-sm">
                    Edit Order
                </a>
                <button type="button" x-data=""
                    x-on:click.prevent="$dispatch('open-modal', 'confirm-order-deletion')"
                    style="background-color: #dc2626; color: #ffffff;"
                    class="inline-flex items-center px-2.5 py-1.5 md:px-4 md:py-2 border border-transparent text-xs md:text-sm font-medium rounded-md shadow-sm text-white hover:bg-red-750 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition duration-200">
                    Delete Order
                </button>

                <x-modal name="confirm-order-deletion" focusable>
                    <form method="post" action="{{ route('orders.destroy', $order) }}" class="p-6 text-left">
                        @csrf
                        @method('delete')

                        <h2 class="text-lg font-bold text-gray-900">
                            {{ __('Are you sure you want to delete this order?') }}
                        </h2>

                        <p class="mt-2 text-sm text-gray-650">
                            {{ __('Once this order is deleted, all of its data, specifications, and history will be permanently deleted.') }}
                        </p>

                        <div class="mt-6 flex justify-end gap-3">
                            <button type="button" x-on:click="$dispatch('close')"
                                class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-200 shadow-sm">
                                {{ __('Cancel') }}
                            </button>

                            <button type="submit" style="background-color: #dc2626; color: #ffffff;"
                                class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white hover:bg-red-750 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition duration-200">
                                {{ __('Delete Order') }}
                            </button>
                        </div>
                    </form>
                </x-modal>
            </div>
        </div>
    </x-slot>

    @if (session('success'))
        <div
            class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-lg flex items-center gap-3">
            <svg class="h-5 w-5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span class="text-sm font-medium">{{ session('success') }}</span>
        </div>
    @endif

    <!-- Progress Timeline Tracker -->
    @if ($order->status !== 'Cancelled')
        <div class="mb-6 bg-white p-4 sm:p-6 rounded-xl border border-gray-200/80 shadow-sm">
            <h3 class="text-xs sm:text-sm font-bold text-gray-400 uppercase tracking-wider mb-4 sm:mb-6">Order Progress
                Tracker</h3>

            @php
                $steps = [
                    'Pending',
                    'Measurement Taken',
                    'Cutting',
                    'Stitching',
                    'Quality Check',
                    'Ironing',
                    'Rack Storage',
                    'Ready',
                    'Delivered',
                ];
                $currentIndex = array_search($order->status, $steps);
                if ($currentIndex === false) {
                    $currentIndex = 0; // Default fallback
                }
            @endphp

            <!-- Desktop Horizontal Tracker (Visible on Desktop only) -->
            <div class="hidden md:flex relative items-center justify-between w-full">
                <!-- Line background -->
                <div class="absolute left-0 right-0 top-1/2 -translate-y-1/2 h-0.5 sm:h-1 bg-gray-100 -z-10 rounded">
                </div>
                <!-- Progress Line -->
                <div class="absolute left-0 top-1/2 -translate-y-1/2 h-0.5 sm:h-1 bg-blue-500 -z-10 rounded transition-all duration-500"
                    style="width: {{ ($currentIndex / (count($steps) - 1)) * 100 }}%"></div>

                @foreach ($steps as $index => $step)
                    <div class="flex flex-col items-center">
                        <div
                            class="w-6 h-6 sm:w-8 sm:h-8 md:w-10 md:h-10 rounded-full flex items-center justify-center border transition-all duration-300 {{ $index <= $currentIndex ? 'bg-blue-600 border-blue-600 text-white shadow-md shadow-blue-500/20' : 'bg-white border-gray-200 text-gray-400' }}">
                            @if ($index < $currentIndex)
                                <!-- Checkmark icon -->
                                <svg class="w-3.5 h-3.5 sm:w-4.5 sm:h-4.5 md:w-5.5 md:h-5.5" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            @else
                                <span class="text-[10px] sm:text-xs md:text-sm font-bold">{{ $index + 1 }}</span>
                            @endif
                        </div>
                        <span
                            class="mt-1.5 text-[8px] sm:text-[10px] md:text-xs font-semibold leading-tight text-center {{ $index <= $currentIndex ? 'text-blue-600 font-bold' : 'text-gray-400' }}">{{ $step }}</span>
                    </div>
                @endforeach
            </div>

            <!-- Mobile Vertical Tracker (Visible on Mobile only) -->
            <div class="md:hidden flex flex-col gap-4">
                @foreach ($steps as $index => $step)
                    @php
                        $isCompleted = $index < $currentIndex;
                        $isActive = $index === $currentIndex;
                    @endphp
                    <div class="flex items-center gap-3.5 relative">
                        <!-- Vertical Line connecting steps -->
                        @if ($index < count($steps) - 1)
                            <div
                                class="absolute left-[15px] top-[30px] w-0.5 h-[26px] {{ $index < $currentIndex ? 'bg-blue-500' : 'bg-gray-100' }}">
                            </div>
                        @endif

                        <!-- Step Circle -->
                        <div
                            class="w-8 h-8 rounded-full flex items-center justify-center border transition-all duration-300 z-10 {{ $isActive ? 'bg-blue-600 border-blue-600 text-white shadow-md shadow-blue-500/20 ring-4 ring-blue-100' : ($isCompleted ? 'bg-blue-500 border-blue-500 text-white' : 'bg-white border-gray-200 text-gray-400') }}">
                            @if ($isCompleted)
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="3">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            @else
                                <span class="text-xs font-bold">{{ $index + 1 }}</span>
                            @endif
                        </div>

                        <!-- Step Text -->
                        <div class="flex flex-col">
                            <span
                                class="text-xs sm:text-sm font-bold {{ $isActive ? 'text-blue-600' : ($isCompleted ? 'text-gray-800 font-semibold' : 'text-gray-450') }}">
                                {{ $step }}
                            </span>
                            @if ($isActive)
                                <span class="text-[9px] text-blue-500 font-semibold uppercase tracking-wider">Current
                                    Stage</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Production Workflow Control -->
        @if ($order->status !== 'Delivered')
            <div
                class="mb-6 bg-white p-5 sm:p-6 rounded-xl border border-gray-200/80 shadow-sm hover:shadow transition duration-200">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Production Workflow
                            Action</h3>
                        <p class="text-base sm:text-lg font-bold text-gray-900">
                            @if ($order->status === 'Pending')
                                Initial stage. Pending measurement.
                            @elseif($order->status === 'Measurement Taken')
                                Measurement has been taken. Ready for cutting.
                            @elseif($order->status === 'Cutting')
                                Cutting phase in progress.
                            @elseif($order->status === 'Stitching')
                                Stitching phase in progress.
                            @elseif($order->status === 'Quality Check')
                                Apparel undergoing Quality Check.
                            @elseif($order->status === 'Ironing')
                                Apparel undergoing Ironing.
                            @elseif($order->status === 'Rack Storage')
                                Awaiting Rack Location assignment.
                            @elseif($order->status === 'Ready')
                                Order is ready for pickup/delivery!
                            @endif
                        </p>
                        <p class="text-xs text-gray-500 mt-1">
                            Current Stage: <span class="font-bold text-blue-650">{{ $order->status }}</span>
                        </p>
                    </div>

                    <div class="shrink-0 w-full sm:w-auto">
                        @if ($order->status === 'Pending')
                            <form action="{{ route('orders.update-status', $order) }}" method="POST"
                                class="w-full sm:w-auto">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="Measurement Taken">
                                <button type="submit" style="background-color: #0d9488; color: #ffffff;"
                                    class="w-full inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500 transition duration-200">
                                    Mark Measurement Taken
                                </button>
                            </form>
                        @elseif($order->status === 'Measurement Taken')
                            <form action="{{ route('orders.update-status', $order) }}" method="POST"
                                class="w-full sm:w-auto">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="Cutting">
                                <button type="submit" style="background-color: #2563eb; color: #ffffff;"
                                    class="w-full inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-200">
                                    Send To Cutting
                                </button>
                            </form>
                        @elseif($order->status === 'Cutting')
                            <form action="{{ route('orders.update-status', $order) }}" method="POST"
                                class="w-full sm:w-auto">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="Stitching">
                                <button type="submit" style="background-color: #0284c7; color: #ffffff;"
                                    class="w-full inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-sky-500 transition duration-200">
                                    Complete Cutting
                                </button>
                            </form>
                        @elseif($order->status === 'Stitching')
                            <form action="{{ route('orders.update-status', $order) }}" method="POST"
                                class="w-full sm:w-auto">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="Quality Check">
                                <button type="submit" style="background-color: #4f46e5; color: #ffffff;"
                                    class="w-full inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-200">
                                    Complete Stitching
                                </button>
                            </form>
                        @elseif($order->status === 'Quality Check')
                            <form action="{{ route('orders.update-status', $order) }}" method="POST"
                                class="w-full sm:w-auto">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="Ironing">
                                <button type="submit" style="background-color: #059669; color: #ffffff;"
                                    class="w-full inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition duration-200">
                                    Approve Quality Check
                                </button>
                            </form>
                        @elseif($order->status === 'Ironing')
                            <form action="{{ route('orders.update-status', $order) }}" method="POST"
                                class="w-full sm:w-auto">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="Rack Storage">
                                <button type="submit" style="background-color: #9333ea; color: #ffffff;"
                                    class="w-full inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition duration-200">
                                    Complete Ironing
                                </button>
                            </form>
                        @elseif($order->status === 'Ready')
                            @php
                                $waReadyMessage = 'Your order is ready for pickup.';
                                if ($order->invoice) {
                                    $total = $order->invoice->total_amount;
                                    $advance = $order->invoice->advance_amount;
                                    $balance = $order->invoice->balance_amount;
                                    $rackName = $order->rackLocation?->rack_name ?? 'N/A';
                                    $rackNo = $order->rackLocation?->rack_no ?? 'N/A';
                                    $pdfUrl = URL::signedRoute('invoices.pdf', ['invoice' => $order->invoice->id]);
                                    $waReadyMessage = "Hello {$order->customer->name},\n\nYour order {$order->order_number} ({$order->dress_type}) is ready for pickup!\n\nInvoice Details:\n- Total Amount: $" .
                                        number_format($total, 2) .
                                        "\n- Advance Paid: $" .
                                        number_format($advance, 2) .
                                        "\n- Balance Due: $" .
                                        number_format($balance, 2) .
                                        "\n\nStorage Location: {$rackName} - Position {$rackNo}\n\nView/Download Invoice PDF: {$pdfUrl}\n\nThank you for choosing us!";
                                }
                            @endphp
                            <div
                                class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 w-full sm:w-auto">
                                <form action="{{ route('orders.delivered', $order) }}" method="POST"
                                    class="w-full sm:w-auto">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" style="background-color: #10b981; color: #ffffff;"
                                        class="w-full inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-semibold rounded-lg shadow-sm hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition duration-200 gap-2">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                        </svg>
                                        Mark Delivered
                                    </button>
                                </form>

                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $order->customer->phone) }}?text={{ urlencode($waReadyMessage) }}"
                                    target="_blank" style="background-color: #25d366; color: #ffffff;"
                                    class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-semibold rounded-lg shadow-sm hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition duration-200 gap-2">
                                    <svg class="h-4.5 w-4.5 fill-current" viewBox="0 0 24 24">
                                        <path
                                            d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.517 2.266 2.27 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.455L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.825 1.451 5.436 0 9.86-4.42 9.864-9.858.002-2.634-1.02-5.11-2.883-6.975C16.59 1.906 14.12 .883 11.487.883 6.056.883 1.63 5.302 1.627 10.74c-.001 1.764.463 3.487 1.347 5.024l-.993 3.626 3.71-.973c1.53.935 3.174 1.4 4.88 1.402h.001zm11.367-7.63c-.31-.155-1.837-.907-2.122-1.01-.285-.104-.493-.155-.7.155-.207.31-.8.155-1.01 1.24-.104.31-.208.31-.518.155-.31-.155-1.312-.484-2.5-.155-.92-.818-1.542-1.812-1.722-2.122-.18-.31-.02-.477.136-.632.14-.14.31-.362.466-.543.156-.18.208-.31.31-.518.104-.207.052-.388-.026-.543-.078-.155-.7-1.688-.96-2.31-.252-.61-.51-.527-.7-.527-.18 0-.389-.026-.596-.026-.208 0-.544.078-.83.388-.285.31-1.088 1.062-1.088 2.589 0 1.527 1.11 3.003 1.266 3.21.156.207 2.186 3.338 5.297 4.68.74.32 1.317.51 1.768.653.743.236 1.42.203 1.954.123.595-.088 1.837-.75 2.095-1.448.259-.699.259-1.294.182-1.423-.078-.129-.285-.207-.595-.362z" />
                                    </svg>
                                    Send WhatsApp Ready
                                </a>

                                <span
                                    class="w-full sm:w-auto inline-flex items-center justify-center px-3 py-1 rounded-full text-sm font-semibold border bg-indigo-50 text-indigo-850 border-indigo-200">
                                    Stored & Ready
                                </span>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Interactive Rack Grid -->
                @if ($order->status === 'Rack Storage' || $order->status === 'Ready')
                    <div class="mt-6 border-t border-gray-150 pt-6">
                        <h4 class="text-sm font-bold text-gray-800 mb-4 flex items-center gap-2">
                            <svg class="h-5 w-5 text-indigo-650" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                            Assign Storage Rack Location
                        </h4>

                        <form action="{{ route('orders.assign-rack', $order) }}" method="POST"
                            id="rack-assignment-form">
                            @csrf

                            <!-- Invoice Details Section -->
                            <div class="mb-5 bg-indigo-50/40 p-4 rounded-xl border border-indigo-100"
                                x-data="{ total: {{ $order->invoice ? $order->invoice->total_amount : ($order->price * $order->quantity) }}, advance: {{ $order->invoice ? $order->invoice->advance_amount : 0 }} }">
                                <h5
                                    class="text-xs font-bold text-indigo-900 uppercase tracking-wider mb-3 font-semibold">
                                    Invoice Details</h5>
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                    <div>
                                        <label for="total_amount"
                                            class="block text-xs font-semibold text-gray-700 mb-1">Total Amount
                                            ($)</label>
                                        <input type="number" step="0.01" name="total_amount" id="total_amount"
                                            required x-model.number="total"
                                            class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                    </div>
                                    <div>
                                        <label for="advance_amount"
                                            class="block text-xs font-semibold text-gray-700 mb-1">Advance Paid
                                            ($)</label>
                                        <input type="number" step="0.01" name="advance_amount"
                                            id="advance_amount" required x-model.number="advance"
                                            class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 mb-1">Balance Due
                                            ($)</label>
                                        <div class="block w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm font-bold text-rose-700"
                                            x-text="(total - advance).toFixed(2)">
                                            0.00
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="overflow-x-auto rounded-lg border border-gray-200">
                                <table class="min-w-full divide-y divide-gray-200 text-sm">
                                    <thead class="bg-gray-50 font-semibold text-gray-700">
                                        <tr>
                                            <th class="py-2.5 px-4 text-left">Rack</th>
                                            @for ($col = 1; $col <= 6; $col++)
                                                <th class="py-2.5 px-2 text-center">Position {{ $col }}</th>
                                            @endfor
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 bg-white">
                                        @foreach ($rackLocations as $rackName => $positions)
                                            <tr class="hover:bg-slate-50/50">
                                                <td class="py-3 px-4 font-bold text-gray-950 bg-gray-50/50">
                                                    {{ $rackName }}</td>
                                                @for ($col = 1; $col <= 6; $col++)
                                                    @php
                                                        $loc = $positions->firstWhere('rack_no', $col);
                                                        $isOccupied = $loc && $loc->orders->isNotEmpty();
                                                        $occupiedOrder = $isOccupied ? $loc->orders->first() : null;
                                                    @endphp
                                                    <td class="p-2 text-center border-l border-gray-200">
                                                        @if ($loc)
                                                            @if ($isOccupied)
                                                                <div
                                                                    class="flex flex-col items-center justify-center p-1 text-[10px] bg-rose-50 border border-rose-100 rounded text-rose-800">
                                                                    <span class="font-bold">Occupied</span>
                                                                    <a href="{{ route('orders.show', $occupiedOrder) }}"
                                                                        class="underline text-[9px] font-mono text-rose-650 hover:text-rose-800">{{ $occupiedOrder->order_number }}</a>
                                                                </div>
                                                            @else
                                                                <label
                                                                    class="flex flex-col items-center justify-center p-2 rounded border border-dashed border-gray-200 hover:border-indigo-400 hover:bg-indigo-50/20 cursor-pointer transition">
                                                                    <input type="radio" name="rack_location_id"
                                                                        value="{{ $loc->id }}" required
                                                                        class="h-4 w-4 text-indigo-650 border-gray-300 focus:ring-indigo-500">
                                                                    <span
                                                                        class="text-[10px] font-medium text-gray-400 mt-1">Select</span>
                                                                </label>
                                                            @endif
                                                        @else
                                                            <span class="text-xs text-gray-400">N/A</span>
                                                        @endif
                                                    </td>
                                                @endfor
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="flex justify-end mt-4">
                                <button type="submit"
                                    class="inline-flex items-center px-5 py-2.5 border border-transparent text-sm font-semibold rounded-lg shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-200"style="background-color:blue;">
                                    Save Rack Location & Mark Ready
                                </button>
                            </div>
                        </form>
                    </div>
                @endif
            </div>
        @endif
    @else
        <div class="mb-6 p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl flex items-center gap-3">
            <svg class="h-5.5 w-5.5 text-rose-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div>
                <p class="font-bold text-sm">Order Cancelled</p>
                <p class="text-xs text-rose-600 mt-0.5">This order has been marked as cancelled and production is
                    halted.</p>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8">
        <!-- Main Details Card -->
        <div class="lg:col-span-2 space-y-6 lg:space-y-8">
            <div class="bg-white rounded-xl border border-gray-200/80 shadow-sm overflow-hidden">
                <div
                    class="border-b border-gray-100 bg-gray-50/50 px-4 py-3 sm:px-6 sm:py-4 flex items-center justify-between">
                    <h3 class="font-bold text-gray-800 text-sm sm:text-base">Order Specifications</h3>
                    <span class="text-xs font-mono bg-gray-100 text-gray-600 px-2.5 py-1 rounded">ORD
                        #{{ $order->order_number }}</span>
                </div>
                <div class="p-4 sm:p-6 grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
                    <div>
                        <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider">Dress
                            Type</span>
                        <span
                            class="mt-1 block text-sm sm:text-base font-medium text-gray-900">{{ $order->dress_type }}</span>
                    </div>

                    <div>
                        <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider">Delivery
                            Date</span>
                        <span class="mt-1 block text-sm sm:text-base font-semibold text-blue-600">
                            {{ \Carbon\Carbon::parse($order->delivery_date)->format('F d, Y') }}
                        </span>
                    </div>

                    <div>
                        <span
                            class="block text-xs font-semibold text-gray-400 uppercase tracking-wider">Quantity</span>
                        <span
                            class="mt-1 block text-sm sm:text-base font-medium text-gray-900">{{ $order->quantity }}</span>
                    </div>

                    <div>
                        <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider">Total
                            Price</span>
                        <span
                            class="mt-1 block text-base sm:text-lg font-bold text-gray-900">${{ number_format($order->price, 2) }}</span>
                    </div>
                </div>
            </div>

            <!-- Custom Measurement Details -->
            <div class="bg-white rounded-xl border border-gray-200/80 shadow-sm overflow-hidden">
                <div class="border-b border-gray-100 bg-gray-50/50 px-4 py-3 sm:px-6 sm:py-4">
                    <h3 class="font-bold text-gray-800 text-sm sm:text-base">Measurement & Fitting Notes</h3>
                </div>
                <div class="p-4 sm:p-6">
                    @if ($order->measurement)
                        <div
                            class="bg-slate-50 border border-slate-100 rounded-lg p-3 sm:p-4 font-mono text-xs sm:text-sm text-slate-700 whitespace-pre-line leading-relaxed">
                            {{ $order->measurement }}
                        </div>
                    @else
                        <div class="text-center py-6 text-sm text-gray-400">
                            No custom measurement notes specified for this dress.
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar Info Cards -->
        <div class="space-y-6 lg:space-y-8">
            <!-- Storage Location Card -->
            @if ($order->status === 'Ready' && $order->rackLocation)
                <div class="bg-indigo-50/50 rounded-xl border border-indigo-200 shadow-sm overflow-hidden">
                    <div
                        class="border-b border-indigo-100 bg-indigo-50/80 px-4 py-3 sm:px-6 sm:py-4 flex items-center gap-2">
                        <svg class="h-5 w-5 text-indigo-605 shrink-0" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        <h3 class="font-bold text-indigo-900 text-sm sm:text-base">Storage Location</h3>
                    </div>
                    <div class="p-4 sm:p-6 text-center">
                        <div class="text-3xl font-black text-indigo-950 font-mono tracking-wide">
                            {{ $order->rackLocation->rack_name }}
                        </div>
                        <div class="text-xs font-semibold text-indigo-600 uppercase tracking-wider mt-1">
                            Position {{ $order->rackLocation->rack_no }}
                        </div>
                        <div
                            class="mt-4 p-2.5 bg-white/80 rounded-lg border border-indigo-100 text-xs text-indigo-700 font-medium">
                            Assigned on {{ $order->updated_at->format('M d, Y') }}
                        </div>
                    </div>
                </div>
            @endif

            <!-- Invoice & WhatsApp Notification Card -->
            @if (in_array($order->status, ['Ready', 'Delivered']) && $order->invoice)
                @php
                    $total = $order->invoice->total_amount;
                    $advance = $order->invoice->advance_amount;
                    $balance = $order->invoice->balance_amount;
                    $rackName = $order->rackLocation?->rack_name ?? 'N/A';
                    $rackNo = $order->rackLocation?->rack_no ?? 'N/A';

                    $pdfUrl = URL::signedRoute('invoices.pdf', ['invoice' => $order->invoice->id]);
                    $message =
                        "Hello {$order->customer->name},\n\nYour order {$order->order_number} ({$order->dress_type}) is ready for pickup!\n\nInvoice Details:\n- Total Amount: $" .
                        number_format($total, 2) .
                        "\n- Advance Paid: $" .
                        number_format($advance, 2) .
                        "\n- Balance Due: $" .
                        number_format($balance, 2) .
                        "\n\nStorage Location: {$rackName} - Position {$rackNo}\n\nView/Download Invoice PDF: {$pdfUrl}\n\nThank you for choosing us!";
                @endphp
                <div class="bg-white rounded-xl border border-gray-200/80 shadow-sm overflow-hidden"
                    x-data="{ message: {{ json_encode($message) }} }">
                    <div
                        class="border-b border-gray-100 bg-gray-50/50 px-4 py-3 sm:px-6 sm:py-4 flex items-center gap-2">
                        <svg class="h-5 w-5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <h3 class="font-bold text-gray-800 text-sm sm:text-base">Invoice & WhatsApp</h3>
                    </div>
                    <div class="p-4 sm:p-6 space-y-4">
                        <!-- Invoice Breakdown Table -->
                        <div
                            class="bg-slate-50 p-3 rounded-lg border border-slate-100 text-xs sm:text-sm text-slate-700 space-y-2">
                            <div class="flex justify-between">
                                <span class="font-medium text-gray-500">Total Amount:</span>
                                <span class="font-bold text-gray-900">${{ number_format($total, 2) }}</span>
                            </div>
                            <div class="flex justify-between border-t border-slate-200/60 pt-2">
                                <span class="font-medium text-gray-500">Advance Paid:</span>
                                <span class="font-bold text-teal-700">${{ number_format($advance, 2) }}</span>
                            </div>
                            <div class="flex justify-between border-t border-slate-200/60 pt-2 text-sm font-bold">
                                <span class="text-gray-700">Balance Due:</span>
                                <span class="text-rose-700">${{ number_format($balance, 2) }}</span>
                            </div>
                        </div>

                        <!-- WhatsApp Message customizer field -->
                        <div>
                            <label for="whatsapp_msg"
                                class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">WhatsApp
                                Message</label>
                            <textarea id="whatsapp_msg" x-model="message" rows="6"
                                class="w-full text-xs font-sans rounded-lg border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 text-gray-700 leading-relaxed"></textarea>
                        </div>

                        <!-- WhatsApp & PDF Action Buttons -->
                        <div class="flex flex-col sm:flex-row gap-3">
                            <a :href="'https://wa.me/{{ preg_replace('/[^0-9]/', '', $order->customer->phone) }}?text=' +
                            encodeURIComponent(message)"
                                target="_blank" style="background-color: #25d366; color: #ffffff;"
                                class="flex-1 inline-flex items-center justify-center px-4 py-2.5 border border-transparent text-sm font-semibold rounded-lg shadow-sm hover:opacity-95 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition duration-200 gap-2">
                                <svg class="h-4.5 w-4.5 fill-current" viewBox="0 0 24 24">
                                    <path
                                        d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.517 2.266 2.27 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.455L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.825 1.451 5.436 0 9.86-4.42 9.864-9.858.002-2.634-1.02-5.11-2.883-6.975C16.59 1.906 14.12 .883 11.487.883 6.056.883 1.63 5.302 1.627 10.74c-.001 1.764.463 3.487 1.347 5.024l-.993 3.626 3.71-.973c1.53.935 3.174 1.4 4.88 1.402h.001zm11.367-7.63c-.31-.155-1.837-.907-2.122-1.01-.285-.104-.493-.155-.7.155-.207.31-.8.155-1.01 1.24-.104.31-.208.31-.518.155-.31-.155-1.312-.484-2.5-.155-.92-.818-1.542-1.812-1.722-2.122-.18-.31-.02-.477.136-.632.14-.14.31-.362.466-.543.156-.18.208-.31.31-.518.104-.207.052-.388-.026-.543-.078-.155-.7-1.688-.96-2.31-.252-.61-.51-.527-.7-.527-.18 0-.389-.026-.596-.026-.208 0-.544.078-.83.388-.285.31-1.088 1.062-1.088 2.589 0 1.527 1.11 3.003 1.266 3.21.156.207 2.186 3.338 5.297 4.68.74.32 1.317.51 1.768.653.743.236 1.42.203 1.954.123.595-.088 1.837-.75 2.095-1.448.259-.699.259-1.294.182-1.423-.078-.129-.285-.207-.595-.362z" />
                                </svg>
                                WhatsApp
                            </a>
                            <a href="{{ URL::signedRoute('invoices.pdf', ['invoice' => $order->invoice->id]) }}"
                                target="_blank"
                                class="flex-1 inline-flex items-center justify-center px-4 py-2.5 border border-gray-300 text-sm font-semibold rounded-lg shadow-sm text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-200 gap-2">
                                <svg class="h-4.5 w-4.5 text-gray-500" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                Download PDF
                            </a>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Customer Card -->
            <div class="bg-white rounded-xl border border-gray-200/80 shadow-sm overflow-hidden">
                <div class="border-b border-gray-100 bg-gray-50/50 px-4 py-3 sm:px-6 sm:py-4">
                    <h3 class="font-bold text-gray-800 text-sm sm:text-base">Customer Details</h3>
                </div>
                <div class="p-4 sm:p-6 space-y-4">
                    <div>
                        <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider">Customer
                            Name</span>
                        <span class="mt-0.5 block text-sm font-bold text-gray-900">{{ $order->customer->name }}</span>
                    </div>

                    <div>
                        <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider">Phone</span>
                        <span
                            class="mt-0.5 block text-sm font-medium text-gray-700">{{ $order->customer->phone }}</span>
                    </div>

                    <div>
                        <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider">Email</span>
                        <span class="mt-0.5 block text-sm text-gray-600">{{ $order->customer->email ?? 'N/A' }}</span>
                    </div>

                    @php
                        $waMessage = urlencode(
                            "Hello {$order->customer->name},\n\nYour Order No: {$order->order_number}\n\nStatus: {$order->status}\n\nThank You.",
                        );
                    @endphp
                    <div class="pt-3 border-t border-gray-100">
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $order->customer->phone) }}?text={{ $waMessage }}"
                            target="_blank" style="background-color: #25d366; color: #ffffff;"
                            class="w-full inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-semibold rounded-lg shadow-sm hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition duration-200 gap-2">
                            <svg class="h-4.5 w-4.5 fill-current" viewBox="0 0 24 24">
                                <path
                                    d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.517 2.266 2.27 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.455L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.825 1.451 5.436 0 9.86-4.42 9.864-9.858.002-2.634-1.02-5.11-2.883-6.975C16.59 1.906 14.12 .883 11.487.883 6.056.883 1.63 5.302 1.627 10.74c-.001 1.764.463 3.487 1.347 5.024l-.993 3.626 3.71-.973c1.53.935 3.174 1.4 4.88 1.402h.001zm11.367-7.63c-.31-.155-1.837-.907-2.122-1.01-.285-.104-.493-.155-.7.155-.207.31-.8.155-1.01 1.24-.104.31-.208.31-.518.155-.31-.155-1.312-.484-2.5-.155-.92-.818-1.542-1.812-1.722-2.122-.18-.31-.02-.477.136-.632.14-.14.31-.362.466-.543.156-.18.208-.31.31-.518.104-.207.052-.388-.026-.543-.078-.155-.7-1.688-.96-2.31-.252-.61-.51-.527-.7-.527-.18 0-.389-.026-.596-.026-.208 0-.544.078-.83.388-.285.31-1.088 1.062-1.088 2.589 0 1.527 1.11 3.003 1.266 3.21.156.207 2.186 3.338 5.297 4.68.74.32 1.317.51 1.768.653.743.236 1.42.203 1.954.123.595-.088 1.837-.75 2.095-1.448.259-.699.259-1.294.182-1.423-.078-.129-.285-.207-.595-.362z" />
                            </svg>
                            WhatsApp Customer
                        </a>
                    </div>

                    <div class="pt-3 border-t border-gray-100 flex justify-end">
                        <a href="{{ route('customers.index', ['search' => $order->customer->phone]) }}"
                            class="text-xs font-bold text-blue-600 hover:text-blue-800 transition">
                            View Customer Record &rarr;
                        </a>
                    </div>
                </div>
            </div>

            <!-- Tailor & Service Card -->
            <div class="bg-white rounded-xl border border-gray-200/80 shadow-sm overflow-hidden">
                <div class="border-b border-gray-100 bg-gray-50/50 px-4 py-3 sm:px-6 sm:py-4">
                    <h3 class="font-bold text-gray-800 text-sm sm:text-base">Assignments & Services</h3>
                </div>
                <div class="p-4 sm:p-6 space-y-4">
                    <div>
                        <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider">Assigned
                            Tailor Shop</span>
                        <span class="mt-0.5 block text-sm font-semibold text-gray-900">
                            {{ $order->tailor ? $order->tailor->shop_name : 'Unassigned' }}
                        </span>
                    </div>

                    <div>
                        <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider">Service
                            Reference</span>
                        <span class="mt-0.5 block text-sm font-medium text-gray-700">
                            {{ $order->service ? $order->service->service_name : 'None' }}
                            @if ($order->service)
                                <span
                                    class="text-xs text-gray-400">(${{ number_format($order->service->price, 2) }})</span>
                            @endif
                        </span>
                    </div>
                </div>
            </div>

            <!-- Design Preview Card -->
            <div class="bg-white rounded-xl border border-gray-200/80 shadow-sm overflow-hidden">
                <div class="border-b border-gray-100 bg-gray-50/50 px-4 py-3 sm:px-6 sm:py-4">
                    <h3 class="font-bold text-gray-800 text-sm sm:text-base">Design Image / Sketch</h3>
                </div>
                <div class="p-4 sm:p-6 flex flex-col items-center justify-center">
                    @if ($order->design_image)
                        <a href="{{ asset('storage/' . $order->design_image) }}" target="_blank"
                            class="group relative block rounded-lg overflow-hidden border border-gray-200">
                            <img src="{{ asset('storage/' . $order->design_image) }}" alt="Design Sketch"
                                class="max-h-60 w-auto object-cover group-hover:scale-105 transition duration-200">
                            <div
                                class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center text-white text-xs font-semibold">
                                View Full Image
                            </div>
                        </a>
                    @else
                        <div class="text-center py-6 sm:py-8">
                            <svg class="mx-auto h-10 w-10 sm:h-12 sm:w-12 text-gray-350" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <p class="mt-2 text-xs text-gray-400 font-medium">No design sketch uploaded.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
