<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Edit Measurement') }}
            </h2>
            <a href="{{ route('measurements.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none transition duration-200">
                Back to List
            </a>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto">
        <div class="bg-white shadow-sm rounded-xl border border-gray-200/80 p-6 md:p-8">
            <form action="{{ route('measurements.update', $measurement) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Customer & Dress Type Selection -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label for="customer_id" class="block text-sm font-semibold text-gray-750 mb-2">Customer <span class="text-red-500">*</span></label>
                        <select id="customer_id" name="customer_id" class="block w-full border border-gray-300 rounded-lg p-2.5 text-sm bg-gray-50 cursor-not-allowed @error('customer_id') border-red-500 @enderror" readonly>
                            @foreach($customers as $customer)
                                @if($measurement->customer_id == $customer->id)
                                    <option value="{{ $customer->id }}" data-selected-item="{{ $customer->selected_item }}" selected>
                                        {{ $customer->name }} ({{ $customer->phone }})
                                    </option>
                                @endif
                            @endforeach
                        </select>
                        <!-- Keep customer_id as hidden input in case the readonly select isn't submitted -->
                        <input type="hidden" name="customer_id" value="{{ $measurement->customer_id }}">
                        @error('customer_id')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="dress_type" class="block text-sm font-semibold text-gray-750 mb-2">Dress Type</label>
                        <select id="dress_type" name="dress_type" class="block w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <option value="">-- All Fields --</option>
                            @php
                                $currentCustomer = $customers->firstWhere('id', $measurement->customer_id);
                                $defaultDressType = old('dress_type') ?? ($currentCustomer ? $currentCustomer->selected_item : '');
                            @endphp
                            <option value="Shirt" {{ $defaultDressType == 'Shirt' ? 'selected' : '' }}>Shirt</option>
                            <option value="Pant" {{ $defaultDressType == 'Pant' ? 'selected' : '' }}>Pant</option>
                            <option value="Coat" {{ $defaultDressType == 'Coat' ? 'selected' : '' }}>Coat</option>
                            <option value="Kurta" {{ $defaultDressType == 'Kurta' ? 'selected' : '' }}>Kurta</option>
                            <option value="Salwar" {{ $defaultDressType == 'Salwar' ? 'selected' : '' }}>Salwar</option>
                            <option value="Blouse" {{ $defaultDressType == 'Blouse' ? 'selected' : '' }}>Blouse</option>
                        </select>
                    </div>
                </div>

                <div class="border-t border-gray-150 my-6"></div>

                <h3 class="text-md font-bold text-gray-800 mb-4">Measurement Values (Inches)</h3>

                <!-- Measurement Input Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                    <!-- Neck -->
                    <div>
                        <label for="neck" class="block text-sm font-medium text-gray-700 mb-1.5">Neck</label>
                        <input type="number" step="0.01" min="0" max="999.99" name="neck" id="neck" value="{{ old('neck', $measurement->neck) }}" placeholder="e.g. 15.5" class="block w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('neck') border-red-500 @enderror">
                        @error('neck')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Chest -->
                    <div>
                        <label for="chest" class="block text-sm font-medium text-gray-700 mb-1.5">Chest</label>
                        <input type="number" step="0.01" min="0" max="999.99" name="chest" id="chest" value="{{ old('chest', $measurement->chest) }}" placeholder="e.g. 40.0" class="block w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('chest') border-red-500 @enderror">
                        @error('chest')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Waist -->
                    <div>
                        <label for="waist" class="block text-sm font-medium text-gray-700 mb-1.5">Waist</label>
                        <input type="number" step="0.01" min="0" max="999.99" name="waist" id="waist" value="{{ old('waist', $measurement->waist) }}" placeholder="e.g. 34.5" class="block w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('waist') border-red-500 @enderror">
                        @error('waist')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Shoulder -->
                    <div>
                        <label for="shoulder" class="block text-sm font-medium text-gray-700 mb-1.5">Shoulder</label>
                        <input type="number" step="0.01" min="0" max="999.99" name="shoulder" id="shoulder" value="{{ old('shoulder', $measurement->shoulder) }}" placeholder="e.g. 18.0" class="block w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('shoulder') border-red-500 @enderror">
                        @error('shoulder')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Sleeve -->
                    <div>
                        <label for="sleeve" class="block text-sm font-medium text-gray-700 mb-1.5">Sleeve</label>
                        <input type="number" step="0.01" min="0" max="999.99" name="sleeve" id="sleeve" value="{{ old('sleeve', $measurement->sleeve) }}" placeholder="e.g. 24.5" class="block w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('sleeve') border-red-500 @enderror">
                        @error('sleeve')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Hip -->
                    <div>
                        <label for="hip" class="block text-sm font-medium text-gray-700 mb-1.5">Hip</label>
                        <input type="number" step="0.01" min="0" max="999.99" name="hip" id="hip" value="{{ old('hip', $measurement->hip) }}" placeholder="e.g. 42.0" class="block w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('hip') border-red-500 @enderror">
                        @error('hip')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Length -->
                    <div>
                        <label for="length" class="block text-sm font-medium text-gray-700 mb-1.5">Length</label>
                        <input type="number" step="0.01" min="0" max="999.99" name="length" id="length" value="{{ old('length', $measurement->length) }}" placeholder="e.g. 30.0" class="block w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('length') border-red-500 @enderror">
                        @error('length')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Arm Hole -->
                    <div>
                        <label for="arm_hole" class="block text-sm font-medium text-gray-700 mb-1.5">Arm Hole</label>
                        <input type="number" step="0.01" min="0" max="999.99" name="arm_hole" id="arm_hole" value="{{ old('arm_hole', $measurement->arm_hole) }}" placeholder="e.g. 9.5" class="block w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('arm_hole') border-red-500 @enderror">
                        @error('arm_hole')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Bicep -->
                    <div>
                        <label for="bicep" class="block text-sm font-medium text-gray-700 mb-1.5">Bicep</label>
                        <input type="number" step="0.01" min="0" max="999.99" name="bicep" id="bicep" value="{{ old('bicep', $measurement->bicep) }}" placeholder="e.g. 14.0" class="block w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('bicep') border-red-500 @enderror">
                        @error('bicep')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Elbow Round -->
                    <div>
                        <label for="elbow_round" class="block text-sm font-medium text-gray-700 mb-1.5">Elbow Round</label>
                        <input type="number" step="0.01" min="0" max="999.99" name="elbow_round" id="elbow_round" value="{{ old('elbow_round', $measurement->elbow_round) }}" placeholder="e.g. 12.0" class="block w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('elbow_round') border-red-500 @enderror">
                        @error('elbow_round')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Thigh Circumference -->
                    <div>
                        <label for="thigh_circumference" class="block text-sm font-medium text-gray-700 mb-1.5">Thigh Circumference</label>
                        <input type="number" step="0.01" min="0" max="999.99" name="thigh_circumference" id="thigh_circumference" value="{{ old('thigh_circumference', $measurement->thigh_circumference) }}" placeholder="e.g. 22.0" class="block w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('thigh_circumference') border-red-500 @enderror">
                        @error('thigh_circumference')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Knee Round -->
                    <div>
                        <label for="knee_round" class="block text-sm font-medium text-gray-700 mb-1.5">Knee Round</label>
                        <input type="number" step="0.01" min="0" max="999.99" name="knee_round" id="knee_round" value="{{ old('knee_round', $measurement->knee_round) }}" placeholder="e.g. 16.0" class="block w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('knee_round') border-red-500 @enderror">
                        @error('knee_round')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Leg Opening -->
                    <div>
                        <label for="leg_opening" class="block text-sm font-medium text-gray-700 mb-1.5">Leg Opening</label>
                        <input type="number" step="0.01" min="0" max="999.99" name="leg_opening" id="leg_opening" value="{{ old('leg_opening', $measurement->leg_opening) }}" placeholder="e.g. 8.5" class="block w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('leg_opening') border-red-500 @enderror">
                        @error('leg_opening')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Inseam -->
                    <div>
                        <label for="inseam" class="block text-sm font-medium text-gray-700 mb-1.5">Inseam</label>
                        <input type="number" step="0.01" min="0" max="999.99" name="inseam" id="inseam" value="{{ old('inseam', $measurement->inseam) }}" placeholder="e.g. 30.0" class="block w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('inseam') border-red-500 @enderror">
                        @error('inseam')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Bottom Opening -->
                    <div>
                        <label for="bottom_opening" class="block text-sm font-medium text-gray-700 mb-1.5">Bottom Opening</label>
                        <input type="number" step="0.01" min="0" max="999.99" name="bottom_opening" id="bottom_opening" value="{{ old('bottom_opening', $measurement->bottom_opening) }}" placeholder="e.g. 9.0" class="block w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('bottom_opening') border-red-500 @enderror">
                        @error('bottom_opening')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Bust -->
                    <div>
                        <label for="bust" class="block text-sm font-medium text-gray-700 mb-1.5">Bust</label>
                        <input type="number" step="0.01" min="0" max="999.99" name="bust" id="bust" value="{{ old('bust', $measurement->bust) }}" placeholder="e.g. 36.0" class="block w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('bust') border-red-500 @enderror">
                        @error('bust')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Underbust -->
                    <div>
                        <label for="underbust" class="block text-sm font-medium text-gray-700 mb-1.5">Underbust</label>
                        <input type="number" step="0.01" min="0" max="999.99" name="underbust" id="underbust" value="{{ old('underbust', $measurement->underbust) }}" placeholder="e.g. 30.0" class="block w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('underbust') border-red-500 @enderror">
                        @error('underbust')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Front Neck -->
                    <div>
                        <label for="front_neck" class="block text-sm font-medium text-gray-700 mb-1.5">Front Neck</label>
                        <input type="number" step="0.01" min="0" max="999.99" name="front_neck" id="front_neck" value="{{ old('front_neck', $measurement->front_neck) }}" placeholder="e.g. 7.0" class="block w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('front_neck') border-red-500 @enderror">
                        @error('front_neck')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Back Neck -->
                    <div>
                        <label for="back_neck" class="block text-sm font-medium text-gray-700 mb-1.5">Back Neck</label>
                        <input type="number" step="0.01" min="0" max="999.99" name="back_neck" id="back_neck" value="{{ old('back_neck', $measurement->back_neck) }}" placeholder="e.g. 8.0" class="block w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('back_neck') border-red-500 @enderror">
                        @error('back_neck')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-end gap-3 border-t border-gray-100 pt-6">
                    <a href="{{ route('measurements.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none transition duration-200">
                        Cancel
                    </a>
                    <button type="submit" class="inline-flex items-center px-5 py-2 border border-transparent text-sm font-medium rounded-lg text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-200 shadow-sm">
                        Update Measurement
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const customerSelect = document.getElementById('customer_id');
            const dressTypeSelect = document.getElementById('dress_type');
            
            function updateFieldsVisibility() {
                const selectedItem = dressTypeSelect.value;
                
                const fieldsByItem = {
                    'Shirt': ['length', 'shoulder', 'chest', 'waist', 'hip', 'sleeve', 'arm_hole', 'bicep', 'elbow_round'],
                    'Pant': ['length', 'waist', 'hip', 'thigh_circumference', 'knee_round', 'leg_opening', 'inseam'],
                    'Coat': ['length', 'shoulder', 'chest', 'waist', 'sleeve', 'neck'],
                    'Kurta': ['length', 'chest', 'waist', 'hip', 'sleeve', 'arm_hole'],
                    'Salwar': ['length', 'waist', 'hip', 'bottom_opening'],
                    'Blouse': ['length', 'bust', 'underbust', 'sleeve', 'front_neck', 'back_neck']
                };
                
                const inputIds = [
                    'neck', 'chest', 'waist', 'shoulder', 'sleeve', 'hip', 'length',
                    'arm_hole', 'bicep', 'elbow_round', 'thigh_circumference', 'knee_round',
                    'leg_opening', 'inseam', 'bottom_opening', 'bust', 'underbust',
                    'front_neck', 'back_neck'
                ];
                
                inputIds.forEach(id => {
                    const input = document.getElementById(id);
                    if (input) {
                        const container = input.closest('div');
                        if (container) {
                            if (!selectedItem || (fieldsByItem[selectedItem] && fieldsByItem[selectedItem].includes(id))) {
                                container.style.display = ''; // Show
                            } else {
                                container.style.display = 'none'; // Hide
                            }
                        }
                    }
                });
            }
            
            function handleCustomerChange() {
                const selectedOption = customerSelect.options[customerSelect.selectedIndex];
                const selectedItem = selectedOption ? selectedOption.getAttribute('data-selected-item') : '';
                dressTypeSelect.value = selectedItem || '';
                updateFieldsVisibility();
            }
            
            if (customerSelect) {
                customerSelect.addEventListener('change', handleCustomerChange);
            }
            if (dressTypeSelect) {
                dressTypeSelect.addEventListener('change', updateFieldsVisibility);
            }
            
            // Initial render
            if (customerSelect && dressTypeSelect) {
                if (!dressTypeSelect.value) {
                    const selectedOption = customerSelect.options[customerSelect.selectedIndex];
                    const selectedItem = selectedOption ? selectedOption.getAttribute('data-selected-item') : '';
                    dressTypeSelect.value = selectedItem || '';
                }
                updateFieldsVisibility();
            }
        });
    </script>
</x-app-layout>
