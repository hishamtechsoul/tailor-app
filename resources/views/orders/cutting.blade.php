<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Cutting & Design Details') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto">
            <!-- Progress Indicator -->
            <div class="mb-8 bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="flex items-center justify-center w-10 h-10 bg-green-500 text-white rounded-full font-semibold">
                            ✓
                        </div>
                        <span class="ml-3 text-sm font-medium text-gray-700">Measurements</span>
                    </div>
                    <div class="flex-1 mx-4 h-1 bg-green-500"></div>
                    <div class="flex items-center">
                        <div class="flex items-center justify-center w-10 h-10 bg-blue-500 text-white rounded-full font-semibold">
                            2
                        </div>
                        <span class="ml-3 text-sm font-medium text-gray-700">Cutting</span>
                    </div>
                    <div class="flex-1 mx-4 h-1 bg-gray-200"></div>
                    <div class="flex items-center">
                        <div class="flex items-center justify-center w-10 h-10 bg-gray-300 text-gray-600 rounded-full font-semibold">
                            3
                        </div>
                        <span class="ml-3 text-sm font-medium text-gray-500">Order Complete</span>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="bg-white rounded-lg shadow mb-6 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Order Summary</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Customer</p>
                        <p class="text-lg font-semibold text-gray-800">{{ $order->customer->name }}</p>
                        <p class="text-sm text-gray-500">{{ $order->customer->phone }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Dress Type</p>
                        <p class="text-lg font-semibold text-blue-600">{{ $order->dress_type }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Order #</p>
                        <p class="text-lg font-semibold text-gray-800">{{ $order->order_number }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Status</p>
                        <p class="text-lg font-semibold">
                            <span class="px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                                {{ $order->status }}
                            </span>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Cutting Form -->
            <form action="{{ route('orders.update', $order->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PATCH')

                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-6">Cutting & Design Information</h3>

                    <!-- Design Image Upload -->
                    <div class="mb-6">
                        <label for="design_image" class="block text-sm font-medium text-gray-700 mb-2">
                            Design Image / Sketch
                        </label>
                        <div class="relative border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-blue-400 transition"
                             id="drop-zone" ondrop="handleDrop(event)" ondragover="handleDragOver(event)" ondragleave="handleDragLeave(event)">
                            <input type="file" id="design_image" name="design_image" accept="image/*" class="sr-only"
                                   onchange="handleFileSelect(event)">
                            <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-8l-3.172-3.172a4 4 0 00-5.656 0L28 20M9 20l3.172-3.172a4 4 0 015.656 0L28 20"></path>
                            </svg>
                            <p class="mt-2 text-sm text-gray-600">
                                <button type="button" class="font-medium text-blue-600 hover:text-blue-500"
                                        onclick="document.getElementById('design_image').click()">
                                    Click to upload
                                </button>
                                or drag and drop
                            </p>
                            <p class="text-xs text-gray-500 mt-1">PNG, JPG, GIF up to 2MB</p>
                            <div id="image-preview" class="mt-4"></div>
                        </div>
                    </div>

                    <!-- Measurement Notes -->
                    <div class="mb-6">
                        <label for="measurement" class="block text-sm font-medium text-gray-700 mb-2">
                            Measurement Notes / Special Instructions
                        </label>
                        <textarea name="measurement" id="measurement" rows="4"
                                  placeholder="e.g., Add extra buttons, adjustments needed, etc."
                                  class="w-full rounded-md border border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm p-3">{{ old('measurement', $order->measurement) }}</textarea>
                    </div>

                    <!-- Tailor Assignment -->
                    <div class="mb-6">
                        <label for="tailor_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Assign Tailor
                        </label>
                        <select name="tailor_id" id="tailor_id"
                                class="w-full rounded-md border border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                            <option value="">-- Select Tailor --</option>
                            @foreach($tailors as $tailor)
                                <option value="{{ $tailor->id }}" {{ old('tailor_id', $order->tailor_id) == $tailor->id ? 'selected' : '' }}>
                                    {{ $tailor->shop_name }} - {{ $tailor->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Service Selection -->
                    <div class="mb-6">
                        <label for="service_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Service Type
                        </label>
                        <select name="service_id" id="service_id"
                                class="w-full rounded-md border border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                            <option value="">-- Select Service --</option>
                            @foreach($services as $service)
                                <option value="{{ $service->id }}" {{ old('service_id', $order->service_id) == $service->id ? 'selected' : '' }}>
                                    {{ $service->service_name }} - ₹{{ number_format($service->price) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Price & Quantity -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        <div>
                            <label for="price" class="block text-sm font-medium text-gray-700 mb-2">
                                Price (₹) <span class="text-rose-500">*</span>
                            </label>
                            <input type="number" step="0.01" name="price" id="price" required
                                   value="{{ old('price', $order->price ?? 0) }}"
                                   class="w-full rounded-md border border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm p-2">
                        </div>
                        <div>
                            <label for="quantity" class="block text-sm font-medium text-gray-700 mb-2">
                                Quantity <span class="text-rose-500">*</span>
                            </label>
                            <input type="number" name="quantity" id="quantity" required min="1"
                                   value="{{ old('quantity', $order->quantity ?? 1) }}"
                                   class="w-full rounded-md border border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm p-2">
                        </div>
                    </div>

                    <!-- Delivery Date -->
                    <div class="mb-6">
                        <label for="delivery_date" class="block text-sm font-medium text-gray-700 mb-2">
                            Delivery Date <span class="text-rose-500">*</span>
                        </label>
                        <input type="date" name="delivery_date" id="delivery_date" required
                               value="{{ old('delivery_date', $order->delivery_date) }}"
                               class="w-full rounded-md border border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm p-2">
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex justify-between gap-3">
                    <a href="{{ route('customers.index') }}"
                       class="px-4 py-2 border border-gray-300 text-sm font-medium rounded-md shadow-sm text-gray-700 bg-white hover:bg-gray-50 focus:outline-none transition">
                        ← Back
                    </a>
                    <button type="submit"
                            class="px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none transition">
                        Complete Order Setup →
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // File upload preview
        function handleFileSelect(event) {
            const file = event.target.files[0];
            if (file) {
                showPreview(file);
            }
        }

        function handleDragOver(event) {
            event.preventDefault();
            event.stopPropagation();
            document.getElementById('drop-zone').classList.add('border-blue-400', 'bg-blue-50');
        }

        function handleDragLeave(event) {
            event.preventDefault();
            event.stopPropagation();
            document.getElementById('drop-zone').classList.remove('border-blue-400', 'bg-blue-50');
        }

        function handleDrop(event) {
            event.preventDefault();
            event.stopPropagation();
            document.getElementById('drop-zone').classList.remove('border-blue-400', 'bg-blue-50');
            
            const files = event.dataTransfer.files;
            if (files.length > 0) {
                document.getElementById('design_image').files = files;
                showPreview(files[0]);
            }
        }

        function showPreview(file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('image-preview');
                preview.innerHTML = `
                    <div class="relative inline-block">
                        <img src="${e.target.result}" alt="Preview" class="h-32 w-32 object-cover rounded">
                        <button type="button" onclick="clearFile()" class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center">
                            ✕
                        </button>
                    </div>
                `;
            };
            reader.readAsDataURL(file);
        }

        function clearFile() {
            document.getElementById('design_image').value = '';
            document.getElementById('image-preview').innerHTML = '';
        }

        // Set minimum delivery date to today
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('delivery_date').min = today;
    </script>
</x-app-layout>
