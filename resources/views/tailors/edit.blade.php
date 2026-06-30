<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Edit Tailor Profile') }}
            </h2>
            <a href="{{ route('tailors.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none transition duration-200">
                Back to List
            </a>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto">
        <div class="bg-white shadow-sm rounded-xl border border-gray-200/80 p-6 md:p-8">
            <form action="{{ route('tailors.update', $tailor) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Shop Name -->
                <div class="mb-6">
                    <label for="shop_name" class="block text-sm font-semibold text-gray-750 mb-2">Shop Name <span class="text-red-500">*</span></label>
                    <input type="text" name="shop_name" id="shop_name" value="{{ old('shop_name') ?? $tailor->shop_name }}" placeholder="e.g. Fit & Fine Tailors" class="block w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('shop_name') border-red-500 @enderror">
                    @error('shop_name')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Phone -->
                <div class="mb-6">
                    <label for="phone" class="block text-sm font-semibold text-gray-750 mb-2">Phone <span class="text-red-500">*</span></label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone') ?? $tailor->phone }}" placeholder="e.g. +1234567890" class="block w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('phone') border-red-500 @enderror">
                    @error('phone')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Location -->
                <div class="mb-6">
                    <label for="location" class="block text-sm font-semibold text-gray-750 mb-2">Location <span class="text-red-500">*</span></label>
                    <input type="text" name="location" id="location" value="{{ old('location') ?? $tailor->location }}" placeholder="e.g. 123 Main St, New York, NY" class="block w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('location') border-red-500 @enderror">
                    @error('location')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Description -->
                <div class="mb-8">
                    <label for="description" class="block text-sm font-semibold text-gray-750 mb-2">Description</label>
                    <textarea name="description" id="description" rows="4" placeholder="Brief description of specialties, working hours, services, etc..." class="block w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('description') border-red-500 @enderror">{{ old('description') ?? $tailor->description }}</textarea>
                    @error('description')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-end gap-3 border-t border-gray-100 pt-6">
                    <a href="{{ route('tailors.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none transition duration-200">
                        Cancel
                    </a>
                    <button type="submit" class="inline-flex items-center px-5 py-2 border border-transparent text-sm font-medium rounded-lg text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-200 shadow-sm">
                        Update Tailor Profile
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
