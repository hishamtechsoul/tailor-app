<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Invoices') }}
        </h2>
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

    <!-- Search Control -->
    <div
        class="mb-6 bg-white p-4 rounded-xl border border-gray-200/80 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
        <form action="{{ route('invoices.index') }}" method="GET"
            class="flex flex-1 items-center gap-2 max-w-md w-full">
            <div class="relative w-full">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input type="text" name="search" value="{{ $search }}"
                    placeholder="Search by Order #, customer name/phone..."
                    class="pl-10 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
            </div>
            <button type="submit"
                class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500">
                Search
            </button>
            @if ($search)
                <a href="{{ route('invoices.index') }}"
                    class="text-sm text-gray-500 hover:text-gray-700 underline">Clear</a>
            @endif
        </form>
    </div>

    <!-- Invoices Table Container -->
    <div class="bg-white shadow-sm rounded-xl border border-gray-200/80 overflow-hidden" x-data="{ openInvoiceId: null }">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col"
                            class="py-3.5 pl-6 pr-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Invoice #</th>
                        <th scope="col"
                            class="px-3 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Order #</th>
                        <th scope="col"
                            class="px-3 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Customer</th>
                        <th scope="col"
                            class="px-3 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Total</th>
                        <th scope="col"
                            class="px-3 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Paid</th>
                        <th scope="col"
                            class="px-3 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Balance</th>
                        <th scope="col"
                            class="px-3 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Created At</th>
                        <th scope="col"
                            class="relative py-3.5 pl-3 pr-6 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @forelse($invoices as $invoice)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="whitespace-nowrap py-4 pl-6 pr-3 text-sm font-bold text-gray-900">
                                #INV-{{ $invoice->id }}
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm font-semibold text-blue-600">
                                <a href="{{ route('orders.show', $invoice->order) }}" class="hover:underline">
                                    {{ $invoice->order->order_number }}
                                </a>
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm">
                                <div class="font-semibold text-gray-900">{{ $invoice->order->customer->name }}</div>
                                <div class="text-xs text-gray-500">{{ $invoice->order->customer->phone }}</div>
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm font-medium text-gray-900">
                                ${{ number_format($invoice->total_amount, 2) }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-teal-650 font-semibold">
                                ${{ number_format($invoice->advance_amount, 2) }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-rose-655 font-bold">
                                ${{ number_format($invoice->balance_amount, 2) }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                {{ $invoice->created_at->format('M d, Y') }}
                            </td>
                            <td class="whitespace-nowrap py-4 pl-3 pr-6 text-right text-sm font-semibold space-x-3">
                                <a href="{{ route('invoices.show', $invoice) }}"
                                    class="inline-flex items-center text-blue-650 hover:text-blue-900 transition">
                                    View
                                </a>
                                <a href="{{ URL::signedRoute('invoices.pdf', ['invoice' => $invoice->id]) }}"
                                    target="_blank"
                                    class="inline-flex items-center text-indigo-600 hover:text-indigo-900 transition">
                                    PDF
                                </a>
                                <button type="button"
                                    @click="openInvoiceId = (openInvoiceId === {{ $invoice->id }} ? null : {{ $invoice->id }})"
                                    class="inline-flex items-center text-emerald-600 hover:text-emerald-950 transition">
                                    <svg class="h-4 w-4 mr-1 fill-current" viewBox="0 0 24 24">
                                        <path
                                            d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.517 2.266 2.27 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.455L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.825 1.451 5.436 0 9.86-4.42 9.864-9.858.002-2.634-1.02-5.11-2.883-6.975C16.59 1.906 14.12 .883 11.487.883 6.056.883 1.63 5.302 1.627 10.74c-.001 1.764.463 3.487 1.347 5.024l-.993 3.626 3.71-.973c1.53.935 3.174 1.4 4.88 1.402h.001zm11.367-7.63c-.31-.155-1.837-.907-2.122-1.01-.285-.104-.493-.155-.7.155-.207.31-.8.155-1.01 1.24-.104.31-.208.31-.518.155-.31-.155-1.312-.484-2.5-.155-.92-.818-1.542-1.812-1.722-2.122-.18-.31-.02-.477.136-.632.14-.14.31-.362.466-.543.156-.18.208-.31.31-.518.104-.207.052-.388-.026-.543-.078-.155-.7-1.688-.96-2.31-.252-.61-.51-.527-.7-.527-.18 0-.389-.026-.596-.026-.208 0-.544.078-.83.388-.285.31-1.088 1.062-1.088 2.589 0 1.527 1.11 3.003 1.266 3.21.156.207 2.186 3.338 5.297 4.68.74.32 1.317.51 1.768.653.743.236 1.42.203 1.954.123.595-.088 1.837-.75 2.095-1.448.259-.699.259-1.294.182-1.423-.078-.129-.285-.207-.595-.362z" />
                                    </svg>
                                    WhatsApp
                                </button>
                                <form action="{{ route('invoices.destroy', $invoice) }}" method="POST"
                                    class="inline-block"
                                    onsubmit="return confirm('Are you sure you want to delete this invoice?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="text-rose-600 hover:text-rose-900 transition">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>

                        <!-- Expandable WhatsApp Editor Panel -->
                        <tr x-show="openInvoiceId === {{ $invoice->id }}" x-cloak class="bg-slate-50/70">
                            <td colspan="8" class="px-6 py-4 border-t border-b border-gray-150">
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
                                <div class="max-w-2xl" x-data="{ msgText: {{ json_encode($message) }} }">
                                    <div class="flex flex-col gap-3">
                                        <div>
                                            <span
                                                class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Preview
                                                & Customize Invoice Message</span>
                                            <textarea x-model="msgText" rows="5"
                                                class="w-full text-xs font-sans rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-gray-700 leading-relaxed"></textarea>
                                        </div>
                                        <div class="flex justify-end gap-3">
                                            <button type="button" @click="openInvoiceId = null"
                                                class="px-4 py-2 border border-gray-300 text-xs font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition">
                                                Cancel
                                            </button>
                                            <a :href="'https://wa.me/{{ preg_replace('/[^0-9]/', '', $invoice->order->customer->phone) }}?text=' +
                                            encodeURIComponent(msgText)"
                                                target="_blank" style="background-color: #25d366; color: #ffffff;"
                                                class="inline-flex items-center px-4 py-2 text-xs font-semibold rounded-lg shadow-sm hover:opacity-95 transition gap-2">
                                                <svg class="h-4 w-4 fill-current" viewBox="0 0 24 24">
                                                    <path
                                                        d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.517 2.266 2.27 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.455L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.825 1.451 5.436 0 9.86-4.42 9.864-9.858.002-2.634-1.02-5.11-2.883-6.975C16.59 1.906 14.12 .883 11.487.883 6.056.883 1.63 5.302 1.627 10.74c-.001 1.764.463 3.487 1.347 5.024l-.993 3.626 3.71-.973c1.53.935 3.174 1.4 4.88 1.402h.001zm11.367-7.63c-.31-.155-1.837-.907-2.122-1.01-.285-.104-.493-.155-.7.155-.207.31-.8.155-1.01 1.24-.104.31-.208.31-.518.155-.31-.155-1.312-.484-2.5-.155-.92-.818-1.542-1.812-1.722-2.122-.18-.31-.02-.477.136-.632.14-.14.31-.362.466-.543.156-.18.208-.31.31-.518.104-.207.052-.388-.026-.543-.078-.155-.7-1.688-.96-2.31-.252-.61-.51-.527-.7-.527-.18 0-.389-.026-.596-.026-.208 0-.544.078-.83.388-.285.31-1.088 1.062-1.088 2.589 0 1.527 1.11 3.003 1.266 3.21.156.207 2.186 3.338 5.297 4.68.74.32 1.317.51 1.768.653.743.236 1.42.203 1.954.123.595-.088 1.837-.75 2.095-1.448.259-.699.259-1.294.182-1.423-.078-.129-.285-.207-.595-.362z" />
                                                </svg>
                                                Send to WhatsApp
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-sm text-gray-500">
                                <div class="flex flex-col items-center justify-center">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    <p class="mt-4 text-sm text-gray-500 font-semibold">No Invoices Found</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($invoices->hasPages())
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50/50">
                {{ $invoices->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
