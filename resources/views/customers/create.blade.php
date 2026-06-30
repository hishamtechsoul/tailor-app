<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Add New Customer Order') }}
        </h2>
    </x-slot>

    <div class="max-w-2xl mx-auto bg-white shadow-sm rounded-xl border border-gray-200/80 p-6 md:p-8">
        <form action="{{ route('customers.store') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Search or Create Customer</label>
                <div id="customer-search-container" class="relative">
                    <input type="text" id="customer-search" placeholder="Search by name or phone..." autocomplete="off"
                           class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm px-3 py-2">
                    <div id="customer-search-results" class="absolute top-full left-0 right-0 mt-1 bg-white border border-gray-300 rounded-md shadow-lg max-h-48 overflow-y-auto hidden z-10">
                    </div>
                </div>
                <div id="selected-customer-info" class="hidden mt-3 p-3 bg-blue-50 border border-blue-200 rounded-md">
                    <p class="text-sm text-gray-700">Selected Customer: <span id="selected-customer-name" class="font-semibold text-blue-600"></span></p>
                </div>
                <input type="hidden" id="customer_id" name="customer_id">
            </div>

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Customer Name <span class="text-rose-500">*</span></label>
                <input type="text" name="name" id="name" required value="{{ old('name') }}"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
            </div>

            <div>
                <label for="phone" class="block text-sm font-medium text-gray-700">Phone Number <span class="text-rose-500">*</span></label>
                <input type="text" name="phone" id="phone" required value="{{ old('phone') }}"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
            </div>

            <div>
                <label for="gender" class="block text-sm font-medium text-gray-700">Gender</label>
                <select name="gender" id="gender" onchange="updateGenderAndDressView()"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                    <option value="">Select Gender</option>
                    <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                </select>
            </div>

            <div id="dress-section-container" class="hidden border-t border-gray-100 pt-5">
                <label class="block text-sm font-medium text-gray-700 mb-3">Select Clothing Item</label>
                
                <div id="male-dress-grid" class="hidden grid grid-cols-3 gap-3">
                    <label class="relative group cursor-pointer border border-gray-200 rounded-xl p-3 flex flex-col items-center bg-gray-50/50 hover:bg-blue-50/30 hover:border-blue-400 transition">
                        <input type="radio" name="selected_item" value="Shirt" onclick="renderMeasurements('Shirt')" class="sr-only peer">
                        <span class="absolute top-2 left-2 bg-blue-600 text-[10px] font-semibold text-white px-1.5 py-0.5 rounded">₹{{ number_format($prices['Shirt'], 0) }}</span>
                        <div class="h-16 w-16 flex items-center justify-center text-gray-700 my-2">
                            <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 24 24"><path d="M18 2H6L2 6v4h2v12h16V10h2V6L18 2zM8 4h2v3H8V4zm8 16H8V10h8v10zm0-12h-2V4h2v4z"/></svg>
                        </div>
                        <span class="text-sm font-medium text-gray-700">Shirt</span>
                        <div class="absolute inset-0 border-2 border-transparent peer-checked:border-blue-500 rounded-xl pointer-events-none"></div>
                    </label>

                    <label class="relative group cursor-pointer border border-gray-200 rounded-xl p-3 flex flex-col items-center bg-gray-50/50 hover:bg-blue-50/30 hover:border-blue-400 transition">
                        <input type="radio" name="selected_item" value="Pant" onclick="renderMeasurements('Pant')" class="sr-only peer">
                        <span class="absolute top-2 left-2 bg-blue-600 text-[10px] font-semibold text-white px-1.5 py-0.5 rounded">₹{{ number_format($prices['Pant'], 0) }}</span>
                        <div class="h-16 w-16 flex items-center justify-center text-gray-700 my-2">
                            <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 24 24"><path d="M6 2l1.5 14h3L12 7l1.5 9h3L18 2H6zm3.5 18h5v2h-5v-2z"/></svg>
                        </div>
                        <span class="text-sm font-medium text-gray-700">Pant</span>
                        <div class="absolute inset-0 border-2 border-transparent peer-checked:border-blue-500 rounded-xl pointer-events-none"></div>
                    </label>

                    <label class="relative group cursor-pointer border border-gray-200 rounded-xl p-3 flex flex-col items-center bg-gray-50/50 hover:bg-blue-50/30 hover:border-blue-400 transition">
                        <input type="radio" name="selected_item" value="Coat" onclick="renderMeasurements('Coat')" class="sr-only peer">
                        <span class="absolute top-2 left-2 bg-blue-600 text-[10px] font-semibold text-white px-1.5 py-0.5 rounded">₹{{ number_format($prices['Coat'], 0) }}</span>
                        <div class="h-16 w-16 flex items-center justify-center text-gray-700 my-2">
                            <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L4 6v4c0 3.5 2 7 8 10 6-3 8-6.5 8-10V6l-8-4zm-1 5h2v2h-2V7zm0 4h2v4h-2v-4z"/></svg>
                        </div>
                        <span class="text-sm font-medium text-gray-700">Coat</span>
                        <div class="absolute inset-0 border-2 border-transparent peer-checked:border-blue-500 rounded-xl pointer-events-none"></div>
                    </label>
                </div>

                <div id="female-dress-grid" class="hidden grid grid-cols-3 gap-3">
                    <label class="relative group cursor-pointer border border-gray-200 rounded-xl p-3 flex flex-col items-center bg-gray-50/50 hover:bg-blue-50/30 hover:border-blue-400 transition">
                        <input type="radio" name="selected_item" value="Kurta" onclick="renderMeasurements('Kurta')" class="sr-only peer">
                        <span class="absolute top-2 left-2 bg-blue-600 text-[10px] font-semibold text-white px-1.5 py-0.5 rounded">₹{{ number_format($prices['Kurta'], 0) }}</span>
                        <div class="h-16 w-16 flex items-center justify-center text-gray-700 my-2">
                            <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L4 7v5h3v10h10V12h3V7l-8-5zm1 11h-2v-2h2v2z"/></svg>
                        </div>
                        <span class="text-sm font-medium text-gray-700">Kurta</span>
                        <div class="absolute inset-0 border-2 border-transparent peer-checked:border-blue-500 rounded-xl pointer-events-none"></div>
                    </label>

                    <label class="relative group cursor-pointer border border-gray-200 rounded-xl p-3 flex flex-col items-center bg-gray-50/50 hover:bg-blue-50/30 hover:border-blue-400 transition">
                        <input type="radio" name="selected_item" value="Salwar" onclick="renderMeasurements('Salwar')" class="sr-only peer">
                        <span class="absolute top-2 left-2 bg-blue-600 text-[10px] font-semibold text-white px-1.5 py-0.5 rounded">₹{{ number_format($prices['Salwar'], 0) }}</span>
                        <div class="h-16 w-16 flex items-center justify-center text-gray-700 my-2">
                            <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 24 24"><path d="M7 2h10l2 16h-4l-3-4-3 4H5l2-16z"/></svg>
                        </div>
                        <span class="text-sm font-medium text-gray-700">Salwar</span>
                        <div class="absolute inset-0 border-2 border-transparent peer-checked:border-blue-500 rounded-xl pointer-events-none"></div>
                    </label>

                    <label class="relative group cursor-pointer border border-gray-200 rounded-xl p-3 flex flex-col items-center bg-gray-50/50 hover:bg-blue-50/30 hover:border-blue-400 transition">
                        <input type="radio" name="selected_item" value="Blouse" onclick="renderMeasurements('Blouse')" class="sr-only peer">
                        <span class="absolute top-2 left-2 bg-blue-600 text-[10px] font-semibold text-white px-1.5 py-0.5 rounded">₹{{ number_format($prices['Blouse'], 0) }}</span>
                        <div class="h-16 w-16 flex items-center justify-center text-gray-700 my-2">
                            <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 24 24"><path d="M6 4h12v4l-3 2v4l3 2v4H6v-4l3-2v-4l-3-2V4z"/></svg>
                        </div>
                        <span class="text-sm font-medium text-gray-700">Blouse</span>
                        <div class="absolute inset-0 border-2 border-transparent peer-checked:border-blue-500 rounded-xl pointer-events-none"></div>
                    </label>
                </div>
            </div>

            <div id="measurements-section" class="hidden border-t border-gray-200 pt-5 space-y-4">
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs text-gray-600 uppercase tracking-wide">Selected Dress</p>
                            <p class="text-lg font-bold text-blue-600" id="selected-dress-display">-</p>
                        </div>
                        <button type="button" onclick="changeSelectedDress()" class="text-sm text-blue-600 hover:text-blue-800 font-medium border border-blue-300 rounded px-3 py-1 hover:bg-blue-100 transition">
                            Change
                        </button>
                    </div>
                </div>
                
                <div class="flex items-center justify-between border-b pb-2">
                    <h3 class="text-md font-semibold text-gray-800" id="measurement-title">Measurements</h3>
                    <span class="text-xs text-gray-400">Values in inches (")</span>
                </div>
                
                <div id="measurement-inputs-container" class="grid grid-cols-1 md:grid-cols-2 gap-4"></div>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
                <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2.5 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none transition">
                    Update Order
                </button>
            </div>
        </form>
    </div>

    <script>
        // Setup configuration object definitions for different dress fields
        const structureDataset = {
            'Shirt': ['Length', 'Shoulder Width', 'Chest', 'Waist', 'Hip Circumference', 'Arm Hole', 'Bicep', 'Elbow Round', 'Sleeve Length'],
            'Pant': ['Length', 'Waist', 'Hip', 'Thigh circumference', 'Knee Round', 'Leg Opening', 'Inseam'],
            'Coat': ['Length', 'Shoulder Width', 'Chest', 'Waist', 'Sleeve Length', 'Neck line'],
            'Kurta': ['Length', 'Chest', 'Waist', 'Hip', 'Sleeve Length', 'Arm Hole'],
            'Salwar': ['Length', 'Waist', 'Hip', 'Bottom Opening'],
            'Blouse': ['Length', 'Bust', 'Underbust', 'Sleeve Length', 'Front Neck', 'Back Neck']
        };

        // Store existing customer measurements and selected dress
        let customerMeasurements = null;
        let selectedDressType = null;

        // Customer search functionality
        document.getElementById('customer-search').addEventListener('input', function(e) {
            const search = e.target.value.trim();
            const resultsDiv = document.getElementById('customer-search-results');
            
            if (search.length < 2) {
                resultsDiv.classList.add('hidden');
                return;
            }

            fetch(`/api/customers/search?q=${encodeURIComponent(search)}`)
                .then(response => response.json())
                .then(data => {
                    resultsDiv.innerHTML = '';
                    if (data.customers && data.customers.length > 0) {
                        data.customers.forEach(customer => {
                            const option = document.createElement('div');
                            option.className = 'p-2 cursor-pointer hover:bg-blue-100 border-b';
                            option.innerHTML = `<div class="font-medium">${customer.name}</div><div class="text-sm text-gray-600">${customer.phone}</div>`;
                            option.onclick = () => selectCustomer(customer);
                            resultsDiv.appendChild(option);
                        });
                        resultsDiv.classList.remove('hidden');
                    } else {
                        resultsDiv.innerHTML = '<div class="p-2 text-gray-500 text-sm">No customers found</div>';
                        resultsDiv.classList.remove('hidden');
                    }
                })
                .catch(error => console.error('Error fetching customers:', error));
        });

        function selectCustomer(customer) {
            document.getElementById('customer_id').value = customer.id;
            document.getElementById('name').value = customer.name;
            document.getElementById('phone').value = customer.phone;
            document.getElementById('email').value = customer.email || '';
            document.getElementById('gender').value = customer.gender || '';
            document.getElementById('selected-customer-name').textContent = customer.name;
            document.getElementById('selected-customer-info').classList.remove('hidden');
            document.getElementById('customer-search').value = '';
            document.getElementById('customer-search-results').classList.add('hidden');
            
            // Fetch and store customer measurements
            fetch(`/api/customers/${customer.id}/measurements`)
                .then(response => response.json())
                .then(data => {
                    customerMeasurements = data.measurements || [];
                })
                .catch(error => console.error('Error fetching measurements:', error));

            // Show dress section if gender is selected
            if (customer.gender) {
                updateGenderAndDressView();
            }
        }

        function updateGenderAndDressView() {
            const genderSelect = document.getElementById('gender');
            const container = document.getElementById('dress-section-container');
            const maleGrid = document.getElementById('male-dress-grid');
            const femaleGrid = document.getElementById('female-dress-grid');
            
            // Hide measurement template cards entirely on gender change
            document.getElementById('measurements-section').classList.add('hidden');
            selectedDressType = null;
            document.querySelectorAll('input[name="selected_item"]').forEach(el => el.checked = false);

            if (genderSelect.value === 'Male') {
                container.classList.remove('hidden');
                maleGrid.classList.remove('hidden');
                femaleGrid.classList.add('hidden');
            } else if (genderSelect.value === 'Female') {
                container.classList.remove('hidden');
                femaleGrid.classList.remove('hidden');
                maleGrid.classList.add('hidden');
            } else {
                container.classList.add('hidden');
                maleGrid.classList.add('hidden');
                femaleGrid.classList.add('hidden');
            }
        }

        function changeSelectedDress() {
            // Uncheck the current dress radio button to allow selection
            document.querySelectorAll('input[name="selected_item"]').forEach(el => el.checked = false);
            document.getElementById('measurements-section').classList.add('hidden');
            selectedDressType = null;
        }

        function renderMeasurements(dressType) {
            const section = document.getElementById('measurements-section');
            const container = document.getElementById('measurement-inputs-container');
            const title = document.getElementById('measurement-title');
            const display = document.getElementById('selected-dress-display');

            selectedDressType = dressType;
            const prices = @json($prices);
            const price = prices[dressType] || 0;
            if (display) {
                display.innerText = `${dressType} (₹${price})`;
            }

            title.innerText = `${dressType} Measurements`;
            container.innerHTML = ''; // Reset container layout
            
            const fields = structureDataset[dressType] || [];
            
            if (fields.length > 0) {
                section.classList.remove('hidden');
                
                fields.forEach(field => {
                    // Create standardized snake_case identifier name properties
                    const inputId = field.toLowerCase().replace(/ /g, "_");
                    
                    // Map field names to measurement model fields
                    const measurementFieldMap = {
                        'length': 'length',
                        'chest': 'chest',
                        'waist': 'waist',
                        'shoulder_width': 'shoulder',
                        'hip': 'hip',
                        'hip_circumference': 'hip',
                        'sleeve_length': 'sleeve',
                        'neck': 'neck',
                        'neck_line': 'neck',
                        'arm_hole': 'arm_hole',
                        'bicep': 'bicep',
                        'elbow_round': 'elbow_round',
                        'thigh_circumference': 'thigh_circumference',
                        'knee_round': 'knee_round',
                        'leg_opening': 'leg_opening',
                        'inseam': 'inseam',
                        'bottom_opening': 'bottom_opening',
                        'bust': 'bust',
                        'underbust': 'underbust',
                        'front_neck': 'front_neck',
                        'back_neck': 'back_neck'
                    };
                    
                    const existingValue = customerMeasurements && measurementFieldMap[inputId] 
                        ? customerMeasurements.find(m => m[measurementFieldMap[inputId]])
                        : null;
                    
                    const value = existingValue ? existingValue[measurementFieldMap[inputId]] || '' : '';

                    const fieldHtml = `
                        <div class="flex items-center justify-between border-b border-gray-100 py-2.5">
                            <label for="measure_${inputId}" class="text-sm font-medium text-gray-700 capitalize flex-1">
                                ${field}
                            </label>
                            <div class="flex items-center gap-2">
                                <input type="number" step="0.1" name="measurements[${inputId}]" id="measure_${inputId}" placeholder="0.0" value="${value}"
                                       class="w-24 text-right rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                            </div>
                        </div>
                    `;
                    container.insertAdjacentHTML('beforeend', fieldHtml);
                });
            } else {
                section.classList.add('hidden');
            }
        }
    </script>
</x-app-layout>