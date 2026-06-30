<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Edit Service') }}
            </h2>
            <a href="{{ route('services.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none transition duration-200">
                Back to List
            </a>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto">
        <div class="bg-white shadow-sm rounded-xl border border-gray-200/80 p-6 md:p-8">
            <form action="{{ route('services.update', $service) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Tailor -->
                <div class="mb-6">
                    <label for="tailor_id" class="block text-sm font-semibold text-gray-750 mb-2">Tailor <span class="text-red-500">*</span></label>
                    <select name="tailor_id" id="tailor_id" class="block w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('tailor_id') border-red-500 @enderror">
                        <option value="">Select a Tailor Shop</option>
                        @foreach($tailors as $tailor)
                            <option value="{{ $tailor->id }}" {{ old('tailor_id', $service->tailor_id) == $tailor->id ? 'selected' : '' }}>
                                {{ $tailor->shop_name }} (Owner: {{ $tailor->user->name ?? 'N/A' }})
                            </option>
                        @endforeach
                    </select>
                    @error('tailor_id')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Service Name -->
                <div class="mb-6">
                    <label for="service_name" class="block text-sm font-semibold text-gray-750 mb-2">Service Name <span class="text-red-500">*</span></label>
                    <input type="text" name="service_name" id="service_name" value="{{ old('service_name', $service->service_name) }}" placeholder="e.g. Premium Suit Stitching" class="block w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('service_name') border-red-500 @enderror">
                    @error('service_name')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Price -->
                <div class="mb-8">
                    <label for="price" class="block text-sm font-semibold text-gray-750 mb-2">Price (₹) <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                            <span class="text-gray-500 text-sm">₹</span>
                        </div>
                        <input type="number" name="price" id="price" step="0.01" min="0" value="{{ old('price', $service->price) }}" placeholder="0.00" class="block w-full border border-gray-300 rounded-lg pl-8 pr-2.5 py-2.5 text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('price') border-red-500 @enderror">
                    </div>
                    @error('price')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-end gap-3 border-t border-gray-100 pt-6">
                    <a href="{{ route('services.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none transition duration-200">
                        Cancel
                    </a>
                    <button type="submit" class="inline-flex items-center px-5 py-2 border border-transparent text-sm font-medium rounded-lg text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-200 shadow-sm">
                        Update Service
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
