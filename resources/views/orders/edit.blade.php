<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Order: ') }} {{ $order->order_number }}
        </h2>
    </x-slot>

    <div class="max-w-3xl mx-auto bg-white shadow-sm rounded-xl border border-gray-200/80 p-6 md:p-8">
        <form action="{{ route('orders.update', $order) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <!-- Customer Selection -->
                <div class="sm:col-span-2" x-data="">
                    <label for="customer_id" class="block text-sm font-medium text-gray-700 font-semibold">Customer <span class="text-rose-500">*</span></label>
                    <select name="customer_id" id="customer_id" required
                            x-on:change="if ($el.value === 'new') { window.location.href = '{{ route('customers.create') }}'; }"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                        <option value="">Select Customer</option>
                        <option value="new" class="text-blue-600 font-semibold font-medium text-left">+ Add New Customer</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" {{ old('customer_id', $order->customer_id) == $customer->id ? 'selected' : '' }}>
                                {{ $customer->name }} ({{ $customer->phone }})
                            </option>
                        @endforeach
                    </select>
                    @error('customer_id')
                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Dress Type -->
                <div>
                    <label for="dress_type" class="block text-sm font-medium text-gray-700">Dress Type <span class="text-rose-500">*</span></label>
                    <input type="text" name="dress_type" id="dress_type" required value="{{ old('dress_type', $order->dress_type) }}"
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                    @error('dress_type')
                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Price -->
                <div>
                    <label for="price" class="block text-sm font-medium text-gray-700">Price (₹) <span class="text-rose-500">*</span></label>
                    <input type="number" step="0.01" name="price" id="price" required value="{{ old('price', $order->price) }}"
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                    @error('price')
                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Quantity -->
                <div>
                    <label for="quantity" class="block text-sm font-medium text-gray-700">Quantity <span class="text-rose-500">*</span></label>
                    <input type="number" name="quantity" id="quantity" required value="{{ old('quantity', $order->quantity) }}" min="1"
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                    @error('quantity')
                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Delivery Date -->
                <div>
                    <label for="delivery_date" class="block text-sm font-medium text-gray-700">Delivery Date <span class="text-rose-500">*</span></label>
                    <input type="date" name="delivery_date" id="delivery_date" required value="{{ old('delivery_date', $order->delivery_date) }}"
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                    @error('delivery_date')
                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tailor Selection -->
                <div>
                    <label for="tailor_id" class="block text-sm font-medium text-gray-700">Assign Tailor</label>
                    <select name="tailor_id" id="tailor_id"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                        <option value="">Unassigned</option>
                        @foreach($tailors as $tailor)
                            <option value="{{ $tailor->id }}" {{ old('tailor_id', $order->tailor_id) == $tailor->id ? 'selected' : '' }}>
                                {{ $tailor->shop_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('tailor_id')
                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Service Reference -->
                <div>
                    <label for="service_id" class="block text-sm font-medium text-gray-700">Service Reference</label>
                    <select name="service_id" id="service_id"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                        <option value="" data-price="" data-name="">None</option>
                        @foreach($services as $service)
                            <option value="{{ $service->id }}" data-price="{{ $service->price }}" data-name="{{ $service->service_name }}" {{ old('service_id', $order->service_id) == $service->id ? 'selected' : '' }}>
                                {{ $service->service_name }} (₹{{ number_format($service->price, 2) }})
                            </option>
                        @endforeach
                    </select>
                    @error('service_id')
                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status -->
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700">Status <span class="text-rose-500">*</span></label>
                    <select name="status" id="status" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                        @foreach(['Pending', 'Measurement Taken', 'Cutting', 'Stitching', 'Quality Check', 'Ironing', 'Rack Storage', 'Ready', 'Delivered', 'Cancelled'] as $st)
                            <option value="{{ $st }}" {{ old('status', $order->status) == $st ? 'selected' : '' }}>
                                {{ $st }}
                            </option>
                        @endforeach
                    </select>
                    @error('status')
                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Design Image -->
                <div>
                    <label for="design_image" class="block text-sm font-medium text-gray-700">Replace Design Image / Sketch</label>
                    <input type="file" name="design_image" id="design_image" accept="image/*"
                           class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    @error('design_image')
                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                    @enderror

                    @if($order->design_image)
                        <div class="mt-3">
                            <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Current Image:</span>
                            <img src="{{ asset('storage/' . $order->design_image) }}" alt="Design Image" class="h-20 w-auto rounded border border-gray-200">
                        </div>
                    @endif
                </div>

                <!-- Measurement Custom Note -->
                <div class="sm:col-span-2">
                    <label for="measurement" class="block text-sm font-medium text-gray-700">Measurement Details / Instructions</label>
                    <textarea name="measurement" id="measurement" rows="4"
                              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">{{ old('measurement', $order->measurement) }}</textarea>
                    @error('measurement')
                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
                <a href="{{ route('orders.index') }}"
                   class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-200">
                    Cancel
                </a>
                <button type="submit"
                        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-200">
                    Save Changes
                </button>
            </div>
        </form>
    </div>

    <script>
        document.getElementById('service_id').addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const price = selectedOption.getAttribute('data-price');
            const name = selectedOption.getAttribute('data-name');
            if (price) {
                document.getElementById('price').value = parseFloat(price).toFixed(2);
            }
            if (name) {
                document.getElementById('dress_type').value = name;
            }
        });
    </script>
</x-app-layout>
