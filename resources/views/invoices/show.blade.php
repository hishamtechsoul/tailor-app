<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Invoice Details') }} - #INV-{{ $invoice->id }}
            </h2>
            <a href="{{ route('invoices.index') }}"
                class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                &larr; Back to Invoices
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Invoice Main Card -->
            <div class="bg-white shadow-sm rounded-xl border border-gray-200/80 overflow-hidden">
                <div class="bg-slate-50/50 border-b border-gray-100 p-6 flex flex-col sm:flex-row justify-between gap-4">
                    <div>
                        <div class="text-xs font-bold text-indigo-600 uppercase tracking-wider">Invoice</div>
                        <h3 class="text-2xl font-black text-gray-900 mt-0.5">#INV-{{ $invoice->id }}</h3>
                        <p class="text-xs text-gray-500 mt-1">Generated on {{ $invoice->created_at->format('M d, Y, h:i A') }}</p>
                    </div>
                    <div class="sm:text-right">
                        <div class="text-xs font-bold text-gray-400 uppercase tracking-wider">Order Reference</div>
                        <div class="text-base font-bold text-indigo-700 mt-0.5">
                            <a href="{{ route('orders.show', $invoice->order) }}" class="hover:underline">
                                {{ $invoice->order->order_number }}
                            </a>
                        </div>
                        <span class="inline-flex items-center mt-1 px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $invoice->order->status === 'Delivered' ? 'bg-emerald-100 text-emerald-800' : 'bg-blue-100 text-blue-800' }}">
                            {{ $invoice->order->status }}
                        </span>
                    </div>
                </div>

                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Client Details -->
                    <div class="space-y-4">
                        <h4 class="text-sm font-bold text-gray-800 uppercase tracking-wider border-b border-gray-100 pb-2">
                            Bill To
                        </h4>
                        <div>
                            <span class="block text-xs font-medium text-gray-400">Customer Name</span>
                            <span class="text-sm font-bold text-gray-900">{{ $invoice->order->customer->name }}</span>
                        </div>
                        <div>
                            <span class="block text-xs font-medium text-gray-400">Phone Number</span>
                            <span class="text-sm font-semibold text-gray-900">{{ $invoice->order->customer->phone }}</span>
                        </div>
                        @if($invoice->order->customer->email)
                            <div>
                                <span class="block text-xs font-medium text-gray-400">Email Address</span>
                                <span class="text-sm text-gray-900">{{ $invoice->order->customer->email }}</span>
                            </div>
                        @endif
                        @if($invoice->order->customer->address)
                            <div>
                                <span class="block text-xs font-medium text-gray-400">Billing Address</span>
                                <span class="text-sm text-gray-900 block whitespace-pre-line">{{ $invoice->order->customer->address }}</span>
                            </div>
                        @endif
                    </div>

                    <!-- Order Details -->
                    <div class="space-y-4">
                        <h4 class="text-sm font-bold text-gray-800 uppercase tracking-wider border-b border-gray-100 pb-2">
                            Order Specifications
                        </h4>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <span class="block text-xs font-medium text-gray-400">Dress Type</span>
                                <span class="text-sm font-semibold text-gray-900">{{ $invoice->order->dress_type }}</span>
                            </div>
                            <div>
                                <span class="block text-xs font-medium text-gray-400">Quantity</span>
                                <span class="text-sm font-semibold text-gray-900">{{ $invoice->order->quantity }}</span>
                            </div>
                            @if($invoice->order->service)
                                <div>
                                    <span class="block text-xs font-medium text-gray-400">Service</span>
                                    <span class="text-sm font-semibold text-gray-900">{{ $invoice->order->service->name }}</span>
                                </div>
                            @endif
                            @if($invoice->order->tailor)
                                <div>
                                    <span class="block text-xs font-medium text-gray-400">Assigned Tailor</span>
                                    <span class="text-sm font-semibold text-gray-900">{{ $invoice->order->tailor->name }}</span>
                                </div>
                            @endif
                            @if($invoice->order->rackLocation)
                                <div class="col-span-2">
                                    <span class="block text-xs font-medium text-gray-400">Storage Location</span>
                                    <span class="text-sm font-bold text-gray-900">
                                        {{ $invoice->order->rackLocation->rack_name }} - Position {{ $invoice->order->rackLocation->rack_no }}
                                    </span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Financial breakdown table -->
                <div class="border-t border-gray-200">
                    <div class="bg-gray-50/50 p-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                        <div class="w-full md:max-w-xs space-y-2.5">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500 font-medium">Total Amount:</span>
                                <span class="font-bold text-gray-900">${{ number_format($invoice->total_amount, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500 font-medium">Advance Paid:</span>
                                <span class="font-bold text-teal-600">${{ number_format($invoice->advance_amount, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-base font-black border-t border-gray-200 pt-2.5">
                                <span class="text-gray-800">Balance Due:</span>
                                <span class="text-rose-600">${{ number_format($invoice->balance_amount, 2) }}</span>
                            </div>
                        </div>

                        <!-- Actions block -->
                        <div class="flex flex-wrap gap-3 w-full md:w-auto">
                            <!-- Download PDF (Signed URL or direct) -->
                            <a href="{{ URL::signedRoute('invoices.pdf', ['invoice' => $invoice->id]) }}"
                                target="_blank"
                                class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-semibold rounded-lg text-gray-700 bg-white hover:bg-gray-50 shadow-sm transition gap-2">
                                <svg class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                View PDF Invoice
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- WhatsApp card -->
            @php
                $rackName = $invoice->order->rackLocation?->rack_name ?? 'N/A';
                $rackNo = $invoice->order->rackLocation?->rack_no ?? 'N/A';
                $pdfUrl = URL::signedRoute('invoices.pdf', ['invoice' => $invoice->id]);
                $message =
                    "Hello {$invoice->order->customer->name},\n\nYour order {$invoice->order->order_number} ({$invoice->order->dress_type}) is ready for pickup!\n\nInvoice Details:\n- Total Amount: $" .
                    number_format($invoice->total_amount, 2) .
                    "\n- Advance Paid: $" .
                    number_format($invoice->advance_amount, 2) .
                    "\n- Balance Due: $" .
                    number_format($invoice->balance_amount, 2) .
                    "\n\nStorage Location: {$rackName} - Position {$rackNo}\n\nView/Download Invoice PDF: {$pdfUrl}\n\nThank you for choosing us!";
            @endphp
            <div class="bg-white rounded-xl border border-gray-200/80 shadow-sm overflow-hidden"
                x-data="{ message: {{ json_encode($message) }} }">
                <div class="border-b border-gray-100 bg-gray-50/50 px-6 py-4 flex items-center gap-2">
                    <svg class="h-5 w-5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9l-1.9 1.9A1 1 0 016 22V18H4a2 2 0 01-2-2V10a2 2 0 012-2h12V4a2 2 0 012-2h2a2 2 0 012 2v4h-4z" />
                    </svg>
                    <h3 class="font-bold text-gray-800 text-sm sm:text-base">WhatsApp Notification</h3>
                </div>
                <div class="p-6 space-y-4">
                    <div>
                        <label for="whatsapp_msg" class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">
                            WhatsApp Message Details
                        </label>
                        <textarea id="whatsapp_msg" x-model="message" rows="7"
                            class="w-full text-xs font-sans rounded-lg border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 text-gray-700 leading-relaxed"></textarea>
                    </div>

                    <a :href="'https://wa.me/{{ preg_replace('/[^0-9]/', '', $invoice->order->customer->phone) }}?text=' + encodeURIComponent(message)"
                        target="_blank" style="background-color: #25d366; color: #ffffff;"
                        class="w-full inline-flex items-center justify-center px-4 py-2.5 border border-transparent text-sm font-semibold rounded-lg shadow-sm hover:opacity-95 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition duration-200 gap-2">
                        <svg class="h-4.5 w-4.5 fill-current" viewBox="0 0 24 24">
                            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.517 2.266 2.27 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.455L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.825 1.451 5.436 0 9.86-4.42 9.864-9.858.002-2.634-1.02-5.11-2.883-6.975C16.59 1.906 14.12 .883 11.487.883 6.056.883 1.63 5.302 1.627 10.74c-.001 1.764.463 3.487 1.347 5.024l-.993 3.626 3.71-.973c1.53.935 3.174 1.4 4.88 1.402h.001zm11.367-7.63c-.31-.155-1.837-.907-2.122-1.01-.285-.104-.493-.155-.7.155-.207.31-.8.155-1.01 1.24-.104.31-.208.31-.518.155-.31-.155-1.312-.484-2.5-.155-.92-.818-1.542-1.812-1.722-2.122-.18-.31-.02-.477.136-.632.14-.14.31-.362.466-.543.156-.18.208-.31.31-.518.104-.207.052-.388-.026-.543-.078-.155-.7-1.688-.96-2.31-.252-.61-.51-.527-.7-.527-.18 0-.389-.026-.596-.026-.208 0-.544.078-.83.388-.285.31-1.088 1.062-1.088 2.589 0 1.527 1.11 3.003 1.266 3.21.156.207 2.186 3.338 5.297 4.68.74.32 1.317.51 1.768.653.743.236 1.42.203 1.954.123.595-.088 1.837-.75 2.095-1.448.259-.699.259-1.294.182-1.423-.078-.129-.285-.207-.595-.362z" />
                        </svg>
                        Send Invoice via WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
